<?php

namespace App\Services\Domains;

use App\Models\AgencyDomain;

interface DomainVerifier
{
    /** Proves the agency controls the custom domain. Never throws: failures are returned. */
    public function verify(AgencyDomain $domain): VerificationResult;
}
