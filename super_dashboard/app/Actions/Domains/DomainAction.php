<?php

namespace App\Actions\Domains;

use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Services\AuditLogger;
use App\Tenancy\TrustedHosts;
use Illuminate\Support\Facades\Cache;

/**
 * Shared plumbing for every domain change: the trusted-host list and the agency's cached
 * site data are invalidated, and the change is written to the audit log.
 */
abstract class DomainAction
{
    public function __construct(protected readonly AuditLogger $audit) {}

    /** Call after every change to an agency's domains. */
    protected function finish(Agency $agency): void
    {
        Cache::forget(TrustedHosts::CACHE_KEY);
        $agency->unsetRelation('primaryDomain')->unsetRelation('domains');
        $agency->touchContent();
    }

    protected function log(string $action, string $description, AgencyDomain $domain, ?array $changes = null): void
    {
        $this->audit->record($action, $description, $domain, $domain->agency_id, $changes);
    }

    /** Active domains of the agency, optionally ignoring one row. */
    protected function activeCount(Agency $agency, ?AgencyDomain $except = null): int
    {
        return AgencyDomain::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->where('status', \App\Enums\DomainStatus::Active)
            ->when($except, fn ($q) => $q->whereKeyNot($except->getKey()))
            ->count();
    }
}
