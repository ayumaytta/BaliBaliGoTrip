<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'google_maps',
        'is_active',
    ];

    /**
     * Satu destinasi memiliki banyak paket tour.
     */
    public function tourPackages(): HasMany
    {
        return $this->hasMany(TourPackage::class);
    }
}