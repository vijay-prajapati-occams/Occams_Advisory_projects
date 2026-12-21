<?php

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\AgencyDomain;
use App\Models\AgencyPackage;
use App\Models\Theme;
use App\Models\WebsiteDraft;
use App\Models\WebsitePage;
use App\Support\Wizard\WizardPayload;

/** Dashboard URLs are always built for the central host, whatever host the previous request used. */
function wizardRoute(string $name, mixed $parameters = []): string
{
    return 'http://localhost'.route('admin.wizard.'.$name, $parameters, false);
}

function wizardDraft($user, array $payload = []): WebsiteDraft
{
    return WebsiteDraft::create(['user_id' => $user->id, 'step' => 1, 'payload' => [...WizardPayload::defaults(), ...$payload]]);
}

it('starts a draft and resumes it on the next visit', function () {
    $admin = superAdmin();

    $first = $this->actingAs($admin)->get(adminUrl('websites/create'));
    $draft = WebsiteDraft::sole();
    $first->assertRedirect(wizardRoute('edit', $draft));

    $this->actingAs($admin)->get(adminUrl('websites/create'))->assertRedirect(wizardRoute('edit', $draft));
    expect(WebsiteDraft::count())->toBe(1);

    $this->actingAs($admin)->get(wizardRoute('edit', $draft))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Wizard/Create')->has('themes', 4)->where('draft.id', $draft->id));
});

it('autosaves wizard input', function () {
    $admin = superAdmin();
    $draft = wizardDraft($admin);

    $this->actingAs($admin)->putJson(wizardRoute('update', $draft), [
        'step' => 2,
        'payload' => [...$draft->payload, 'name' => 'Azure Coast Journeys', 'tokens' => ['primary' => '#123456', 'accent' => 'red', 'evil' => '#ffffff'], 'unknown_key' => 'x'],
    ])->assertOk();

    $draft->refresh();
    expect($draft->step)->toBe(2)
        ->and($draft->payload['name'])->toBe('Azure Coast Journeys')
        ->and($draft->payload['tokens']['primary'])->toBe('#123456')
        ->and($draft->payload['tokens'])->not->toHaveKey('evil')
        ->and($draft->payload['tokens']['accent'])->toMatch('/^#[0-9a-f]{6}$/')   // invalid colour replaced by the default
        ->and($draft->payload)->not->toHaveKey('unknown_key');
});

it('renders a real preview of the draft without persisting anything', function () {
    $admin = superAdmin();
    $thailand = makeDestination('Thailand');
    $draft = wizardDraft($admin, ['name' => 'Azure Coast Journeys', 'destination_ids' => [$thailand->id], 'theme_id' => Theme::where('key', 'nova-travel')->value('id')]);

    $this->actingAs($admin)->get(wizardRoute('preview', ['draft' => $draft->id]))
        ->assertOk()
        ->assertSee('Azure Coast Journeys')
        ->assertSee('data-theme="nova-travel"', false)
        ->assertSee('Preview mode')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    $this->actingAs($admin)->get(wizardRoute('preview', ['draft' => $draft->id, 'path' => 'packages']))
        ->assertOk()->assertSee('Thailand Package 1');

    // The generator ran inside a rolled-back transaction: nothing was created.
    expect(Agency::count())->toBe(0)
        ->and(AgencyDomain::withoutGlobalScopes()->count())->toBe(0)
        ->and(WebsitePage::withoutGlobalScopes()->count())->toBe(0);
});

