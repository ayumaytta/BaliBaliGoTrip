<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'tour_package_id', 'airport_transfer_id', 'destination_id',
        'name', 'phone', 'email', 'country', 'tour_date',
        'participants', 'special_request', 'total_price', 'status',
    ];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function airportTransfer(): BelongsTo
    {
        return $this->belongsTo(AirportTransfer::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}