<?php

namespace App\Http\Requests\Settings;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DisplayPreferencesRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nickname' => ['nullable', 'string', 'max:40'],
            'message_color' => ['required', 'string', Rule::in(User::MESSAGE_COLORS)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nickname.string' => 'Le pseudo doit être du texte.',
            'nickname.max' => 'Le pseudo ne peut pas dépasser 40 caractères.',
            'message_color.required' => 'Choisis une couleur pour tes messages.',
            'message_color.in' => 'Cette couleur ne fait pas partie de la palette.',
            'message_color.string' => 'La couleur est invalide.',
        ];
    }
}
