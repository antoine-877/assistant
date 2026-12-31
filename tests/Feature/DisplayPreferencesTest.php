<?php

use App\Actions\StreamYoruResponse;
use App\Ai\Agents\Yoru;
use App\Models\User;

test('display preferences can be saved and shown in the chat', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('appearance.update'), [
        'nickname' => 'Nox',
        'message_color' => 'green',
    ])->assertRedirect(route('appearance.edit'));

    expect($user->refresh()->nickname)->toBe('Nox')
        ->and($user->message_color)->toBe('green');

    $this->get(route('chat.index'))->assertInertia(fn ($page) => $page->where('messageColor', 'green'));
});

test('display preferences validate the nickname and palette', function () {
    $this->actingAs(User::factory()->create())->patch(route('appearance.update'), [
        'nickname' => str_repeat('é', 41),
        'message_color' => 'unknown',
    ])->assertSessionHasErrors(['nickname', 'message_color']);
});

test('yoru receives the nickname', function () {
    Yoru::fake(['Bonjour Nox.']);
    $user = User::factory()->create(['nickname' => 'Nox']);
    $conversation = $user->conversations()->create(['title' => 'Discussion']);

    foreach ((new StreamYoruResponse)($conversation, 'Bonjour') as $event) {
    }

    Yoru::assertPrompted(fn ($prompt): bool => str_contains($prompt->agent->instructions(), 'Nox'));
});
