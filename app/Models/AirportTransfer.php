<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirportTransfer extends Model
{
    protected $fillable = [
        'origin_area', 'area', 'max_passengers', 'price', 'vehicle_name', 'image', 'description', 'is_active'
    ];
}