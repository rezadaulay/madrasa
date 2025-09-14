<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = [
        'name',
        'description',
        'default_weights',
    ];

    protected $casts = [
        'default_weights' => 'array',
    ];
}
