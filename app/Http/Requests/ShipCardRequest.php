<?php

namespace App\Http\Requests;

use App\Enums\ShipCardCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShipCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'code' => [$required, 'string', 'max:30', Rule::unique('ship_cards')->ignore($this->route('ship_card'))],
            'name' => [$required, 'string', 'max:100'],
            'category' => [$required, Rule::enum(ShipCardCategory::class)],
            'effect' => [$required, 'string', 'max:2000'],
            'cost' => ['sometimes', 'integer', 'between:0,1000'],
            'quantity' => ['sometimes', 'integer', 'between:0,1000'],
        ];
    }
}
