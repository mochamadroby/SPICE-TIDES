<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ShipCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $url = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        return [
            ...$this->resource->only(['id', 'code', 'name', 'effect', 'cost', 'quantity']),
            'category' => $this->category->value,
            'image_url' => $url($this->image_path),
        ];
    }
}
