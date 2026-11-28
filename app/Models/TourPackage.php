<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'destination_id',
        'custom_destinations',
        'destination_stops',
        'duration',
        'price',
        'image',
        'extra_images',
        'description',
        'rating',
        'total_reviews',
        'badge',
        'category',
        'google_maps',
        'is_active',
    ];

    protected $casts = [
        'extra_images'      => 'array',
        'destination_stops' => 'array',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PackageImage::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(PackageItinerary::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(PackageFacility::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}