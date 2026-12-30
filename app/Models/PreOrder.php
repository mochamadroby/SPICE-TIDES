<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreOrder extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'quantity', 'note', 'status'];
}
