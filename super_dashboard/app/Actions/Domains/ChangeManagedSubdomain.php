<?php

namespace App\Actions\Domains;

use App\Enums\DomainType;
use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Services\AuditLogger;
use App\Services\Website\SubdomainService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Renames an agency's managed subdomain. The agency slug and the subdomain row always change together,
 * so the website is reachable on the new host and the old host stops resolving at once.
 */
class ChangeManagedSubdomain extends DomainAction
{
    public function __construct(AuditLogger $audit, private readonly SubdomainService $subdomains)
    {
        parent::__construct($audit);
    }

    public function handle(Agency $agency, string $input): AgencyDomain
    {
        $slug = strtolower(trim($input));

        $domain = AgencyDomain::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())->where('type', DomainType::Subdomain)->first();

        if ($domain === null) {
            $this->fail('This website has no managed subdomain.');
        }

        if ($slug === $agency->slug && $domain->host === $this->subdomains->hostFor($slug)) {
            return $domain;
        }

        if (! preg_match('/^(?!-)[a-z0-9-]{2,'.SubdomainService::MAX_LENGTH.'}(?<!-)$/', $slug)) {
            $this->fail('Use 2–'.SubdomainService::MAX_LENGTH.' lowercase letters, digits or hyphens. It cannot start or end with a hyphen.');
        }

        if ($this->subdomains->isReserved($slug)) {
            $this->fail("\"$slug\" is reserved by the platform. Choose another subdomain.");
        }

        if (! $this->subdomains->isAvailable($slug, $agency->getKey())) {
            $this->fail('This subdomain is already taken by another website.');
        }

        $oldHost = $domain->host;
        $oldSlug = $agency->slug;
        $newHost = $this->subdomains->hostFor($slug);

        try {
            DB::transaction(function () use ($agency, $domain, $slug, $newHost): void {
                // One audit entry is written below instead of one per model.
                $this->audit->withoutLogging(function () use ($agency, $domain, $slug, $newHost): void {
                    $agency->forceFill(['slug' => $slug])->save();
                    $domain->forceFill(['host' => $newHost])->save();
                });
            });
        } catch (UniqueConstraintViolationException) {
            $agency->slug = $oldSlug;
            $domain->host = $oldHost;
            $this->fail('This subdomain is already taken by another website.');
        }

        // The model hook forgets both hosts on save; do it explicitly too in case it ran inside the rolled-back scope.
        app(\App\Tenancy\DomainResolver::class)->forget($oldHost);
        app(\App\Tenancy\DomainResolver::class)->forget($newHost);

        $this->log('domain.subdomain_changed', "Managed subdomain of \"{$agency->name}\" changed from $oldHost to $newHost", $domain,
            ['host' => ['from' => $oldHost, 'to' => $newHost], 'slug' => ['from' => $oldSlug, 'to' => $slug]]);
        $this->finish($agency);

        return $domain;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['subdomain' => $message]);
    }
}
