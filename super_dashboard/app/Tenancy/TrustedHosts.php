<?php

namespace App\Tenancy;

use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Models\AgencyDomain;
use Illuminate\Support\Facades\Cache;

/**
 * Host patterns Laravel's TrustHosts middleware accepts: central domains, managed subdomains
 * and verified custom domains. Requests with any other Host header are rejected outright.
 */
final class TrustedHosts
{
    public const string CACHE_KEY = 'tenancy:trusted-custom-hosts';

    /** @return list<string> regular expressions */
    public static function patterns(): array
    {
        $patterns = array_map(
            fn (string $host) => '^'.preg_quote($host).'$',
            config('tenancy.central_domains', []),
        );

        $patterns[] = '^[a-z0-9-]+\.'.preg_quote((string) config('tenancy.base_domain')).'$';

        try {
            $custom = Cache::remember(self::CACHE_KEY, 300, fn () => AgencyDomain::query()->withoutGlobalScopes()
                ->where('type', DomainType::Custom)->where('status', DomainStatus::Active)->pluck('host')->all());
        } catch (\Throwable) {
            $custom = []; // database not reachable yet (first deploy, migrations)
        }

        foreach ($custom as $host) {
            $patterns[] = '^'.preg_quote($host).'$';
        }

        return $patterns;
    }
}
