<?php

namespace App\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * While a tenant is resolved (public website requests, tenant jobs) every query on a
 * tenant-owned model is constrained to that tenant. Dashboard requests have no tenant
 * context, so they are authorised explicitly through policies and scoped route bindings.
 */
final class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(TenantContext::class);

        if ($context->check()) {
            $builder->where($model->qualifyColumn('agency_id'), $context->id());
        }
    }
}
