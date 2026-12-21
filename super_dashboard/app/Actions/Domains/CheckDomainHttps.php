<?php

namespace App\Actions\Domains;

use App\Models\AgencyDomain;

/**
 * Finds out whether a verified custom domain is really served over HTTPS with a valid certificate.
 * The platform does not issue certificates; this only records what a TLS handshake observes.
 */
class CheckDomainHttps extends DomainAction
{
    /** @return array{ok: bool, message: string} */
    public function handle(AgencyDomain $domain): array
    {
        if ($domain->isManaged()) {
            throw new DomainRuleException('Managed subdomains are covered by the platform wildcard certificate.');
        }

        if (! $domain->isActive() || ! $domain->isVerified()) {
            throw new DomainRuleException('Verify the domain first. A certificate can only be issued for a verified domain.');
        }

        $error = $this->probe($domain->host);
        $from = $domain->ssl_status;

        $domain->forceFill([
            'ssl_status' => $error === null ? AgencyDomain::SSL_ACTIVE : AgencyDomain::SSL_ACTION_REQUIRED,
            'last_checked_at' => now(),
        ])->save();

        if ($from !== $domain->ssl_status) {
            $this->log('domain.https_checked', "HTTPS check for {$domain->host}: ".($error === null ? 'valid certificate' : 'no valid certificate'), $domain,
                ['ssl_status' => ['from' => $from, 'to' => $domain->ssl_status]]);
        }

        $this->finish($domain->agency);

        return $error === null
            ? ['ok' => true, 'message' => "{$domain->host} is served over HTTPS with a valid certificate."]
            : ['ok' => false, 'message' => "No valid certificate found for {$domain->host}: $error"];
    }

    /**
     * TLS handshake on port 443 with full peer + host name verification.
     * Returns null when a valid certificate for $host was presented, otherwise the reason.
     */
    protected function probe(string $host): ?string
    {
        $context = stream_context_create(['ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'peer_name' => $host,
            'SNI_enabled' => true,
            'capture_peer_cert' => false,
        ]]);

        $errno = 0;
        $errstr = '';
        $warning = null;

        set_error_handler(function (int $severity, string $message) use (&$warning): bool {
            $warning = $message;

            return true;
        });

        try {
            $socket = stream_socket_client("ssl://$host:443", $errno, $errstr, 6, STREAM_CLIENT_CONNECT, $context);
        } finally {
            restore_error_handler();
        }

        if ($socket === false) {
            $reason = trim($errstr) !== '' ? $errstr : (string) $warning;
            $reason = (string) preg_replace('/^stream_socket_client\(\):\s*/', '', $reason);

            return mb_substr($reason !== '' ? $reason : 'the server could not be reached on port 443', 0, 200);
        }

        fclose($socket);

        return null;
    }
}
