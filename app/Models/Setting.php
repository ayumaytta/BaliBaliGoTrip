<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'phone',
        'email',
        'whatsapp',
        'instagram',
        'facebook',
        'youtube',
        'address',
        'google_maps',
        'about',
    ];
}