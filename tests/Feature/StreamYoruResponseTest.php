<?php

use App\Actions\StreamYoruResponse;
use App\Ai\Agents\Yoru;
use App\Models\Conversation;
use App\Models\User;

test('the question and completed streamed response are stored in the conversation', function () {
    Yoru::fake(['Une réponse en **Markdown**.']);

    $conversation = Conversation::create([
        'user_id' => User::factory()->create()->id,
        'title' => 'JavaScript',
    ]);

    $stream = (new StreamYoruResponse)($conversation, 'Explique les fonctions.');

    expect($conversation->messages()->count())->toBe(1);

    foreach ($stream as $event) {
    }

    expect($conversation->messages()->get()->pluck('content')->all())
        ->toBe(['Explique les fonctions.', 'Une réponse en **Markdown**.']);

    Yoru::assertPrompted('Explique les fonctions.');
});

test('only the current conversation history is returned and excludes the new question', function () {
    $owner = User::factory()->create();
    $conversation = Conversation::create([
        'user_id' => $owner->id,
        'title' => 'Première conversation',
    ]);
    $conversation->messages()->create(['role' => 'user', 'content' => 'Première question']);
    $conversation->messages()->create(['role' => 'assistant', 'content' => 'Première réponse']);

    $otherConversation = Conversation::create([
        'user_id' => $owner->id,
        'title' => 'Autre conversation',
    ]);
    $otherConversation->messages()->create(['role' => 'user', 'content' => 'Message secret']);

    $history = (new StreamYoruResponse)->history($conversation);

    expect(array_is_list($history))->toBeTrue()
        ->and($history)->toHaveCount(2)
        ->and($history[0]->role->value)->toBe('user')
        ->and($history[0]->content)->toBe('Première question')
        ->and($history[1]->role->value)->toBe('assistant')
        ->and($history[1]->content)->toBe('Première réponse')
        ->and(json_encode($history))->not->toContain('Message secret');
});

test('the new question is sent as the prompt and not duplicated in ad hoc history', function () {
    Yoru::fake(['Réponse.']);

    $conversation = Conversation::create([
        'user_id' => User::factory()->create()->id,
        'title' => 'Historique',
    ]);

    $conversation->messages()->create(['role' => 'user', 'content' => 'Ancien message']);

    $history = (new StreamYoruResponse)->history($conversation);

    expect($history)->toHaveCount(1)
        ->and($history[0]->content)->toBe('Ancien message');

    $stream = (new StreamYoruResponse)($conversation, 'Nouvelle question');
    foreach ($stream as $event) {
    }

    Yoru::assertPrompted(function ($prompt): bool {
        return $prompt->prompt === 'Nouvelle question'
            && $prompt->messages !== null
            && collect($prompt->messages)->pluck('content')->all() === ['Ancien message'];
    });
});
