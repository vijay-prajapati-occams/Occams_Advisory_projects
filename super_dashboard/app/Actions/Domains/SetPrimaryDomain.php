<?php

namespace App\Actions\Domains;

use App\Models\AgencyDomain;
use Illuminate\Support\Facades\DB;

/** Makes one ACTIVE domain the agency's primary (canonical) host. Exactly one primary exists per agency. */
class SetPrimaryDomain extends DomainAction
{
    public function handle(AgencyDomain $domain): AgencyDomain
    {
        $agency = $domain->agency;

        $previous = DB::transaction(function () use ($domain): ?string {
            // Lock the agency's domain rows so two concurrent changes cannot both leave a primary behind.
            $rows = AgencyDomain::query()->withoutGlobalScopes()->where('agency_id', $domain->agency_id)->lockForUpdate()->get();
            $current = $rows->firstWhere('id', $domain->id);

            if ($current === null || ! $current->isActive() || ! $current->isVerified()) {
                throw new DomainRuleException('Only verified, active domains can be the primary domain.');
            }

            $previous = $rows->firstWhere('is_primary', true);

            AgencyDomain::query()->withoutGlobalScopes()->where('agency_id', $domain->agency_id)
                ->whereKeyNot($domain->id)->where('is_primary', true)->update(['is_primary' => false]);

            $current->forceFill(['is_primary' => true])->save();

            return $previous?->id === $current->id ? null : $previous?->host;
        });

        $domain->refresh();

        $this->log('domain.primary_changed', "{$domain->host} is now the primary domain of \"{$agency->name}\"", $domain,
            ['primary' => ['from' => $previous, 'to' => $domain->host]]);
        $this->finish($agency);

        return $domain;
    }
}
