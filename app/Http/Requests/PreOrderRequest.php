<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware
    }

    public function rules(): array
    {
        // POST: pengunjung mengirim pre-order. PUT/PATCH: admin mengubah data atau status.
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:100'],
            'email' => [$required, 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'quantity' => [$required, 'integer', 'between:1,10'],
            'note' => ['nullable', 'string', 'max:500'],
            'status' => $this->isMethod('post') ? ['prohibited'] : ['sometimes', 'in:baru,diproses,selesai'],
        ];
    }
}
