<?php

namespace App\Services\Domains;

use App\Models\AgencyDomain;

/**
 * Ownership check through public DNS. Either record is sufficient:
 *   TXT   _taf-verify.<domain>  →  the domain's verification token
 *   CNAME <domain>              →  the platform CNAME target
 */
class DnsDomainVerifier implements DomainVerifier
{
    public function verify(AgencyDomain $domain): VerificationResult
    {
        $token = (string) $domain->verification_token;

        if ($token === '') {
            return VerificationResult::failed('This domain has no verification token. Remove it and add it again.');
        }

        foreach ($this->records($domain->txtRecordName(), DNS_TXT) as $record) {
            $value = $record['txt'] ?? implode('', $record['entries'] ?? []);

            if (hash_equals($token, trim((string) $value))) {
                return VerificationResult::ok('txt');
            }
        }

        $target = strtolower(rtrim((string) config('tenancy.cname_target'), '.'));

        foreach ($this->records($domain->host, DNS_CNAME) as $record) {
            if ($target !== '' && strtolower(rtrim((string) ($record['target'] ?? ''), '.')) === $target) {
                // A CNAME alone proves routing, not ownership intent – require the TXT token as well
                // unless the token is also published at the apex TXT record.
                foreach ($this->records($domain->host, DNS_TXT) as $txt) {
                    if (hash_equals($token, trim((string) ($txt['txt'] ?? '')))) {
                        return VerificationResult::ok('cname');
                    }
                }
            }
        }

        return VerificationResult::failed(
            "No matching DNS record found yet. Add a TXT record {$domain->txtRecordName()} with the verification token. DNS changes can take up to 48 hours to propagate."
        );
    }

    /** @return list<array<string, mixed>> */
    protected function records(string $name, int $type): array
    {
        $records = @dns_get_record($name, $type);

        return is_array($records) ? $records : [];
    }
}
