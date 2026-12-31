<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteConversationRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return ['current_conversation_id' => 'nullable|integer'];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['current_conversation_id.integer' => 'La conversation courante est invalide.'];
    }
}
