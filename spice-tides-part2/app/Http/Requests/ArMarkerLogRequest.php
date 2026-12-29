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
            'island_id' => [$required, 'integer', Rule::exists('islands', 'id')],
            'marker_code' => [$required, 'string', 'max:60'],
        ];
    }
}
