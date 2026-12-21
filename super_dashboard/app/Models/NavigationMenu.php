<?php

namespace App\Models;

use App\Enums\MenuLocation;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationMenu extends Model
{
    use BelongsToAgency;

    protected $fillable = ['agency_id', 'location', 'name'];

    protected function casts(): array
    {
        return ['location' => MenuLocation::class];
    }

    public function items(): HasMany
    {
        return $this->hasMany(NavigationItem::class)->orderBy('sort_order');
    }

    /** The agency's menu for a location, created on first use. */
    public static function forLocation(Agency $agency, MenuLocation $location): self
    {
        return static::query()->withoutGlobalScopes()->firstOrCreate(
            ['agency_id' => $agency->getKey(), 'location' => $location->value],
            ['name' => $location->label()],
        );
    }
}
