<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleCard extends Model
{
    protected $fillable = ['code', 'name', 'ability', 'description', 'image_path'];
}
