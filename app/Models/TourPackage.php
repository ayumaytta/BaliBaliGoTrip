<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    protected $fillable = [
        'destination_id',
        'title',
        'slug',
        'type',
        'category',
        'badge',
        'duration',
        'price',
        'child_price',
        'min_pax',
        'image',
        'extra_images',
        'destination_stops',
        'custom_destinations',
        'description',
        'itinerary_text',
        'included',
        'excluded',
        'what_to_bring',
        'good_to_know',
        'terms_payment',
        'terms_conditions',
        'is_active',
    ];

    protected $casts = [
        'extra_images' => 'array',
        'destination_stops' => 'array',
        'is_active' => 'boolean',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}