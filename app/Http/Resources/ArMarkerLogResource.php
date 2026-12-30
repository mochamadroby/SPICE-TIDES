<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ArMarkerLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $url = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        return [
            ...$this->resource->only(['id', 'user_id', 'island_id', 'role_card_id', 'marker_code', 'device']),
            'scanned_at' => $this->scanned_at?->toIso8601String(),
            'island' => new IslandResource($this->whenLoaded('island')),
        ];
    }
}
