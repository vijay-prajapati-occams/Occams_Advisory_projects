<?php

use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Models\AuditLog;
use App\Tenancy\TenantContext;
use App\Tenancy\TrustedHosts;
use Illuminate\Support\Facades\Cache;

function domainsUrl(Agency $agency, string $path = ''): string
{
    return adminUrl("agencies/{$agency->id}/domains".($path !== '' ? '/'.ltrim($path, '/') : ''));
}

/** Adds a custom domain through the dashboard and returns the stored row. */
function addCustomDomain($admin, Agency $agency, string $host): AgencyDomain
{
    test()->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency), ['host' => $host])
        ->assertRedirect(domainsUrl($agency))->assertSessionHasNoErrors();

    return AgencyDomain::where('agency_id', $agency->id)->where('type', DomainType::Custom)->latest('id')->firstOrFail();
}

/** Public request to a hostname, without leaving a resolved tenant behind for the next dashboard call. */
function visitHost(string $host, string $path = '/')
{
    $response = test()->get("http://$host$path");
    app(TenantContext::class)->forget();

    return $response;
}

it('keeps a custom domain offline until it is verified, then serves the agency on it', function () {
    $admin = superAdmin();
    $agency = makeAgency(['name' => 'Royal Horizon Travels']);

    $domain = addCustomDomain($admin, $agency, 'https://WWW.Royal-Horizon.com/contact?x=1');

    expect($domain->host)->toBe('www.royal-horizon.com')
        ->and($domain->status)->toBe(DomainStatus::Pending)
        ->and($domain->is_primary)->toBeFalse()
        ->and($domain->verified_at)->toBeNull()
        ->and($domain->ssl_status)->toBe(AgencyDomain::SSL_PENDING)
        ->and($domain->verification_token)->toMatch('/^[a-f0-9]{40}$/');

    // Not verified → the hostname serves nothing, whatever Host header is sent.
    visitHost('www.royal-horizon.com')->assertNotFound();
    expect(TrustedHosts::patterns())->not->toContain('^www\.royal\-horizon\.com$');

    // The agency page shows the DNS records to create.
    $this->actingAs($admin)->get(domainsUrl($agency))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Domains/Agency')
            ->has('domains', 2)
            ->where('domains.1.dns.txt_name', '_taf-verify.www.royal-horizon.com')
            ->where('domains.1.dns.txt_value', $domain->verification_token)
            ->where('domains.1.dns.cname_target', config('tenancy.cname_target'))
            ->where('domains.0.dns', null));

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$domain->id}/verify"))
        ->assertRedirect()->assertSessionHas('success');

    $domain->refresh();
    expect($domain->status)->toBe(DomainStatus::Active)
        ->and($domain->verified_at)->not->toBeNull()
        ->and($domain->last_checked_at)->not->toBeNull()
        ->and($domain->last_error)->toBeNull()
        ->and($domain->verification_method)->toBe('txt')
        ->and($domain->ssl_status)->toBe(AgencyDomain::SSL_ACTION_REQUIRED)   // the app never claims a certificate it did not see
        ->and($domain->is_primary)->toBeFalse()
        ->and(TrustedHosts::patterns())->toContain('^www\.royal\-horizon\.com$')
        ->and(AuditLog::where('action', 'domain.verified')->where('agency_id', $agency->id)->exists())->toBeTrue();

    visitHost('www.royal-horizon.com')->assertOk()->assertSee('Royal Horizon Travels');
});

it('leaves a domain inactive when verification fails', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $domain = addCustomDomain($admin, $agency, 'fail.example.com');

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$domain->id}/verify"))
        ->assertRedirect()->assertSessionHas('error', fn ($message) => str_contains($message, 'Simulated DNS failure'));

    $domain->refresh();
    expect($domain->status)->toBe(DomainStatus::Failed)
        ->and($domain->verified_at)->toBeNull()
        ->and($domain->last_checked_at)->not->toBeNull()
        ->and($domain->last_error)->toContain('Simulated DNS failure')
        ->and($domain->ssl_status)->toBe(AgencyDomain::SSL_PENDING);

    visitHost('fail.example.com')->assertNotFound();

    // It can never become primary in that state.
    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$domain->id}/primary"))->assertSessionHas('error');
    expect($domain->fresh()->is_primary)->toBeFalse();
});

