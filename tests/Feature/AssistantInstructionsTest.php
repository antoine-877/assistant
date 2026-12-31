<?php

use App\Models\User;

test('instructions can be viewed saved and cleared', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('assistant-instructions.edit'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('settings/AssistantInstructions')->where('instructions', ''));

    $this->actingAs($user)->patch(route('assistant-instructions.update'), [
        'assistant_instructions' => 'Réponds avec des exemples.',
    ])->assertRedirect(route('assistant-instructions.edit'));

    expect($user->refresh()->assistant_instructions)->toBe('Réponds avec des exemples.');

    $this->actingAs($user)->patch(route('assistant-instructions.update'), [
        'assistant_instructions' => '',
    ])->assertSessionHasNoErrors();

    expect($user->refresh()->assistant_instructions)->toBeNull();
});

test('instructions cannot exceed 500 characters', function () {
    $this->actingAs(User::factory()->create())->patch(route('assistant-instructions.update'), [
        'assistant_instructions' => str_repeat('é', 501),
    ])->assertSessionHasErrors('assistant_instructions');
});
