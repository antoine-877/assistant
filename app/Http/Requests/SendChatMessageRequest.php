<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendChatMessageRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->has('model')) {
            $this->merge(['model' => config('yoru.model')]);
        }
    }

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:4000'],
            'model' => ['required', 'string', Rule::in(array_keys(config('yoru.models')))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'question.required' => 'Écris une question avant de l’envoyer.',
            'question.string' => 'La question doit être du texte.',
            'question.max' => 'La question ne peut pas dépasser 4000 caractères.',
            'model.required' => 'Choisis un modèle.',
            'model.string' => 'Le modèle choisi est invalide.',
            'model.in' => 'Le modèle choisi est invalide.',
        ];
    }
}
