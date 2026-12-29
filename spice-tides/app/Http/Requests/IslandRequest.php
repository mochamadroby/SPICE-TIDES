<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IslandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:100', Rule::unique('islands')->ignore($this->route('island'))],
            'slug' => [$required, 'alpha_dash', 'max:120', Rule::unique('islands')->ignore($this->route('island'))],
            'sequence' => [$required, 'integer', 'between:1,255', Rule::unique('islands')->ignore($this->route('island'))],
            'level' => [$required, 'integer', 'between:0,4'],
            'description' => ['nullable', 'string', 'max:2000'],
            'map_x' => ['sometimes', 'numeric', 'between:0,100'],
            'map_y' => ['sometimes', 'numeric', 'between:0,100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
