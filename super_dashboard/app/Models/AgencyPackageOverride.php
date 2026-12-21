<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sparse, agency-specific overrides. A NULL column means "inherit the master value".
 */
class AgencyPackageOverride extends Model
{
    use BelongsToAgency;

    /** Columns an agency may override, in the order the dashboard lists them. */
    public const array FIELDS = [
        'title', 'price', 'currency', 'short_description', 'description', 'cover_media_id', 'promo_label',
        'seo_title', 'seo_description',
    ];

    protected $fillable = ['agency_package_id', 'agency_id', ...self::FIELDS];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function agencyPackage(): BelongsTo
    {
        return $this->belongsTo(AgencyPackage::class);
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cover_media_id');
    }

    /** @return list<string> */
    public function overriddenFields(): array
    {
        return array_values(array_filter(self::FIELDS, fn (string $field) => $this->{$field} !== null));
    }

    public function isEmpty(): bool
    {
        return $this->overriddenFields() === [];
    }
}
