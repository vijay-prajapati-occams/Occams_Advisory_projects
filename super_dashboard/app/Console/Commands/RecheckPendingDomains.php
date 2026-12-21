<?php

namespace App\Console\Commands;

use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Models\AgencyDomain;
use App\Services\Domains\DomainVerifier;
use App\Tenancy\TrustedHosts;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

/**
 * Re-runs ownership verification for custom domains that are still pending, so a domain goes
 * live shortly after its DNS records propagate without anyone pressing "Verify" again.
 */
class RecheckPendingDomains extends Command
{
    protected $signature = 'domains:recheck';

    protected $description = 'Verify pending custom domains';

    public function handle(DomainVerifier $verifier): int
    {
        $activated = 0;

        AgencyDomain::query()->withoutGlobalScopes()
            ->where('type', DomainType::Custom)->where('status', DomainStatus::Pending)
            ->where('created_at', '>=', now()->subDays(14))          // stop retrying abandoned domains
            ->each(function (AgencyDomain $domain) use ($verifier, &$activated): void {
                $result = $verifier->verify($domain);

                $domain->forceFill([
                    'last_checked_at' => now(),
                    'last_error' => $result->verified ? null : $result->error,
                    ...($result->verified ? ['status' => DomainStatus::Active, 'verified_at' => now(), 'verification_method' => $result->method] : []),
                ])->save();

                if ($result->verified) {
                    $activated++;
                    $domain->agency?->touchContent();
                }
            });

        if ($activated > 0) {
            Cache::forget(TrustedHosts::CACHE_KEY);
        }

        $this->info("$activated domain(s) verified.");

        return self::SUCCESS;
    }
}
