<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware
    }

    public function rules(): array
    {
        return [
            'points' => ['required', 'integer', 'between:0,60'],
            'role_card_id' => ['nullable', 'exists:role_cards,id'],
        ];
    }
}
