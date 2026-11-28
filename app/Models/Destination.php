<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'google_maps', 'image', 'extra_images', 'is_active'
    ];

    protected $casts = [
        'extra_images' => 'array',
    ];
}