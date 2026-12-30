<?php

namespace App\Models;

use App\Enums\GameStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    protected $fillable = [
        'user_id', 'island_id', 'status', 'player_count', 'score',
        'current_turn', 'state', 'started_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => GameStatus::class,
            'player_count' => 'integer',
            'score' => 'integer',
            'current_turn' => 'integer',
            'state' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function island(): BelongsTo
    {
        return $this->belongsTo(Island::class);
    }
}
