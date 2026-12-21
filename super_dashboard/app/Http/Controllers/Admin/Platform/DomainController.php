<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Actions\Domains\AddCustomDomain;
use App\Actions\Domains\ChangeManagedSubdomain;
use App\Actions\Domains\CheckDomainHttps;
use App\Actions\Domains\DomainRuleException;
use App\Actions\Domains\RemoveDomain;
use App\Actions\Domains\SetDomainEnabled;
use App\Actions\Domains\SetPrimaryDomain;
use App\Actions\Domains\VerifyDomain;
use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Services\Website\SubdomainService;
use App\Support\Admin\AgencyPresenter;
use App\Support\Admin\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Domain Manager: the central table of every hostname plus the per-agency Domains tab.
 * Every change is authorised against the agency that owns the domain and carried out by an action class.
 */
class DomainController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('domains.manage');

        $user = $request->user();
        $agencyId = $request->query('agency');

        $query = AgencyDomain::query()->visibleTo($user)
            ->select('agency_domains.*')
            ->selectSub(Agency::query()->withTrashed()->select('name')->whereColumn('agencies.id', 'agency_domains.agency_id')->limit(1), 'agency_name')
            ->with(['agency:id,name,slug,status'])
            ->whereHas('agency')
            ->search($request->query('search'))
            ->when(in_array($request->query('type'), DomainType::values(), true), fn ($q) => $q->where('agency_domains.type', $request->query('type')))
            ->when(in_array($request->query('status'), DomainStatus::values(), true), fn ($q) => $q->where('agency_domains.status', $request->query('status')))
            ->when($request->query('primary') === 'yes', fn ($q) => $q->where('agency_domains.is_primary', true))
            ->when($request->query('primary') === 'no', fn ($q) => $q->where('agency_domains.is_primary', false))
            ->when(is_string($agencyId) && ctype_digit($agencyId), fn ($q) => $q->where('agency_domains.agency_id', (int) $agencyId));

        $domains = TableQuery::for($query, $request)
            ->sortable([
                'host', 'agency' => 'agency_name', 'type', 'status', 'is_primary', 'ssl_status', 'verified_at', 'last_checked_at', 'created_at',
            ], default: 'agency')
            ->paginate()
            ->through(fn (AgencyDomain $domain) => $this->present($domain));

        $counts = AgencyDomain::query()->visibleTo($user)->whereHas('agency')->toBase()
            ->selectRaw('status, count(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status');

        return Inertia::render('Domains/Index', [
            'domains' => $domains,
            'filters' => TableQuery::filters($request, ['search', 'type', 'status', 'primary', 'agency']),
            'types' => DomainType::options(),
            'statuses' => DomainStatus::options(),
            'counts' => $counts,
            'agencies' => Agency::query()->accessibleBy($user)->orderBy('name')->get(['id', 'name'])
                ->map(fn (Agency $agency) => ['value' => $agency->id, 'label' => $agency->name]),
            'platform' => $this->platform(),
        ]);
    }

    /** The agency's Domains tab. */
    public function agency(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'domains.manage');

        $domains = $agency->domains()->orderByRaw("case when type = 'subdomain' then 0 else 1 end")->orderBy('created_at')->orderBy('id')->get();
        $domains->each->setRelation('agency', $agency);

        return Inertia::render('Domains/Agency', [
            'agency' => AgencyPresenter::summary($agency),
            'domains' => $domains->map(fn (AgencyDomain $domain) => $this->present($domain))->values(),
            'managed' => [
                'label' => $agency->slug,
                'max_length' => SubdomainService::MAX_LENGTH,
            ],
            'platform' => $this->platform(),
        ]);
    }

    public function store(Request $request, Agency $agency, AddCustomDomain $add): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        $data = $request->validate(['host' => ['required', 'string', 'max:255']], ['host.required' => 'Enter the domain name you want to connect.']);

        $domain = $add->handle($agency, $data['host']);

        return back()->with('success', "{$domain->host} was added. Create the DNS record shown below, then verify the domain.");
    }

    public function verify(Agency $agency, AgencyDomain $domain, VerifyDomain $verify): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        return $this->attempt(function () use ($domain, $agency, $verify) {
            $domain->setRelation('agency', $agency);
            $result = $verify->handle($domain);

            return $result->verified
                ? back()->with('success', "{$domain->host} is verified and now serves {$agency->name}. Issue an HTTPS certificate for it on your server next.")
                : back()->with('error', "{$domain->host} could not be verified. {$result->error}");
        });
    }

    public function primary(Agency $agency, AgencyDomain $domain, SetPrimaryDomain $setPrimary): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        return $this->attempt(function () use ($domain, $agency, $setPrimary) {
            $domain->setRelation('agency', $agency);
            $setPrimary->handle($domain);

            return back()->with('success', "{$domain->host} is now the primary domain of {$agency->name}.");
        });
    }

    /** Disable / enable. */
    public function status(Request $request, Agency $agency, AgencyDomain $domain, SetDomainEnabled $toggle): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        $data = $request->validate(['enabled' => ['required', 'boolean']]);

        return $this->attempt(function () use ($domain, $agency, $toggle, $data) {
            $domain->setRelation('agency', $agency);
            $domain = $toggle->handle($domain, (bool) $data['enabled']);

            return back()->with('success', match ($domain->status) {
                DomainStatus::Disabled => "{$domain->host} is disabled and no longer serves the website.",
                DomainStatus::Active => "{$domain->host} is enabled again.",
                default => "{$domain->host} is enabled but still needs to be verified.",
            });
        });
    }

    public function https(Agency $agency, AgencyDomain $domain, CheckDomainHttps $check): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        return $this->attempt(function () use ($domain, $agency, $check) {
            $domain->setRelation('agency', $agency);
            $result = $check->handle($domain);

            return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
        });
    }

    public function destroy(Agency $agency, AgencyDomain $domain, RemoveDomain $remove): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        return $this->attempt(function () use ($domain, $agency, $remove) {
            $host = $domain->host;
            $domain->setRelation('agency', $agency);
            $remove->handle($domain);

            return back()->with('success', "$host was removed.");
        });
    }

    public function subdomain(Request $request, Agency $agency, ChangeManagedSubdomain $change): RedirectResponse
    {
        $this->authorizeAgency($agency, 'domains.manage');

        $data = $request->validate(['subdomain' => ['required', 'string', 'max:63']]);
        $previous = $agency->slug;

        $domain = $change->handle($agency, $data['subdomain']);

        return back()->with('success', $previous === $agency->slug
            ? 'The subdomain is unchanged.'
            : "The website now lives at {$domain->host}. The old address stopped working immediately.");
    }

    /** Rule violations are shown as a flash error instead of a server error. */
    private function attempt(callable $callback): RedirectResponse
    {
        try {
            return $callback();
        } catch (DomainRuleException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** @return array<string, mixed> */
    private function present(AgencyDomain $domain): array
    {
        return [
            'id' => $domain->id,
            'host' => $domain->host,
            'url' => $domain->url('/'),
            'type' => $domain->type->value,
            'type_label' => $domain->type->label(),
            'status' => $domain->status->value,
            'status_label' => $domain->status->label(),
            'is_primary' => $domain->is_primary,
            'is_verified' => $domain->isVerified(),
            'ssl_status' => $domain->ssl_status,
            'verification_method' => $domain->verification_method,
            'verified_at' => $domain->verified_at?->toIso8601String(),
            'last_checked_at' => $domain->last_checked_at?->toIso8601String(),
            'last_error' => $domain->last_error,
            'created_at' => $domain->created_at?->toIso8601String(),
            'agency' => [
                'id' => $domain->agency_id,
                'name' => $domain->agency?->name,
                'status' => $domain->agency?->status?->value,
            ],
            // The token is only ever sent to users who may manage this agency's domains.
            'dns' => $domain->isCustom() ? [
                'txt_name' => $domain->txtRecordName(),
                'txt_value' => (string) $domain->verification_token,
                'cname_name' => $domain->host,
                'cname_target' => (string) config('tenancy.cname_target'),
            ] : null,
        ];
    }

    /** @return array<string, mixed> */
    private function platform(): array
    {
        return [
            'base_domain' => (string) config('tenancy.base_domain'),
            'cname_target' => (string) config('tenancy.cname_target'),
            'scheme' => (string) config('tenancy.scheme'),
            // "fake" approves every domain without DNS – the UI says so instead of pretending.
            'verifier' => (string) config('tenancy.domain_verifier'),
        ];
    }
}
