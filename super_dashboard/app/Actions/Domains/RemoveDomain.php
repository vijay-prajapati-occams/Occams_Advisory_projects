<?php

namespace App\Actions\Domains;

use App\Models\AgencyDomain;

/** Detaches a custom domain. The managed subdomain and the last active domain can never be removed. */
class RemoveDomain extends DomainAction
{
    public function handle(AgencyDomain $domain): void
    {
        $agency = $domain->agency;

        if ($domain->isManaged()) {
            throw new DomainRuleException('The managed subdomain cannot be removed. You can change it instead.');
        }

        if ($domain->isActive() && $this->activeCount($agency, $domain) === 0) {
            throw new DomainRuleException('This is the website\'s only active domain and cannot be removed.');
        }

        if ($domain->is_primary) {
            throw new DomainRuleException('The primary domain cannot be removed. Make another domain primary first.');
        }

        $host = $domain->host;
        $this->log('domain.removed', "Custom domain $host removed from \"{$agency->name}\"", $domain);

        $domain->delete();   // the model hook drops the cached host → agency mapping

        $this->finish($agency);
    }
}
