<?php

use App\Models\User;

test('deleting a conversation also removes its messages', function () {
    $user = User::factory()->create();
    $conversation = $user->conversations()->create(['title' => 'Discussion']);
    $conversation->messages()->create(['role' => 'user', 'content' => 'Bonjour']);

    $this->actingAs($user)->delete(route('chat.destroy', $conversation))
        ->assertRedirect(route('chat.index'));

    $this->assertDatabaseMissing('conversations', ['id' => $conversation->id]);
    $this->assertDatabaseMissing('messages', ['conversation_id' => $conversation->id]);
});
