<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SpiceCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $url = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        return [
            ...$this->resource->only(['id', 'island_id', 'code', 'name', 'points', 'quantity', 'description', 'fun_fact']),
            'type' => $this->type->value,
            'image_url' => $url($this->image_path),
            'marker_image_url' => $url($this->marker_image_path),
            'model_url' => $url($this->model_path),
            'island' => new IslandResource($this->whenLoaded('island')),
        ];
    }
}
