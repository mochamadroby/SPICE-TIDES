<?php

namespace App\Http\Requests;

use App\Enums\GameStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GameSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is enforced by route middleware and controllers
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'island_id' => [$required, 'integer', Rule::exists('islands', 'id')->where('is_active', true)],
            'player_count' => [$required, 'integer', 'between:2,4'],
            'status' => ['sometimes', Rule::enum(GameStatus::class)],
            'score' => ['sometimes', 'integer', 'between:0,100000'],
            'current_turn' => ['sometimes', 'integer', 'between:1,1000'],
            'state' => ['nullable', 'array'],
        ];
    }
}
