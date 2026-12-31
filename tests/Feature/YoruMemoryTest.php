<?php

use App\Actions\StreamYoruResponse;
use App\Ai\Agents\Yoru;
use App\Models\User;

test('the second question includes the first exchange in order', function () {
    Yoru::fake(['Première réponse.', 'Deuxième réponse.']);

    $conversation = User::factory()->create()->conversations()->create(['title' => 'Mémoire']);
    foreach ((new StreamYoruResponse)($conversation, 'Première question.') as $event) {
    }
    foreach ((new StreamYoruResponse)($conversation, 'Deuxième question.') as $event) {
    }

    Yoru::assertPrompted(fn ($prompt): bool => $prompt->prompt === 'Deuxième question.'
        && collect($prompt->messages)->pluck('content')->all() === ['Première question.', 'Première réponse.']
        && collect($prompt->messages)->map(fn ($message) => $message->role->value)->all() === ['user', 'assistant']);
});

test('each conversation uses its owners instructions', function () {
    Yoru::fake(['Réponse A.', 'Réponse B.']);

    $first = User::factory()->create(['assistant_instructions' => 'Réponds en listes.']);
    $second = User::factory()->create(['assistant_instructions' => 'Réponds en poèmes.']);

    foreach ([$first, $second] as $user) {
        $conversation = $user->conversations()->create(['title' => 'Instructions']);
        foreach ((new StreamYoruResponse)($conversation, 'Bonjour '.$user->id) as $event) {
        }
    }

    Yoru::assertPrompted(fn ($prompt): bool => $prompt->prompt === 'Bonjour '.$first->id
        && str_contains($prompt->agent->instructions(), 'Tu es Yoru')
        && str_contains($prompt->agent->instructions(), 'Réponds en listes.')
        && ! str_contains($prompt->agent->instructions(), 'Réponds en poèmes.'));
    Yoru::assertPrompted(fn ($prompt): bool => $prompt->prompt === 'Bonjour '.$second->id
        && str_contains($prompt->agent->instructions(), 'Réponds en poèmes.')
        && ! str_contains($prompt->agent->instructions(), 'Réponds en listes.'));
});
