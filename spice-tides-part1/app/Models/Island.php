<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Island extends Model
{
    protected $fillable = [
        'name', 'slug', 'sequence', 'level', 'description', 'map_x', 'map_y',
        'image_path', 'marker_image_path', 'marker_mind_path', 'model_path', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'level' => 'integer',
            'map_x' => 'float',
            'map_y' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function spiceCards(): HasMany
    {
        return $this->hasMany(SpiceCard::class);
    }

    public function gameSessions(): HasMany
    {
        return $this->hasMany(GameSession::class);
    }

    public function arMarkerLogs(): HasMany
    {
        return $this->hasMany(ArMarkerLog::class);
    }
}
