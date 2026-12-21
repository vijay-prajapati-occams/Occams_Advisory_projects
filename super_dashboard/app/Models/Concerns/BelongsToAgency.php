<?php

namespace App\Models\Concerns;

use App\Models\Agency;
use App\Models\User;
use App\Tenancy\TenantContext;
use App\Tenancy\TenantScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Marks a model as tenant-owned (it has an agency_id column).
 *
 * @method static Builder<static> forAgency(Agency|int $agency)
 * @method static Builder<static> visibleTo(User $user)
 */
trait BelongsToAgency
{
    public static function bootBelongsToAgency(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model): void {
            $context = app(TenantContext::class);

            if ($context->check()) {
                // A resolved tenant can only ever write its own rows.
                $model->agency_id = $context->id();
            }

            if ($model->agency_id === null && ! ($model::$allowsGlobalRecords ?? false)) {
                throw new \LogicException(class_basename($model).' cannot be created without an agency_id.');
            }
        });
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function scopeForAgency(Builder $query, Agency|int $agency): void
    {
        $query->where($this->qualifyColumn('agency_id'), $agency instanceof Agency ? $agency->getKey() : $agency);
    }

    /** Restrict a dashboard listing to the agencies the user may work with. */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if ($user->isSuperAdmin()) {
            return;
        }

        $query->whereIn($this->qualifyColumn('agency_id'), $user->accessibleAgencyIds());
    }
}
