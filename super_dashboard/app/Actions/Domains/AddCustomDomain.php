<?php

namespace App\Actions\Domains;

use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Tenancy\HostNormalizer;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

/**
 * Attaches a customer-owned hostname to an agency. The domain starts as PENDING with a random
 * verification token: it does not resolve to the website until ownership has been proven.
 */
class AddCustomDomain extends DomainAction
{
    public function handle(Agency $agency, string $input): AgencyDomain
    {
        $host = self::normalise($input);

        if ($host === null) {
            $this->fail('Enter a valid domain name such as www.example.com (no http://, paths or ports).');
        }

        if (HostNormalizer::isCentral($host)) {
            $this->fail('This hostname serves the dashboard and cannot be attached to a website.');
        }

        $base = (string) config('tenancy.base_domain');

        if ($host === $base || str_ends_with($host, '.'.$base)) {
            $this->fail("Hostnames under $base are managed subdomains. Change the website's subdomain instead.");
        }

        if ($host === strtolower(rtrim((string) config('tenancy.cname_target'), '.'))) {
            $this->fail('This hostname is the platform CNAME target and cannot be used as a website domain.');
        }

        if (AgencyDomain::query()->withoutGlobalScopes()->where('host', $host)->exists()) {
            $this->fail('This domain is already connected to a website on this platform.');
        }

        try {
            $domain = AgencyDomain::create([
                'agency_id' => $agency->getKey(),
                'host' => $host,
                'type' => DomainType::Custom,
                'status' => DomainStatus::Pending,
                'is_primary' => false,
                'verification_token' => bin2hex(random_bytes(20)),
                'ssl_status' => AgencyDomain::SSL_PENDING,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two admins adding the same host at once: the unique index is the final arbiter.
            $this->fail('This domain is already connected to a website on this platform.');
        }

        $this->log('domain.added', "Custom domain $host added to \"{$agency->name}\" (pending verification)", $domain);
        $this->finish($agency);

        return $domain;
    }

    /**
     * Canonical hostname for what an admin typed or pasted (a full URL is tolerated), or null when it
     * is not a public, fully-qualified domain name.
     */
    public static function normalise(string $input): ?string
    {
        $value = trim($input);
        $value = (string) preg_replace('#^[a-z][a-z0-9+.-]*://#i', '', $value);   // pasted URL scheme
        $value = (string) preg_replace('#[/?\#].*$#', '', $value);                  // path, query, fragment

        if ($value === '' || str_contains($value, '@') || str_contains($value, ':') || preg_match('/\s/', $value)) {
            return null;
        }

        $host = HostNormalizer::normalize($value);

        if ($host === null || filter_var($host, FILTER_VALIDATE_IP) || ! str_contains($host, '.')) {
            return null;
        }

        $labels = explode('.', $host);
        $tld = end($labels);

        // A real top-level label: letters only (or punycode), at least two characters.
        return preg_match('/^([a-z]{2,63}|xn--[a-z0-9-]{2,59})$/', $tld) ? $host : null;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['host' => $message]);
    }
}
