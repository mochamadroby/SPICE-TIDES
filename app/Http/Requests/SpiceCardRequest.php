<?php

namespace App\Http\Requests;

use App\Enums\SpiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpiceCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'island_id' => [$required, 'integer', Rule::exists('islands', 'id')],
            'code' => [$required, 'string', 'max:30', Rule::unique('spice_cards')->ignore($this->route('spice_card'))],
            'name' => [$required, 'string', 'max:100'],
            'type' => [$required, Rule::enum(SpiceType::class)],
            'points' => ['sometimes', 'integer', 'between:0,1000'],
            'quantity' => ['sometimes', 'integer', 'between:0,1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fun_fact' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