it('generates a complete, live website with a unique URL (acceptance test 1)', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai');
    makeDestination('Thailand');

    $draft = wizardDraft($admin, [
        'name' => 'Royal Horizon Travels',
        'short_description' => 'Refined Dubai journeys.',
        'destination_ids' => [$dubai->id],
        'theme_id' => Theme::where('key', 'luxe-voyage')->value('id'),
        'publish' => true,
        'is_demo' => false,
    ]);

    $this->actingAs($admin)->post(wizardRoute('generate', $draft))->assertRedirect(wizardRoute('done', $draft));

    $agency = Agency::sole();
    expect($agency->slug)->toBe('royal-horizon-travels')
        ->and($agency->status)->toBe(AgencyStatus::Published)
        ->and($agency->primaryDomain->host)->toBe('royal-horizon-travels.sites.test')
        ->and($agency->destinations->pluck('id')->all())->toBe([$dubai->id])
        ->and(AgencyPackage::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe(3)   // only Dubai packages
        ->and(WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe(8)
        ->and($draft->fresh()->agency_id)->toBe($agency->id);

    // The generated URL actually serves the website.
    $this->get(tenantUrl($agency, '/'))->assertOk()->assertSee('Royal Horizon Travels')->assertSee('data-theme="luxe-voyage"', false);
    $this->get(tenantUrl($agency, '/packages'))->assertOk()->assertSee('Dubai Package 1')->assertDontSee('Thailand Package 1');

    $this->actingAs($admin)->get(wizardRoute('done', $draft))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Wizard/Done')->where('isLive', true)->where('agency.url', 'http://royal-horizon-travels.sites.test/'));
});

it('is idempotent: submitting the wizard twice creates one website', function () {
    $admin = superAdmin();
    $draft = wizardDraft($admin, ['name' => 'Twice Travel', 'destination_ids' => [makeDestination()->id]]);

    $this->actingAs($admin)->post(wizardRoute('generate', $draft))->assertRedirect();
    $this->actingAs($admin)->post(wizardRoute('generate', $draft))->assertRedirect(wizardRoute('done', $draft));

    expect(Agency::count())->toBe(1);
});

it('gives a second agency with the same name its own address', function () {
    $admin = superAdmin();
    $destination = makeDestination();

    foreach ([1, 2] as $i) {
        $draft = wizardDraft($admin, ['name' => 'Sunrise Tours', 'destination_ids' => [$destination->id]]);
        $this->actingAs($admin)->post(wizardRoute('generate', $draft))->assertRedirect();
    }

    expect(Agency::orderBy('id')->pluck('slug')->all())->toBe(['sunrise-tours', 'sunrise-tours-2']);
});

it('rejects incomplete or invalid input without creating anything', function () {
    $admin = superAdmin();
    $draft = wizardDraft($admin, ['name' => '', 'destination_ids' => [], 'email' => 'not-an-email', 'phone' => 'call me maybe']);

    $this->actingAs($admin)->post(wizardRoute('generate', $draft))
        ->assertSessionHasErrors(['name', 'destination_ids', 'email', 'phone']);

    expect(Agency::count())->toBe(0);
});

it('creates a private draft when publishing is switched off', function () {
    $admin = superAdmin();
    $draft = wizardDraft($admin, ['name' => 'Quiet Launch', 'destination_ids' => [makeDestination()->id], 'publish' => false]);

    $this->actingAs($admin)->post(wizardRoute('generate', $draft))->assertRedirect();

    $agency = Agency::sole();
    expect($agency->status)->toBe(AgencyStatus::Draft);
    $this->get(tenantUrl($agency, '/'))->assertNotFound();

    $this->actingAs($admin)->get(wizardRoute('done', $draft))
        ->assertInertia(fn ($page) => $page->where('isLive', false));
});

it('never fabricates contact details, testimonials or published legal pages', function () {
    $admin = superAdmin();
    $draft = wizardDraft($admin, ['name' => 'Bare Minimum Travel', 'destination_ids' => [makeDestination()->id]]);
    $this->actingAs($admin)->post(wizardRoute('generate', $draft));

    $agency = Agency::sole();
    expect($agency->email)->toBeNull()->and($agency->phone)->toBeNull()->and($agency->address)->toBeNull();

    $home = $this->get(tenantUrl($agency, '/'))->assertOk();
    $home->assertDontSee('mailto:')->assertDontSee('tel:')->assertDontSee('wa.me')->assertDontSee('What our travellers say');

    // Legal pages exist only as unpublished, review-required placeholders.
    $legal = WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->where('type', 'legal')->get();
    expect($legal)->toHaveCount(3)->and($legal->every(fn ($page) => $page->requires_review && $page->status->value === 'draft'))->toBeTrue();
    $this->get(tenantUrl($agency, '/privacy-policy'))->assertNotFound();
});

it('keeps wizard drafts private and requires permission', function () {
    $owner = superAdmin();
    $other = superAdmin();
    $draft = wizardDraft($owner, ['name' => 'Mine']);

    $this->actingAs($other)->get(wizardRoute('edit', $draft))->assertNotFound();
    $this->actingAs($other)->post(wizardRoute('generate', $draft))->assertNotFound();

    $restricted = restrictedAdmin(); // Admin role has no agencies.create
    $this->actingAs($restricted)->get(adminUrl('websites/create'))->assertForbidden();

    auth()->logout();
    $this->get(adminUrl('websites/create'))->assertRedirect('http://localhost/login');
});