it('only lets verified domains become primary and keeps exactly one primary', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $subdomain = $agency->domains()->where('type', DomainType::Subdomain)->sole();
    $custom = addCustomDomain($admin, $agency, 'travel.example.com');

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$custom->id}/primary"))
        ->assertRedirect()->assertSessionHas('error');

    expect($custom->fresh()->is_primary)->toBeFalse()->and($subdomain->fresh()->is_primary)->toBeTrue();

    $this->actingAs($admin)->post(domainsUrl($agency, "{$custom->id}/verify"));
    $version = $agency->fresh()->content_version;
    Cache::put(TrustedHosts::CACHE_KEY, ['stale.example.com'], 300);

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$custom->id}/primary"))
        ->assertRedirect()->assertSessionHas('success');

    expect($custom->fresh()->is_primary)->toBeTrue()
        ->and($subdomain->fresh()->is_primary)->toBeFalse()
        ->and(AgencyDomain::where('agency_id', $agency->id)->where('is_primary', true)->count())->toBe(1)
        ->and($agency->fresh()->primaryDomain->host)->toBe('travel.example.com')
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version)
        ->and(Cache::has(TrustedHosts::CACHE_KEY))->toBeFalse();

    // Both hosts keep serving the site.
    visitHost('travel.example.com')->assertOk();
    visitHost($subdomain->host)->assertOk();
});

it('rejects invalid, central, managed and duplicate hostnames', function (string $host) {
    $admin = superAdmin();
    $agency = makeAgency(['name' => 'Royal Horizon Travels']);
    $other = makeAgency(['name' => 'Bluewave Holidays']);
    addCustomDomain($admin, $other, 'taken.example.com');

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency), ['host' => $host])
        ->assertRedirect(domainsUrl($agency))->assertSessionHasErrors('host');

    expect(AgencyDomain::where('agency_id', $agency->id)->where('type', DomainType::Custom)->count())->toBe(0);
})->with([
    'not a hostname' => ['not a domain'],
    'single label' => ['intranet'],
    'ip address' => ['203.0.113.10'],
    'bad characters' => ['exa_mple.com'],
    'label starting with hyphen' => ['-bad.example.com'],
    'central domain' => ['localhost'],
    'base domain itself' => ['sites.test'],
    'under the managed base domain' => ['anything.sites.test'],
    'deep under the managed base domain' => ['a.b.sites.test'],
    'cname target' => ['sites.localhost'],
    'duplicate on another agency' => ['taken.example.com'],
    'duplicate (case + url form)' => ['HTTPS://Taken.Example.com/'],
]);

it('changes the managed subdomain: the new host works, the old one stops', function () {
    $admin = superAdmin();
    $agency = makeAgency(['name' => 'Royal Horizon Travels']);
    $other = makeAgency(['name' => 'Bluewave Holidays']);
    $oldHost = $agency->primaryDomain->host;
    $oldSlug = $agency->slug;

    visitHost($oldHost)->assertOk();   // also warms the host → agency cache

    $url = adminUrl("agencies/{$agency->id}/subdomain");

    // Reserved, malformed and taken labels are refused.
    foreach (['admin', 'www', '-royal', 'ro yal', 'a', $other->slug] as $bad) {
        $this->actingAs($admin)->from(domainsUrl($agency))->put($url, ['subdomain' => $bad])->assertSessionHasErrors('subdomain');
    }
    expect($agency->fresh()->slug)->toBe($oldSlug);

    $this->actingAs($admin)->from(domainsUrl($agency))->put($url, ['subdomain' => 'Royal-Escapes'])
        ->assertRedirect(domainsUrl($agency))->assertSessionHasNoErrors()->assertSessionHas('success');

    $agency->refresh();
    expect($agency->slug)->toBe('royal-escapes')
        ->and($agency->domains()->where('type', DomainType::Subdomain)->sole()->host)->toBe('royal-escapes.sites.test')
        ->and(AgencyDomain::where('host', $oldHost)->exists())->toBeFalse()
        ->and(AuditLog::where('action', 'domain.subdomain_changed')->where('agency_id', $agency->id)->count())->toBe(1);

    visitHost('royal-escapes.sites.test')->assertOk()->assertSee('Royal Horizon Travels');
    visitHost($oldHost)->assertNotFound();
});

