<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'description', 'google_maps', 'image', 'extra_images'];

    protected $casts = [
        'extra_images' => 'array',
    ];
}