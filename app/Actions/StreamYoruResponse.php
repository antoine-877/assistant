<?php

namespace App\Actions;

use App\Ai\Agents\Yoru;
use App\Models\Conversation;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\StreamedAgentResponse;

class StreamYoruResponse
{
    /**
     * @return list<Message>
     */
    public function history(Conversation $conversation): array
    {
        return array_values($conversation->messages()
            ->get(['role', 'content'])
            ->map(fn ($message): Message => new Message($message->role, $message->content))
            ->all());
    }

    public function __invoke(Conversation $conversation, string $question, ?string $model = null): StreamableAgentResponse
    {
        $model ??= config('yoru.model');
        $history = $this->history($conversation);

        if ($conversation->messages()->count() === 0) {
            $conversation->update([
                'title' => mb_substr(trim($question), 0, 80),
            ]);
        }

        $conversation->messages()->create([
            'role' => 'user',
            'content' => $question,
        ]);

        return (new Yoru(
            $conversation->user->assistant_instructions ?? '',
            $conversation->user->nickname ?? '',
        ))
            ->withMessages($history)
            ->stream($question, provider: config('yoru.provider'), model: $model)
            ->then(function (StreamedAgentResponse $response) use ($conversation, $model): void {
                $inputTokens = $response->usage->inputTokens;
                $outputTokens = $response->usage->outputTokens;

                $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => $response->text,
                    'model' => $model,
                    'reasoning' => $response->reasoning !== '' ? $response->reasoning : null,
                    'input_tokens' => $inputTokens,
                    'output_tokens' => $outputTokens,
                    'cost' => (new CalculateMessageCost)($model, $inputTokens, $outputTokens),
                ]);
            });
    }
}
