<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'badge_label',
        'price',
        'duration_minutes',
        'short_description',
        'description',
        'ritual_steps',
        'inclusions',
        'image_url',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'ritual_steps' => 'array',
        'inclusions' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];
}
