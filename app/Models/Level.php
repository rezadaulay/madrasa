<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = [
        'name',
        'description',
        'assessment_structure',
        'category',
        'order',
    ];

    protected $casts = [
        'assessment_structure' => 'json',
    ];

    public function classes()
    {
        return $this->hasMany(Classes::class);
    }
}
