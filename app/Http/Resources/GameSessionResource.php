<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GameSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $url = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        return [
            ...$this->resource->only(['id', 'user_id', 'island_id', 'player_count', 'score', 'current_turn', 'state']),
            'status' => $this->status->value,
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'island' => new IslandResource($this->whenLoaded('island')),
        ];
    }
}
