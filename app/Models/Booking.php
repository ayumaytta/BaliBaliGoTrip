<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'tour_package_id',
        'name',
        'phone',
        'email',
        'country',
        'tour_date',
        'participants',
        'special_request',
        'total_price',
        'status',
    ];

    /**
     * Booking ini untuk satu paket tour.
     */
    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}