<?php

namespace App\Services\Website;

use App\Models\Agency;
use App\Models\AgencyDomain;
use Illuminate\Support\Str;

/**
 * Generates and validates agency slugs. The slug doubles as the managed subdomain label,
 * so it must be a valid DNS label, unique, and not a reserved platform name.
 */
class SubdomainService
{
    public const int MAX_LENGTH = 40;

    public function normalize(string $value): string
    {
        $slug = Str::slug(Str::ascii($value));
        $slug = trim(substr($slug, 0, self::MAX_LENGTH), '-');

        return $slug !== '' ? $slug : 'agency';
    }

    public function hostFor(string $slug): string
    {
        return $slug.'.'.config('tenancy.base_domain');
    }

    public function isReserved(string $slug): bool
    {
        return in_array($slug, config('tenancy.reserved_subdomains', []), true);
    }

    public function isAvailable(string $slug, ?int $ignoreAgencyId = null): bool
    {
        if ($this->isReserved($slug) || ! preg_match('/^(?!-)[a-z0-9-]{2,'.self::MAX_LENGTH.'}(?<!-)$/', $slug)) {
            return false;
        }

        $slugTaken = Agency::withTrashed()->where('slug', $slug)
            ->when($ignoreAgencyId, fn ($q) => $q->whereKeyNot($ignoreAgencyId))->exists();

        $hostTaken = AgencyDomain::query()->withoutGlobalScopes()->where('host', $this->hostFor($slug))
            ->when($ignoreAgencyId, fn ($q) => $q->where('agency_id', '!=', $ignoreAgencyId))->exists();

        return ! $slugTaken && ! $hostTaken;
    }

    /** First free slug derived from $desired: royal-horizon, royal-horizon-2, royal-horizon-3 … */
    public function unique(string $desired): string
    {
        $base = $this->normalize($desired);

        if ($this->isReserved($base) || strlen($base) < 2) {
            $base = substr($base.'-travel', 0, self::MAX_LENGTH);
        }

        $candidate = $base;
        $n = 1;

        while (! $this->isAvailable($candidate)) {
            $suffix = '-'.(++$n);
            $candidate = substr($base, 0, self::MAX_LENGTH - strlen($suffix)).$suffix;
        }

        return $candidate;
    }
}
