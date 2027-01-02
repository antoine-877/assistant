<?php

use App\Actions\CalculateMessageCost;
use App\Ai\Agents\Yoru;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\Data\TextUsage;

test('a response cost uses the input and output prices of its model', function () {
    config(['yoru.prices' => [
        'qwen/qwen3.7-flash' => ['input' => 0.03, 'output' => 0.13],
    ]]);

    $cost = (new CalculateMessageCost)('qwen/qwen3.7-flash', 1000, 500);

    expect($cost)->toBe(0.000095);
});

test('a conversation total is the sum of its response costs', function () {
    $conversation = new Conversation;
    $conversation->setRelation('messages', collect([
        (new Message)->forceFill(['role' => 'assistant', 'cost' => 0.000095]),
        (new Message)->forceFill(['role' => 'user', 'cost' => null]),
        (new Message)->forceFill(['role' => 'assistant', 'cost' => 0.000190]),
    ]));

    expect($conversation->total_cost)->toBe(0.000285);
});

test('response usage and costs are streamed, stored and restored with the conversation total', function () {
    Yoru::fake([
        new AgentResponse('first', 'Première réponse.', new TextUsage(1000, 500), new Meta),
        new AgentResponse('second', 'Deuxième réponse.', new TextUsage(2000, 1000), new Meta),
    ])->preventStrayPrompts();
    $user = User::factory()->create();

    $firstStream = $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Première question',
        'model' => 'qwen/qwen3.7-flash',
    ])->assertOk()->streamedContent();
    $conversation = $user->conversations()->firstOrFail();
    $secondStream = $this->post(route('chat.messages.send', $conversation), [
        'question' => 'Deuxième question',
        'model' => 'qwen/qwen3.7-flash',
    ])->assertOk()->streamedContent();

    expect($firstStream)->toContain('"input_tokens":1000', '"output_tokens":500', '"cost":9.5e-5')
        ->and($secondStream)->toContain('"total_cost":0.000285');

    $this->get(route('chat.show', $conversation))->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('conversation.total_cost', 0.000285)
            ->where('messages.1.input_tokens', 1000)
            ->where('messages.1.output_tokens', 500)
            ->where('messages.1.cost', '0.00009500')
            ->where('messages.3.cost', '0.00019000'));
});
