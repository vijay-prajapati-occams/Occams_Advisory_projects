<?php

use App\Enums\AgencyStatus;
use App\Models\Inquiry;
use App\Models\Lead;

it('serves each agency only on its own hostname', function () {
    $dubai = makeDestination('Dubai');
    $thailand = makeDestination('Thailand');

    $royal = makeAgency(['name' => 'Royal Horizon Travels', 'destination_ids' => [$dubai->id], 'theme' => 'luxe-voyage']);
    $blue = makeAgency(['name' => 'Bluewave Holidays', 'destination_ids' => [$thailand->id], 'theme' => 'nova-travel']);

    $this->get(tenantUrl($royal, '/'))->assertOk()->assertSee('Royal Horizon Travels')->assertDontSee('Bluewave Holidays');
    $this->get(tenantUrl($blue, '/'))->assertOk()->assertSee('Bluewave Holidays')->assertDontSee('Royal Horizon Travels');

    // Packages follow the agency's destinations – nothing from the other tenant leaks in.
    $this->get(tenantUrl($royal, '/packages'))->assertOk()->assertSee('Dubai Package 1')->assertDontSee('Thailand Package 1');
    $this->get(tenantUrl($blue, '/packages'))->assertOk()->assertSee('Thailand Package 1')->assertDontSee('Dubai Package 1');

    // A package another agency sells is a 404 here, even with a valid master slug.
    $this->get(tenantUrl($royal, '/packages/thailand-package-1'))->assertNotFound();
    $this->get(tenantUrl($blue, '/packages/thailand-package-1'))->assertOk();
});

it('returns 404 for unknown hosts and never exposes the dashboard on an agency host', function () {
    $agency = makeAgency();

    $this->get('http://unknown.sites.test/')->assertNotFound();
    $this->get('http://evil.example.org/')->assertNotFound();
    $this->get(tenantUrl($agency, '/admin'))->assertNotFound();
    $this->get(tenantUrl($agency, '/login'))->assertNotFound();
    $this->get('http://localhost/')->assertRedirect('http://localhost/admin');
});

it('keeps unpublished, suspended and archived websites private', function (AgencyStatus $status, int $expected) {
    $agency = makeAgency(['publish' => false]);
    $agency->forceFill(['status' => $status])->save();

    // No website content is served (the suspended notice shows only the agency name).
    $this->get(tenantUrl($agency, '/'))->assertStatus($expected)->assertDontSee('Explore packages')->assertDontSee('Dubai Package 1');
})->with([
    'draft' => [AgencyStatus::Draft, 404],
    'preview' => [AgencyStatus::Preview, 404],
    'suspended' => [AgencyStatus::Suspended, 503],
    'archived' => [AgencyStatus::Archived, 410],
]);

it('unlocks an unpublished website only with its secret preview link', function () {
    $agency = makeAgency(['publish' => false]);

    $this->get(tenantUrl($agency, '/?preview=wrong-token'))->assertRedirect();
    $this->get(tenantUrl($agency, '/'))->assertNotFound();

    $response = $this->get(tenantUrl($agency, '/?preview='.$agency->preview_token));
    $response->assertRedirect()->assertCookie('taf_preview_'.$agency->id);

    $cookie = collect($response->headers->getCookies())->first(fn ($c) => $c->getName() === 'taf_preview_'.$agency->id);

    $this->withUnencryptedCookie($cookie->getName(), $cookie->getValue())
        ->get(tenantUrl($agency, '/'))
        ->assertOk()->assertSee($agency->name)->assertSee('Preview mode')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('stores an inquiry under the agency whose website received it', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);

    $this->post(tenantUrl($royal, '/inquiry'), [
        'name' => 'Asha Traveller', 'email' => 'asha@example.com', 'adults' => 2, 'message' => 'Dates in March please.',
        'agency_id' => $blue->id, // a forged tenant id must be ignored
    ])->assertRedirect();

    $inquiry = Inquiry::withoutGlobalScopes()->sole();
    expect($inquiry->agency_id)->toBe($royal->id)
        ->and(Lead::withoutGlobalScopes()->sole()->agency_id)->toBe($royal->id)
        ->and(Inquiry::withoutGlobalScopes()->where('agency_id', $blue->id)->count())->toBe(0);
});