it('protects the managed subdomain, the primary and the last active domain', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $subdomain = $agency->domains()->where('type', DomainType::Subdomain)->sole();

    // The managed subdomain can never be removed, and as the only active domain it cannot be disabled.
    $this->actingAs($admin)->from(domainsUrl($agency))->delete(domainsUrl($agency, (string) $subdomain->id))->assertSessionHas('error');
    $this->actingAs($admin)->from(domainsUrl($agency))->patch(domainsUrl($agency, "{$subdomain->id}/status"), ['enabled' => false])->assertSessionHas('error');
    expect($subdomain->fresh()->status)->toBe(DomainStatus::Active);

    $custom = addCustomDomain($admin, $agency, 'holidays.example.com');
    $this->actingAs($admin)->post(domainsUrl($agency, "{$custom->id}/verify"));
    visitHost('holidays.example.com')->assertOk();

    // Disable: stops resolving immediately. Enable: back without re-verification because ownership was proven.
    $this->actingAs($admin)->from(domainsUrl($agency))->patch(domainsUrl($agency, "{$custom->id}/status"), ['enabled' => false])->assertSessionHas('success');
    expect($custom->fresh()->status)->toBe(DomainStatus::Disabled);
    visitHost('holidays.example.com')->assertNotFound();

    $this->actingAs($admin)->from(domainsUrl($agency))->post(domainsUrl($agency, "{$custom->id}/primary"))->assertSessionHas('error');

    $this->actingAs($admin)->from(domainsUrl($agency))->patch(domainsUrl($agency, "{$custom->id}/status"), ['enabled' => true])->assertSessionHas('success');
    expect($custom->fresh()->status)->toBe(DomainStatus::Active);

    // A never-verified domain that is disabled and re-enabled goes back to pending, not active.
    $pending = addCustomDomain($admin, $agency, 'pending.example.com');
    $this->actingAs($admin)->patch(domainsUrl($agency, "{$pending->id}/status"), ['enabled' => false]);
    $this->actingAs($admin)->patch(domainsUrl($agency, "{$pending->id}/status"), ['enabled' => true]);
    expect($pending->fresh()->status)->toBe(DomainStatus::Pending);
    visitHost('pending.example.com')->assertNotFound();

    // The primary domain cannot be disabled or removed.
    $this->actingAs($admin)->post(domainsUrl($agency, "{$custom->id}/primary"));
    $this->actingAs($admin)->from(domainsUrl($agency))->patch(domainsUrl($agency, "{$custom->id}/status"), ['enabled' => false])->assertSessionHas('error');
    $this->actingAs($admin)->from(domainsUrl($agency))->delete(domainsUrl($agency, (string) $custom->id))->assertSessionHas('error');
    expect($custom->fresh()->status)->toBe(DomainStatus::Active);

    // Back to the subdomain as primary → the custom domain can be removed and stops serving.
    $this->actingAs($admin)->post(domainsUrl($agency, "{$subdomain->id}/primary"));
    $this->actingAs($admin)->from(domainsUrl($agency))->delete(domainsUrl($agency, (string) $custom->id))->assertSessionHas('success');

    expect(AgencyDomain::find($custom->id))->toBeNull()
        ->and($subdomain->fresh()->is_primary)->toBeTrue();
    visitHost('holidays.example.com')->assertNotFound();
});

it('scopes domain management to the admin\'s own agencies', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $manager = restrictedAdmin([$royal], ['domains.manage']);
    $blueDomain = $blue->domains()->sole();
    $royalDomain = $royal->domains()->sole();

    // Central table: only their agency's domains.
    $this->actingAs($manager)->get(adminUrl('domains'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Domains/Index')->where('domains.total', 1)->where('domains.data.0.host', $royalDomain->host)->has('agencies', 1));

    $this->actingAs($manager)->get(domainsUrl($royal))->assertOk();
    $this->actingAs($manager)->get(domainsUrl($blue))->assertForbidden();
    $this->actingAs($manager)->post(domainsUrl($blue), ['host' => 'sneaky.example.com'])->assertForbidden();
    $this->actingAs($manager)->put(adminUrl("agencies/{$blue->id}/subdomain"), ['subdomain' => 'stolen'])->assertForbidden();
    $this->actingAs($manager)->delete(domainsUrl($blue, (string) $blueDomain->id))->assertForbidden();

    // A domain id from another agency under their own agency's URL does not exist (scoped binding).
    $this->actingAs($manager)->post(domainsUrl($royal, "{$blueDomain->id}/primary"))->assertNotFound();
    $this->actingAs($manager)->delete(domainsUrl($royal, (string) $blueDomain->id))->assertNotFound();

    expect(AgencyDomain::where('host', 'sneaky.example.com')->exists())->toBeFalse()
        ->and($blue->fresh()->slug)->not->toBe('stolen');

    // The central table for a Super Admin lists every domain and can be filtered.
    $admin = superAdmin();
    addCustomDomain($admin, $blue, 'bluewave.example.com');

    $this->actingAs($admin)->get(adminUrl('domains'))->assertOk()->assertInertia(fn ($page) => $page->where('domains.total', 3)->where('counts.pending', 1)->where('counts.active', 2));
    $this->actingAs($admin)->get(adminUrl('domains?type=custom&status=pending&search=bluewave'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('domains.total', 1)->where('domains.data.0.host', 'bluewave.example.com')->where('domains.data.0.agency.name', 'Bluewave Holidays'));
    $this->actingAs($admin)->get(adminUrl('domains?sort=host&direction=desc'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('domains.data.0.host', $royalDomain->host));
});
