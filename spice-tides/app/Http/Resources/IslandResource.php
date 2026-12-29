<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class IslandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $url = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        return [
            ...$this->resource->only(['id', 'name', 'slug', 'sequence', 'level', 'description', 'map_x', 'map_y', 'is_active']),
            'image_url' => $url($this->image_path),
            'marker_image_url' => $url($this->marker_image_path),
            'marker_mind_url' => $url($this->marker_mind_path),
            'model_url' => $url($this->model_path),
            'spice_cards' => SpiceCardResource::collection($this->whenLoaded('spiceCards')),
        ];
    }
}
