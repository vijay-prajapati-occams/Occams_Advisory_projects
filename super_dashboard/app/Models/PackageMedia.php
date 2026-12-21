<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageMedia extends Model
{
    protected $table = 'package_media';

    protected $fillable = [
        'travel_package_id', 'media_asset_id', 'package_itinerary_id', 'role', 'caption', 'alt_text', 'sort_order',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(PackageItinerary::class, 'package_itinerary_id');
    }

    public function altText(): string
    {
        return $this->alt_text ?: ($this->asset?->alt_text ?: ($this->caption ?: ''));
    }
}
