<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArMarkerLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'island_id' => ['nullable', ...($this->isMethod('post') ? ['required_without:role_card_id'] : []), 'integer', Rule::exists('islands', 'id')],
            'role_card_id' => ['nullable', 'integer', Rule::exists('role_cards', 'id')],
            'marker_code' => [$required, 'string', 'max:60'],
        ];
    }
}
