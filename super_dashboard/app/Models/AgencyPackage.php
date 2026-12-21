<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Assignment of a master package to an agency website (never a copy of the package).
 */
class AgencyPackage extends Model
{
    use BelongsToAgency;

    protected $fillable = ['agency_id', 'travel_package_id', 'is_visible', 'is_featured', 'sort_order', 'collections'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'is_featured' => 'boolean', 'collections' => 'array'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }

    public function override(): HasOne
    {
        return $this->hasOne(AgencyPackageOverride::class);
    }
}
