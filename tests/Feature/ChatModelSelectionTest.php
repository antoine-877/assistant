<?php

use App\Ai\Agents\Yoru;
use App\Models\Conversation;
use App\Models\User;
use Laravel\Ai\Responses\AgentResponse;

test('the selected model is sent to the fake provider', function () {
    Yoru::fake(['Bonjour.'])->preventStrayPrompts();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Bonjour',
        'model' => 'qwen/qwen3.7-flash',
    ]);
    $response->assertOk()->streamedContent();

    Yoru::assertPrompted(fn ($prompt): bool => $prompt->model === 'qwen/qwen3.7-flash');

    $conversation = $user->conversations()->firstOrFail();
    expect($conversation->messages()->where('role', 'assistant')->firstOrFail()->model)
        ->toBe('qwen/qwen3.7-flash');
});

test('reasoning is streamed separately and returned when the conversation is reloaded', function () {
    Yoru::fake([AgentResponse::fakeWithReasoning('Résumé fourni.', 'Bonjour.')])
        ->preventStrayPrompts();
    $user = User::factory()->create();

    $stream = $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Bonjour',
        'model' => 'openai/gpt-6-luna',
    ])->assertOk()->streamedContent();

    expect($stream)->toContain('"type":"reasoning"', '"type":"text"', '"type":"done"');

    $conversation = $user->conversations()->firstOrFail();
    $this->get(route('chat.show', $conversation))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('defaultModel', 'openai/gpt-6-luna')
            ->where('messages.1.reasoning', 'Résumé fourni.')
            ->where('messages.1.model', 'openai/gpt-6-luna'));
});

test('a model outside the configured list is rejected', function () {
    Yoru::fake(['Bonjour.'])->preventStrayPrompts();
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Bonjour',
        'model' => 'unknown/model',
    ])->assertSessionHasErrors('model');
});

test('the reasoning returned by the fake model is stored with the response', function () {
    Yoru::fake([AgentResponse::fakeWithReasoning('Résumé de réflexion.', 'Bonjour.')])
        ->preventStrayPrompts();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Bonjour',
        'model' => 'qwen/qwen3.7-flash',
    ]);
    $response->assertOk()->streamedContent();

    $conversation = Conversation::where('user_id', $user->id)->firstOrFail();
    $message = $conversation->messages()->where('role', 'assistant')->firstOrFail();

    expect($message->content)->toBe('Bonjour.')
        ->and($message->reasoning)->toBe('Résumé de réflexion.');
});
