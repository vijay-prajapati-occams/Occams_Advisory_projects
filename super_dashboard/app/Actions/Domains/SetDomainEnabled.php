<?php

namespace App\Actions\Domains;

use App\Enums\DomainStatus;
use App\Models\AgencyDomain;

/**
 * Disables a domain (it stops resolving immediately) or enables it again.
 * Re-enabling never skips verification: an unverified custom domain goes back to PENDING.
 */
class SetDomainEnabled extends DomainAction
{
    public function handle(AgencyDomain $domain, bool $enabled): AgencyDomain
    {
        $agency = $domain->agency;
        $from = $domain->status;

        if ($enabled) {
            if ($domain->status !== DomainStatus::Disabled) {
                throw new DomainRuleException('This domain is not disabled.');
            }

            $domain->status = $domain->isVerified() ? DomainStatus::Active : DomainStatus::Pending;
        } else {
            if ($domain->status === DomainStatus::Disabled) {
                throw new DomainRuleException('This domain is already disabled.');
            }

            if ($domain->is_primary) {
                throw new DomainRuleException('The primary domain cannot be disabled. Make another domain primary first.');
            }

            if ($domain->isActive() && $this->activeCount($agency, $domain) === 0) {
                throw new DomainRuleException('This is the website\'s only active domain and cannot be disabled.');
            }

            $domain->status = DomainStatus::Disabled;
        }

        $domain->save();

        $this->log($enabled ? 'domain.enabled' : 'domain.disabled', "Domain {$domain->host} ".($enabled ? 'enabled' : 'disabled'), $domain,
            ['status' => ['from' => $from->value, 'to' => $domain->status->value]]);
        $this->finish($agency);

        return $domain;
    }
}
