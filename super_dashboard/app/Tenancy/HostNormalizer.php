<?php

namespace App\Tenancy;

/**
 * Turns an untrusted Host header into a canonical hostname, or null when it is not a valid one.
 */
final class HostNormalizer
{
    public static function normalize(?string $host): ?string
    {
        if ($host === null) {
            return null;
        }

        $host = strtolower(trim($host));

        // Strip a port (but leave bracketed IPv6 literals, which we never treat as tenants).
        if (str_starts_with($host, '[')) {
            return null;
        }
        if (($colon = strrpos($host, ':')) !== false) {
            $host = substr($host, 0, $colon);
        }

        $host = rtrim($host, '.');

        if ($host === '' || strlen($host) > 253) {
            return null;
        }

        // Internationalised names are compared in their ASCII (punycode) form.
        if (preg_match('/[^\x20-\x7e]/', $host) && function_exists('idn_to_ascii')) {
            $ascii = idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if ($ascii === false) {
                return null;
            }
            $host = strtolower($ascii);
        }

        foreach (explode('.', $host) as $label) {
            if (! preg_match('/^(?!-)[a-z0-9-]{1,63}(?<!-)$/', $label)) {
                return null;
            }
        }

        return $host;
    }

    public static function isCentral(string $host): bool
    {
        return in_array($host, config('tenancy.central_domains', []), true);
    }

    /** Returns the subdomain label when the host is a direct child of the managed base domain. */
    public static function managedLabel(string $host): ?string
    {
        $suffix = '.'.config('tenancy.base_domain');

        if (! str_ends_with($host, $suffix)) {
            return null;
        }

        $label = substr($host, 0, -strlen($suffix));

        return ($label !== '' && ! str_contains($label, '.')) ? $label : null;
    }
}
