<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'points' => $this->points,
            'player' => $this->user?->name,
            'user_id' => $this->user_id,
            'role_card_id' => $this->role_card_id,
            'role' => $this->roleCard?->name,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
