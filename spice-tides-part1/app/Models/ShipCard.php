<?php

namespace App\Models;

use App\Enums\ShipCardCategory;
use Illuminate\Database\Eloquent\Model;

class ShipCard extends Model
{
    protected $fillable = ['code', 'name', 'category', 'effect', 'cost', 'quantity', 'image_path'];

    protected function casts(): array
    {
        return ['category' => ShipCardCategory::class, 'cost' => 'integer', 'quantity' => 'integer'];
    }
}
