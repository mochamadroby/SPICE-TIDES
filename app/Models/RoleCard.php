<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleCard extends Model
{
    protected $fillable = ['code', 'name', 'ability', 'description', 'timing', 'sort', 'tips', 'image_path', 'marker_image_path', 'model_path', 'target_index'];
}
