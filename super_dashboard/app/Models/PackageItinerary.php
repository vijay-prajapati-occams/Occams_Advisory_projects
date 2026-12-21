<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackageItinerary extends Model
{
    protected $fillable = [
        'travel_package_id', 'day_number', 'title', 'description', 'activities', 'hotel', 'transfers', 'meals',
        'notes', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['activities' => 'array', 'meals' => 'array'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(PackageMedia::class)->orderBy('sort_order');
    }
}
