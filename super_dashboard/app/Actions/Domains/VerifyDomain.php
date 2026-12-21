<?php

namespace App\Actions\Domains;

use App\Enums\DomainStatus;
use App\Models\AgencyDomain;
use App\Services\Domains\DomainVerifier;
use App\Services\Domains\VerificationResult;
use App\Services\AuditLogger;

/**
 * Runs the ownership check for a custom domain. Only a successful check activates the domain;
 * a failed one leaves it inactive with the reason. The time of the check is always recorded.
 */
class VerifyDomain extends DomainAction
{
    public function __construct(AuditLogger $audit, private readonly DomainVerifier $verifier)
    {
        parent::__construct($audit);
    }

    public function handle(AgencyDomain $domain): VerificationResult
    {
        if (! $domain->isCustom()) {
            throw new DomainRuleException('Managed subdomains do not need verification.');
        }

        if ($domain->status === DomainStatus::Disabled) {
            throw new DomainRuleException('This domain is disabled. Enable it before checking DNS again.');
        }

        if ($domain->status === DomainStatus::Active) {
            throw new DomainRuleException('This domain is already verified.');
        }

        $from = $domain->status->value;
        $result = $this->verifier->verify($domain);

        $domain->last_checked_at = now();

        if ($result->verified) {
            $domain->fill([
                'status' => DomainStatus::Active,
                'verified_at' => now(),
                'verification_method' => $result->method,
                'last_error' => null,
                // Verified, but nothing in this application issues certificates.
                'ssl_status' => AgencyDomain::SSL_ACTION_REQUIRED,
            ]);
        } else {
            $domain->fill([
                'status' => DomainStatus::Failed,
                'last_error' => mb_substr((string) $result->error, 0, 480),
            ]);
        }

        $domain->save();

        $this->log(
            $result->verified ? 'domain.verified' : 'domain.verification_failed',
            $result->verified
                ? "Custom domain {$domain->host} verified via ".strtoupper((string) $result->method)
                : "Verification of {$domain->host} failed",
            $domain,
            $result->verified ? ['status' => ['from' => $from, 'to' => 'active']] : ['error' => ['from' => null, 'to' => $domain->last_error]],
        );

        $this->finish($domain->agency);

        return $result;
    }
}
