<?php

namespace App\Http\Controllers;

use App\Actions\CalculateMessageCost;
use App\Actions\StreamYoruResponse;
use App\Http\Requests\DeleteConversationRequest;
use App\Http\Requests\SendChatMessageRequest;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Streaming\Events\ReasoningDelta;
use Laravel\Ai\Streaming\Events\TextDelta;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ChatController extends Controller
{
    public function destroy(DeleteConversationRequest $request, Conversation $conversation): RedirectResponse
    {
        Gate::authorize('delete', $conversation);
        $currentId = $request->validated('current_conversation_id');
        $conversation->delete();

        if ($currentId && $request->user()->conversations()->whereKey($currentId)->exists()) {
            return to_route('chat.show', $currentId);
        }

        return to_route('chat.index');
    }

    public function index(Request $request): Response
    {
        $conversations = $request->user()->conversations()
            ->latest()
            ->get(['id', 'title'])
            ->map(fn (Conversation $conversation): array => [
                'id' => $conversation->id,
                'title' => $conversation->title,
            ]);

        return Inertia::render('Chat', [
            'models' => config('yoru.models'),
            'defaultModel' => config('yoru.model'),
            'messageColor' => $request->user()->message_color ?? 'violet',
            'conversations' => $conversations,
            'conversation' => null,
            'messages' => [],
        ]);
    }

    public function show(Request $request, Conversation $conversation): Response
    {
        Gate::authorize('view', $conversation);

        $conversations = $request->user()->conversations()
            ->latest()
            ->get(['id', 'title'])
            ->map(fn (Conversation $item): array => [
                'id' => $item->id,
                'title' => $item->title,
            ]);

        $conversation->setRelation('messages', $conversation->messages()
            ->get(['id', 'role', 'content', 'model', 'reasoning', 'input_tokens', 'output_tokens', 'cost', 'created_at']));

        $messages = $conversation->messages
            ->map(fn ($message): array => [
                'id' => $message->id,
                'role' => $message->role,
                'content' => $message->content,
                'model' => $message->model,
                'reasoning' => $message->reasoning,
                'input_tokens' => $message->input_tokens,
                'output_tokens' => $message->output_tokens,
                'cost' => $message->cost,
                'created_at' => $message->created_at?->toISOString(),
            ]);

        return Inertia::render('Chat', [
            'models' => config('yoru.models'),
            'defaultModel' => config('yoru.model'),
            'messageColor' => $request->user()->message_color ?? 'violet',
            'conversations' => $conversations,
            'conversation' => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'total_cost' => $conversation->total_cost,
            ],
            'messages' => $messages,
        ]);
    }

    public function send(SendChatMessageRequest $request, Conversation $conversation, StreamYoruResponse $streamYoruResponse): StreamedResponse
    {
        Gate::authorize('update', $conversation);

        $question = trim((string) $request->validated('question'));

        if ($question === '') {
            abort(422, 'La question ne peut pas être vide.');
        }

        $stream = $streamYoruResponse($conversation, $question, $request->validated('model'));

        return $this->streamResponse($stream, $conversation, $request->validated('model') ?? config('yoru.model'));
    }

    public function start(SendChatMessageRequest $request, StreamYoruResponse $streamYoruResponse): StreamedResponse
    {
        $question = trim((string) $request->validated('question'));

        if ($question === '') {
            abort(422, 'La question ne peut pas être vide.');
        }

        $conversation = $request->user()->conversations()->create([
            'title' => 'Nouvelle conversation',
        ]);

        $stream = $streamYoruResponse($conversation, $question, $request->validated('model'));

        return $this->streamResponse($stream, $conversation, $request->validated('model') ?? config('yoru.model'), true);
    }

    private function streamResponse(StreamableAgentResponse $stream, Conversation $conversation, string $model, bool $isNew = false): StreamedResponse
    {
        $headers = [
            'Cache-Control' => 'no-cache, no-transform',
            'Content-Type' => 'text/event-stream',
            'X-Accel-Buffering' => 'no',
        ];

        if ($isNew) {
            $headers['X-Conversation-Id'] = (string) $conversation->id;
        }

        return response()->stream(function () use ($stream, $conversation, $model): void {
            try {
                foreach ($stream as $event) {
                    if ($event instanceof TextDelta || $event instanceof ReasoningDelta) {
                        echo 'data: '.json_encode([
                            'type' => $event instanceof ReasoningDelta ? 'reasoning' : 'text',
                            'delta' => $event->delta,
                        ], JSON_THROW_ON_ERROR)."\n\n";
                        flush();
                    }
                }
                $inputTokens = $stream->usage->inputTokens ?? 0;
                $outputTokens = $stream->usage->outputTokens ?? 0;
                echo 'data: '.json_encode([
                    'type' => 'done',
                    'model' => $model,
                    'input_tokens' => $inputTokens,
                    'output_tokens' => $outputTokens,
                    'cost' => (new CalculateMessageCost)($model, $inputTokens, $outputTokens),
                    'total_cost' => round((float) $conversation->messages()->where('role', 'assistant')->sum('cost'), 8),
                ], JSON_THROW_ON_ERROR)."\n\n";
                flush();
            } catch (Throwable $exception) {
                report($exception);
                echo "data: {\"type\":\"error\"}\n\n";
                flush();
            }
        }, 200, $headers);
    }
}
