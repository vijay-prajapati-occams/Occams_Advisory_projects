<?php

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\AgencyImport;
use App\Models\AgencyPackage;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\PageSection;
use App\Models\Theme;
use App\Models\WebsitePage;
use Illuminate\Http\UploadedFile;

it('lists only the agencies a restricted admin is assigned to', function () {
    $mine = makeAgency(['name' => 'Mine Travel']);
    $other = makeAgency(['name' => 'Other Travel']);
    $admin = restrictedAdmin([$mine]);

    $this->actingAs($admin)->get(adminUrl('agencies'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Agencies/Index')->has('agencies.data', 1)->where('agencies.data.0.name', 'Mine Travel'));

    $this->actingAs($admin)->get(adminUrl("agencies/{$mine->id}"))->assertOk();
    $this->actingAs($admin)->get(adminUrl("agencies/{$other->id}"))->assertForbidden();
    $this->actingAs($admin)->get(adminUrl("agencies/{$other->id}/preview"))->assertForbidden();
    $this->actingAs($admin)->put(adminUrl("agencies/{$other->id}"), ['name' => 'Hijacked'])->assertForbidden();

    expect($other->fresh()->name)->toBe('Other Travel');
});

it('changes branding for one agency only (acceptance test 4)', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $blueBefore = $blue->tokens()->toArray();

    $tokens = [...$royal->tokens()->toArray(), 'primary' => '#aa1155', 'accent' => '#00ccaa'];

    $this->actingAs(superAdmin())->put(adminUrl("agencies/{$royal->id}/branding"), [
        'tokens' => $tokens, 'header_style' => 'compact', 'footer_style' => 'minimal', 'font_display' => 'sora', 'font_body' => null, 'show_globe' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    expect($royal->fresh()->tokens()->get('primary'))->toBe('#aa1155')
        ->and($blue->fresh()->tokens()->toArray())->toBe($blueBefore);

    $this->get(tenantUrl($royal, '/'))->assertOk()
        ->assertSee('--c-primary:#aa1155', false)->assertSee('data-header-style="compact"', false)->assertSee('Sora Variable', false);
    $this->get(tenantUrl($blue, '/'))->assertOk()->assertDontSee('#aa1155', false)->assertSee('data-header-style="default"', false);
});

it('rejects colour values that are not plain hex codes', function () {
    $agency = makeAgency();

    $this->actingAs(superAdmin())->put(adminUrl("agencies/{$agency->id}/branding"), [
        'tokens' => [...$agency->tokens()->toArray(), 'primary' => 'red;}</style><script>alert(1)</script>'],
        'header_style' => 'default', 'footer_style' => 'default',
    ])->assertSessionHasErrors('tokens.primary');

    $this->get(tenantUrl($agency, '/'))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
});

it('switches theme without losing business information, packages or leads (acceptance test 6)', function () {
    $agency = makeAgency(['theme' => 'luxe-voyage', 'email' => 'hello@royal.example']);
    $this->post(tenantUrl($agency, '/inquiry'), ['name' => 'Asha', 'email' => 'asha@example.com'])->assertRedirect();

    $before = [
        'packages' => AgencyPackage::withoutGlobalScopes()->where('agency_id', $agency->id)->count(),
        'pages' => WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->count(),
        'sections' => PageSection::withoutGlobalScopes()->where('agency_id', $agency->id)->count(),
        'leads' => Lead::withoutGlobalScopes()->where('agency_id', $agency->id)->count(),
        'tokens' => $agency->tokens()->toArray(),
    ];

    $this->get(tenantUrl($agency, '/'))->assertSee('data-theme="luxe-voyage"', false);

    $this->actingAs(superAdmin())->put(adminUrl("agencies/{$agency->id}/theme"), [
        'theme_id' => Theme::where('key', 'nova-travel')->value('id'), 'palette' => 'keep',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $agency->refresh();
    expect($agency->theme->key)->toBe('nova-travel')
        ->and($agency->email)->toBe('hello@royal.example')
        ->and(AgencyPackage::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe($before['packages'])
        ->and(WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe($before['pages'])
        ->and(PageSection::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe($before['sections'])
        ->and(Lead::withoutGlobalScopes()->where('agency_id', $agency->id)->count())->toBe($before['leads'])
        ->and($agency->tokens()->toArray())->toBe($before['tokens']);

    auth()->logout();
    $this->get(tenantUrl($agency, '/'))->assertOk()->assertSee('data-theme="nova-travel"', false)->assertSee($agency->name);
    $this->get(tenantUrl($agency, '/packages'))->assertOk()->assertSee('Dubai Package 1');
});

it('controls publication status and only publishes websites that can be served', function () {
    $agency = makeAgency(['publish' => false]);
    $admin = superAdmin();

    $this->actingAs($admin)->patch(adminUrl("agencies/{$agency->id}/status"), ['status' => 'published'])->assertRedirect();
    expect($agency->fresh()->status)->toBe(AgencyStatus::Published);

    $this->actingAs($admin)->patch(adminUrl("agencies/{$agency->id}/status"), ['status' => 'suspended']);
    auth()->logout();
    $this->get(tenantUrl($agency, '/'))->assertStatus(503);

    // A website whose homepage is not published cannot go live.
    $this->actingAs($admin)->patch(adminUrl("agencies/{$agency->id}/status"), ['status' => 'draft']);
    WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->where('type', 'home')->update(['status' => 'draft']);

    $this->actingAs($admin)->patch(adminUrl("agencies/{$agency->id}/status"), ['status' => 'published'])->assertSessionHas('error');
    expect($agency->fresh()->status)->toBe(AgencyStatus::Draft);
});

it('requires the publish permission to change status', function () {
    $agency = makeAgency(['publish' => false]);
    $admin = restrictedAdmin([$agency]); // default Admin role: no agencies.publish

    $this->actingAs($admin)->patch(adminUrl("agencies/{$agency->id}/status"), ['status' => 'published'])->assertForbidden();
    expect($agency->fresh()->status)->toBe(AgencyStatus::Draft);
});

it('clones a website without copying leads, inquiries or contact details', function () {
    $dubai = makeDestination('Dubai');
    $source = makeAgency(['name' => 'Royal Horizon Travels', 'destination_ids' => [$dubai->id], 'email' => 'private@royal.example', 'phone' => '+971 4 555 0100', 'theme' => 'atlas-elite']);
    $this->post(tenantUrl($source, '/inquiry'), ['name' => 'Asha', 'email' => 'asha@example.com'])->assertRedirect();

    $this->actingAs(superAdmin())->post(adminUrl("agencies/{$source->id}/clone"), [
        'name' => 'Coral Bay Holidays', 'destination_ids' => [$dubai->id], 'change_colors' => true,
        'tokens' => [...$source->tokens()->toArray(), 'primary' => '#225577'], 'copy_price_overrides' => false,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $clone = Agency::where('name', 'Coral Bay Holidays')->sole();

    expect($clone->id)->not->toBe($source->id)
        ->and($clone->uuid)->not->toBe($source->uuid)
        ->and($clone->slug)->toBe('coral-bay-holidays')
        ->and($clone->status)->toBe(AgencyStatus::Draft)
        ->and($clone->cloned_from_id)->toBe($source->id)
        ->and($clone->theme_id)->toBe($source->theme_id)
        ->and($clone->email)->toBeNull()->and($clone->phone)->toBeNull()
        ->and($clone->tokens()->get('primary'))->toBe('#225577')
        ->and($clone->preview_token)->not->toBe($source->preview_token)
        ->and(AgencyPackage::withoutGlobalScopes()->where('agency_id', $clone->id)->count())->toBe(3)
        ->and(WebsitePage::withoutGlobalScopes()->where('agency_id', $clone->id)->count())->toBe(8)
        ->and(PageSection::withoutGlobalScopes()->where('agency_id', $clone->id)->count())
            ->toBe(PageSection::withoutGlobalScopes()->where('agency_id', $source->id)->count())
        // No customer data crosses over.
        ->and(Lead::withoutGlobalScopes()->where('agency_id', $clone->id)->count())->toBe(0)
        ->and(Inquiry::withoutGlobalScopes()->where('agency_id', $clone->id)->count())->toBe(0);

    // Texts were rebranded and the source is untouched.
    $sections = PageSection::withoutGlobalScopes()->where('agency_id', $clone->id)->get()->pluck('data')->toJson();
    expect($sections)->not->toContain('Royal Horizon Travels')->and($source->fresh()->name)->toBe('Royal Horizon Travels');

    // The clone has its own URL and works once published.
    $clone->forceFill(['status' => AgencyStatus::Published])->save();
    auth()->logout();
    $this->get(tenantUrl($clone, '/'))->assertOk()->assertSee('Coral Bay Holidays')->assertDontSee('Royal Horizon Travels')->assertDontSee('private@royal.example');
});

it('creates several agencies from a validated CSV and reports invalid rows', function () {
    makeDestination('Dubai');
    makeDestination('Thailand');
    seedPlatform();
    $admin = superAdmin();

    $csv = implode("\n", [
        'name,destinations,theme,email,primary_color,publish',
        'Sunrise Tours,dubai|thailand,nova-travel,hello@sunrise.example,#0a66c2,yes',
        'Desert Rose Travel,Dubai,luxe-voyage,,,no',
        ',dubai,luxe-voyage,,,no',
        'Broken Row,atlantis,unknown-theme,not-an-email,blue,no',
    ]);

    $this->actingAs($admin)->post(adminUrl('agencies/import'), ['file' => UploadedFile::fake()->createWithContent('agencies.csv', $csv)])->assertRedirect();

    $import = AgencyImport::sole();
    expect($import->status)->toBe('pending')->and($import->total_rows)->toBe(4)->and($import->failed_count)->toBe(2)->and(Agency::count())->toBe(0);

    $this->actingAs($admin)->post(adminUrl("agencies/import/{$import->id}/run"))->assertRedirect();

    $import->refresh();
    expect($import->status)->toBe('completed')->and($import->created_count)->toBe(2)->and($import->failed_count)->toBe(2)
        ->and(Agency::orderBy('id')->pluck('name')->all())->toBe(['Sunrise Tours', 'Desert Rose Travel']);

    $sunrise = Agency::where('name', 'Sunrise Tours')->sole();
    expect($sunrise->status)->toBe(AgencyStatus::Published)
        ->and($sunrise->destinations)->toHaveCount(2)
        ->and($sunrise->tokens()->get('primary'))->toBe('#0a66c2')
        ->and(Agency::where('name', 'Desert Rose Travel')->sole()->status)->toBe(AgencyStatus::Draft);

    // Running the same import again cannot create duplicates.
    $this->actingAs($admin)->post(adminUrl("agencies/import/{$import->id}/run"));
    expect(Agency::count())->toBe(2);
});

it('updates generated website copy when the agency name or tagline is edited', function () {
    $agency = makeAgency(['name' => 'Royal Horizon Travels', 'tagline' => 'Dubai, composed for you', 'short_description' => 'Refined Dubai journeys.']);
    $this->get(tenantUrl($agency, '/'))->assertSee('Dubai, composed for you')->assertSee('Welcome to Royal Horizon Travels');

    $this->actingAs(superAdmin())->put(adminUrl("agencies/{$agency->id}"), ['name' => 'Regal Horizon Journeys', 'tagline' => 'Arabia, unhurried', 'short_description' => 'Refined Dubai journeys.'])
        ->assertSessionHasNoErrors()->assertRedirect();

    auth()->logout();
    $this->get(tenantUrl($agency->fresh(), '/'))->assertOk()
        ->assertSee('Arabia, unhurried')->assertSee('Welcome to Regal Horizon Journeys')
        ->assertDontSee('Dubai, composed for you')->assertDontSee('Royal Horizon Travels');
});
