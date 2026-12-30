<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'code' => [$required, 'string', 'max:30', Rule::unique('role_cards')->ignore($this->route('role_card'))],
            'name' => [$required, 'string', 'max:100'],
            'ability' => [$required, 'string', 'max:2000'],
            'target_index' => ['nullable', 'integer', 'between:0,255', Rule::unique('role_cards')->ignore($this->route('role_card'))],
            'tips' => ['nullable', 'string', 'max:2000'],
            'timing' => ['nullable', 'string', 'max:100'],
            'sort' => ['sometimes', 'integer', 'between:0,255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
