<?php

namespace App\Tenancy;

use App\Enums\DomainStatus;
use App\Models\Agency;
use App\Models\AgencyDomain;
use Illuminate\Contracts\Cache\Repository as Cache;

/**
 * Maps a normalised hostname to the agency it is allowed to serve.
 *
 * Only ACTIVE domain rows resolve: a custom domain that has not passed ownership
 * verification can never be used to reach a tenant, whatever Host header is sent.
 */
final class DomainResolver
{
    public function __construct(private readonly Cache $cache) {}

    public function resolve(string $host): ?Agency
    {
        $agencyId = $this->cache->remember(
            self::cacheKey($host),
            config('tenancy.resolution_cache_ttl'),
            fn () => AgencyDomain::query()
                ->where('host', $host)
                ->where('status', DomainStatus::Active)
                ->value('agency_id') ?? 0,
        );

        if (! $agencyId) {
            return null;
        }

        return Agency::query()
            ->with(['theme', 'branding.logo', 'branding.logoLight', 'branding.favicon', 'settings', 'primaryDomain'])
            ->find($agencyId);
    }

    public function isKnownHost(string $host): bool
    {
        return (bool) $this->cache->remember(
            self::cacheKey($host),
            config('tenancy.resolution_cache_ttl'),
            fn () => AgencyDomain::query()
                ->where('host', $host)
                ->where('status', DomainStatus::Active)
                ->value('agency_id') ?? 0,
        );
    }

    public function forget(string $host): void
    {
        $this->cache->forget(self::cacheKey($host));
    }

    public static function cacheKey(string $host): string
    {
        return 'tenancy:host:'.sha1($host);
    }
}
