<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPackage extends Model
{
    protected $fillable = [
        'title',
        'type',
        'custom_destinations',
        'destination_stops',
        'slug',
        'destination_id',
        'duration',
        'category',
        'price',
        'child_price',
        'min_pax',
        'allow_under_min_pax',
        'under_min_pax_surcharge_percent',
        'image',
        'extra_images',
        'description',
        'itinerary_text',
        'schedule_items',
        'schedule_note',
        'badge',
        'rating',
        'total_reviews',
        'google_maps',
        'is_active',
        'included',
        'excluded',
        'what_to_bring',
        'good_to_know',
        'terms_payment',
        'terms_conditions',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'allow_under_min_pax' => 'boolean',
        'under_min_pax_surcharge_percent' => 'integer',
        'destination_stops' => 'array',
        'extra_images' => 'array',
        'schedule_items' => 'array',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public static function parsePointList(mixed $value): array
    {
        if (is_array($value)) {
            return collect($value)
                ->map(fn ($item) => is_string($item) ? trim(preg_replace('/^[-•*]\s*/', '', $item)) : '')
                ->filter(fn ($item) => $item !== '')
                ->values()
                ->all();
        }

        if (!is_string($value) || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return self::parsePointList($decoded);
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return collect($lines)
            ->map(fn ($line) => trim(preg_replace('/^[-•*]\s*/', '', $line)))
            ->filter(fn ($line) => $line !== '')
            ->values()
            ->all();
    }

    public function getIncludedListAttribute(): array
    {
        return self::parsePointList($this->included);
    }

    public function getExcludedListAttribute(): array
    {
        return self::parsePointList($this->excluded);
    }

    public function getWhatToBringListAttribute(): array
    {
        return self::parsePointList($this->what_to_bring);
    }

    public function getGoodToKnowListAttribute(): array
    {
        return self::parsePointList($this->good_to_know);
    }
}