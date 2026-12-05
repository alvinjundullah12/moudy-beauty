<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignReference extends Model
{
    protected $fillable = [
        'title',
        'category',
        'style',
        'image_url',
        'description',
        'views_count',
        'is_active',
        'uploaded_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
