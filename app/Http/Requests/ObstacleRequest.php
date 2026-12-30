<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ObstacleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'face' => ['required', 'integer', 'between:1,6', Rule::unique('obstacles')->ignore($this->route('obstacle'))],
            'name' => ['required', 'string', 'max:50'],
            'counter' => ['required', 'string', 'max:100'],
        ];
    }
}
