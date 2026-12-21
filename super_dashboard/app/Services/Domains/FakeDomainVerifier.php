<?php

namespace App\Services\Domains;

use App\Models\AgencyDomain;

/**
 * Local development / tests only (TENANCY_DOMAIN_VERIFIER=fake). Approves every domain
 * except hosts starting with "fail." so both outcomes can be exercised without real DNS.
 */
class FakeDomainVerifier implements DomainVerifier
{
    public function verify(AgencyDomain $domain): VerificationResult
    {
        return str_starts_with($domain->host, 'fail.')
            ? VerificationResult::failed('Simulated DNS failure for this hostname.')
            : VerificationResult::ok('txt');
    }
}
