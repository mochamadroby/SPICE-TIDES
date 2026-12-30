<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            ...$this->resource->only(['id', 'name', 'email', 'phone', 'quantity', 'note', 'status']),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
