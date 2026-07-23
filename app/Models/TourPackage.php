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
        'duration',
        'price',
        'image',
        'description',
        'rating',
        'total_reviews',
        'badge',
        'category',
        'google_maps',
        'is_active',
    ];

    /**
     * Paket tour dimiliki oleh satu destinasi.
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * Paket tour memiliki banyak gambar.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PackageImage::class);
    }

    /**
     * Paket tour memiliki banyak itinerary.
     */
    public function itineraries(): HasMany
    {
        return $this->hasMany(PackageItinerary::class);
    }

    /**
     * Paket tour memiliki banyak fasilitas.
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(PackageFacility::class);
    }

    /**
     * Paket tour memiliki banyak booking.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}