<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class AssistantInstructionsRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return ['assistant_instructions' => 'nullable|string|max:500'];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'assistant_instructions.string' => 'Les instructions doivent être du texte.',
            'assistant_instructions.max' => 'Les instructions ne peuvent pas dépasser 500 caractères.',
        ];
    }
}
