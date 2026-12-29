<?php

namespace App\Models;

use App\Enums\SpiceType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class SpiceCard extends Model
{
    protected $fillable = [
        'island_id', 'code', 'name', 'type', 'points', 'quantity',
        'description', 'fun_fact', 'image_path', 'marker_image_path', 'model_path',
    ];

    protected function casts(): array
    {
        return ['type' => SpiceType::class, 'points' => 'integer', 'quantity' => 'integer'];
    }

    public function island(): BelongsTo
    {
        return $this->belongsTo(Island::class);
    }
}
