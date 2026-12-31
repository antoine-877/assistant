<?php

use App\Ai\Agents\Yoru;
use App\Models\Conversation;
use App\Models\User;

test('an authenticated user can access the chat', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('chat.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Chat')
            ->has('conversations', 0)
            ->where('conversation', null));
});

test('an unauthenticated user cannot access the chat', function () {
    $this->get(route('chat.index'))
        ->assertRedirect(route('login'));
});

test('a user cannot view another users conversation', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $conversation = Conversation::create([
        'user_id' => $owner->id,
        'title' => 'Privée',
    ]);

    $this->actingAs($other)
        ->get(route('chat.show', $conversation))
        ->assertForbidden();
});

test('an empty chat question is rejected', function () {
    $user = User::factory()->create();
    $conversation = Conversation::create([
        'user_id' => $user->id,
        'title' => 'Test',
    ]);

    $this->actingAs($user)
        ->from(route('chat.show', $conversation))
        ->post(route('chat.messages.send', $conversation), ['question' => '   '])
        ->assertSessionHasErrors('question');
});

test('the chat index does not create an empty conversation', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('chat.index'))->assertOk();

    expect($user->conversations()->count())->toBe(0);
});

test('starting a discussion creates only the question carrying conversation', function () {
    Yoru::fake(['Bonjour.']);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('chat.start'), [
        'question' => 'Comment apprendre JavaScript ?',
    ]);

    $response->assertOk();

    $conversation = $user->conversations()->first();

    expect($conversation)->not->toBeNull()
        ->and($conversation->messages()->count())->toBeGreaterThanOrEqual(1)
        ->and($conversation->messages()->where('role', 'user')->first()->content)
        ->toBe('Comment apprendre JavaScript ?');
});

test('a user cannot send a message to another users conversation', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $conversation = Conversation::create([
        'user_id' => $owner->id,
        'title' => 'Privée',
    ]);

    $this->actingAs($other)
        ->post(route('chat.messages.send', $conversation), ['question' => 'Injection'])
        ->assertForbidden();

    expect($conversation->messages()->count())->toBe(0);
});

test('a user can send ten questions per minute to a conversation', function () {
    Yoru::fake(array_fill(0, 12, 'Réponse.'))->preventStrayPrompts();
    $user = User::factory()->create();
    $conversation = Conversation::create([
        'user_id' => $user->id,
        'title' => 'Limite',
    ]);
    $otherUser = User::factory()->create();
    $otherConversation = Conversation::create([
        'user_id' => $otherUser->id,
        'title' => 'Autre limite',
    ]);

    $this->actingAs($user);

    foreach (range(1, 10) as $questionNumber) {
        $this->post(route('chat.messages.send', $conversation), [
            'question' => "Question {$questionNumber}",
        ])->assertOk()->streamedContent();
    }

    $this->post(route('chat.messages.send', $conversation), [
        'question' => 'Question 11',
    ])
        ->assertTooManyRequests()
        ->assertSee('Vous avez envoyé trop de questions. Réessayez dans une minute.');

    $this->actingAs($otherUser)
        ->post(route('chat.messages.send', $otherConversation), [
            'question' => 'Première question',
        ])
        ->assertOk()
        ->streamedContent();
});
