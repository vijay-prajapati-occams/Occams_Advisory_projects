<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageViewStat extends Model
{
    use BelongsToAgency;

    public $timestamps = false;

    protected $fillable = ['agency_id', 'travel_package_id', 'date', 'path', 'views'];

    protected function casts(): array
    {
        return ['date' => 'date', 'views' => 'integer'];
    }

    /** Rows between two dates (inclusive), given as Y-m-d strings. */
    public function scopeBetweenDates(\Illuminate\Database\Eloquent\Builder $query, string $from, string $to): void
    {
        $query->where($this->qualifyColumn('date'), '>=', $from)->where($this->qualifyColumn('date'), '<=', $to);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }
}
