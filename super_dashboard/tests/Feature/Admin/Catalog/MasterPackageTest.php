<?php

use App\Actions\Catalog\TouchAgencies;
use App\Enums\PackageStatus;
use App\Models\AgencyPackage;
use App\Models\AuditLog;
use App\Models\PackageCategory;
use App\Models\PackageMedia;
use App\Models\TravelPackage;

require_once __DIR__.'/CatalogTestHelpers.php';

it('lists master packages with filters, sorting and the number of websites using each one', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 2);
    $bali = makeDestination('Bali', 1);
    makeAgency(['destination_ids' => [$dubai->id]]);
    $draft = makePackage($bali, ['title' => 'Bali Draft', 'status' => PackageStatus::Draft, 'is_featured' => true]);
    $archived = makePackage($bali, ['title' => 'Bali Retired', 'status' => PackageStatus::Archived]);

    $this->actingAs($admin)->get(adminUrl('packages?sort=title'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Packages/Index')
            ->has('packages.data', 4) // archived packages stay out of the default list
            ->where('packages.data.0.title', 'Bali Draft')
            ->where('packages.data.0.websites_count', 0)
            ->where('packages.data.2.title', 'Dubai Package 1')
            ->where('packages.data.2.websites_count', 1)
            ->where('counts.published', 3)->where('counts.draft', 1)->where('counts.archived', 1)
            ->has('destinations', 2)->has('statuses', 3));

    $ids = fn ($response) => collect($response->viewData('page')['props']['packages']['data'])->pluck('id')->sort()->values()->all();

    expect($ids($this->actingAs($admin)->get(adminUrl('packages?status=archived'))))->toBe([$archived->id])
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?status=draft'))))->toBe([$draft->id])
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?destination='.$bali->id))))->toHaveCount(2)
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?featured=yes&status=draft'))))->toBe([$draft->id])
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?featured=no&destination='.$dubai->id))))->toHaveCount(1)
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?search=dubai+package+2'))))->toHaveCount(1)
        ->and($ids($this->actingAs($admin)->get(adminUrl('packages?category='.PackageCategory::first()->id))))->toHaveCount(3);

    // Sorting is whitelisted: an unknown column falls back to the default instead of reaching ORDER BY.
    $this->actingAs($admin)->get(adminUrl('packages?sort=password;drop&direction=desc'))->assertOk();
    $this->actingAs($admin)->get(adminUrl('packages?sort=websites_count&direction=desc'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('packages.data.0.websites_count', 1));
});

it('creates a package with every section of the editor', function () {
    $admin = superAdmin();
    $destination = makeDestination('Colombo', 1);
    $related = TravelPackage::first();
    $cover = catalogImage(name: 'cover');
    $first = catalogImage(name: 'first');
    $second = catalogImage(name: 'second');

    $this->actingAs($admin)->get(adminUrl('packages/create'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Packages/Form')->where('pkg', null)->has('destinations', 1)->has('currencies')->has('pricingTypes', 4)->has('statuses', 3));

    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, [
        'cover_media_id' => $cover->id,
        'banner_media_id' => $cover->id,
        'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'gallery' => [
            ['media_asset_id' => $second->id, 'caption' => 'Second first', 'alt_text' => 'Tea fields'],
            ['media_asset_id' => $first->id, 'caption' => null, 'alt_text' => null],
        ],
        'related_ids' => [$related->id],
        'seo_title' => 'Sri Lanka in five days',
        'description' => "Start in <script>alert(1)</script>Colombo.\n\nChildren <12 travel free.",
    ]) + [])->assertRedirect()->assertSessionHas('success');

    $package = TravelPackage::where('title', 'Colombo & Kandy Explorer')->sole();
    $package->load(['itineraries', 'gallery', 'inclusions', 'exclusions', 'related']);

    expect($package->slug)->toBe('colombo-kandy-explorer')
        ->and($package->status)->toBe(PackageStatus::Published)
        ->and((float) $package->starting_price)->toBe(899.5)
        ->and($package->highlights)->toBe(['Temple of the Tooth', 'Scenic train ride'])
        ->and($package->cover_media_id)->toBe($cover->id)
        ->and($package->video_url)->toBe('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
        ->and($package->description)->toBe("Start in alert(1)Colombo.\n\nChildren <12 travel free.") // tags dropped, text kept
        ->and($package->content_updated_at)->not->toBeNull()
        ->and($package->itineraries->pluck('title')->all())->toBe(['Arrive in Colombo', 'Train to Kandy'])
        ->and($package->itineraries[0]->activities)->toBe(['City walk'])
        ->and($package->itineraries[1]->meals)->toBe(['breakfast', 'dinner']) // normalised to serving order
        ->and($package->itineraries[1]->notes)->toBe('Carry a light jacket.')
        ->and($package->gallery->pluck('media_asset_id')->all())->toBe([$second->id, $first->id])
        ->and($package->gallery[0]->caption)->toBe('Second first')
        ->and($package->inclusions->pluck('text')->all())->toBe(['Daily breakfast', 'Private transfers'])
        ->and($package->exclusions->pluck('text')->all())->toBe(['International flights'])
        ->and($package->accommodation)->toEqual([['name' => 'Harbour Hotel', 'category' => '4-star', 'location' => 'Colombo Fort', 'nights' => 2, 'room_type' => 'Deluxe']])
        ->and($package->faqs[0]['question'])->toBe('Is the train ticket included?')
        ->and($package->cancellation_policy)->toBe('Free cancellation up to 30 days before travel.')
        ->and($package->related->pluck('id')->all())->toBe([$related->id])
        ->and($package->seo_title)->toBe('Sri Lanka in five days')
        ->and(AuditLog::where('action', 'travel_package.created')->where('subject_id', $package->id)->exists())->toBeTrue();

    $this->actingAs($admin)->get(adminUrl("packages/{$package->id}/edit"))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Packages/Form')
            ->where('pkg.slug', 'colombo-kandy-explorer')
            ->has('pkg.itinerary', 2)->has('pkg.gallery', 2)->where('pkg.gallery.0.asset.id', $second->id)
            ->where('pkg.related.0.id', $related->id)->where('pkg.cover.id', $cover->id)->has('pkg.websites', 0));
});

it('rejects invalid package data', function () {
    $admin = superAdmin();
    $destination = makeDestination('Colombo', 1);
    $existing = TravelPackage::first();
    $agencyImage = catalogImage(agencyId: makeAgency(['destination_ids' => [$destination->id]])->id);

    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, [
        'title' => '',
        'slug' => $existing->slug,
        'destination_id' => 999999,
        'duration_days' => 0,
        'duration_nights' => 9,
        'currency' => 'XXX',
        'pricing_type' => 'per_planet',
        'status' => 'live',
        'starting_price' => -5,
        'cover_media_id' => $agencyImage->id, // an agency's private upload cannot be used on a shared package
        'video_url' => 'https://evil.example.com/video.mp4',
        'itinerary' => [['day_number' => 0, 'title' => '', 'meals' => ['brunch']]],
        'gallery' => [['media_asset_id' => 999999]],
        'accommodation' => [['name' => '', 'nights' => -1]],
        'faqs' => [['question' => 'Only a question?', 'answer' => '']],
        'related_ids' => [999999],
    ]))->assertSessionHasErrors([
        'title', 'slug', 'destination_id', 'duration_days', 'currency', 'pricing_type', 'status', 'starting_price', 'cover_media_id',
        'video_url', 'itinerary.0.day_number', 'itinerary.0.title', 'itinerary.0.meals.0', 'gallery.0.media_asset_id',
        'accommodation.0.name', 'accommodation.0.nights', 'faqs.0.answer', 'related_ids.0',
    ]);

    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, ['duration_days' => 3, 'duration_nights' => 5]))->assertSessionHasErrors('duration_nights');
    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, ['slug' => 'Has Spaces']))->assertSessionHasErrors('slug');
    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, ['video_url' => 'http://youtube.com/watch?v=abc']))->assertSessionHasErrors('video_url'); // https only
    $this->actingAs($admin)->post(adminUrl('packages'), packagePayload($destination->id, ['video_url' => 'https://vimeo.com/123456']))->assertSessionHasNoErrors();

    // A package cannot be related to itself.
    $this->actingAs($admin)->put(adminUrl("packages/{$existing->id}"), payloadFor($existing, ['related_ids' => [$existing->id]]))->assertSessionHasErrors('related_ids.0');

    expect(TravelPackage::count())->toBe(2); // the seeded one + the Vimeo one
});

it('updates itinerary days in place: reorder, edit, add and delete', function () {
    $admin = superAdmin();
    $package = makePackage(makeDestination('Dubai', 0), ['title' => 'Desert Escape']);
    [$arrival, $tour] = $package->itineraries;
    $image = catalogImage();
    $before = $package->content_updated_at;

    $this->travel(5)->minutes();

    $this->actingAs($admin)->put(adminUrl("packages/{$package->id}"), payloadFor($package, [
        'title' => 'Desert Escape Deluxe',
        'itinerary' => [
            // day 2 moved first and renumbered, with an image
            ['id' => $tour->id, 'day_number' => 1, 'title' => 'Old town walk', 'description' => 'Souks and creek.', 'activities' => ['Abra ride'], 'meals' => ['lunch'], 'media' => [['media_asset_id' => $image->id, 'caption' => 'Creek', 'alt_text' => 'Boats']]],
            // a brand-new day
            ['id' => null, 'day_number' => 2, 'title' => 'Dune dinner', 'description' => 'Sunset safari.', 'activities' => [], 'meals' => [], 'media' => []],
        ],
        'inclusions' => ['Guide', 'Guide', '  ', 'Water'],
    ]))->assertSessionHasNoErrors()->assertSessionHas('success');

    $package->refresh()->load(['itineraries.media', 'inclusions']);

    expect($package->title)->toBe('Desert Escape Deluxe')
        ->and($package->slug)->toBe('desert-escape') // the slug is stable unless edited
        ->and($package->content_updated_at->gt($before ?? now()->subYear()))->toBeTrue()
        ->and($package->itineraries)->toHaveCount(2)
        ->and($package->itineraries[0]->id)->toBe($tour->id) // same row, not re-created
        ->and($package->itineraries[0]->day_number)->toBe(1)
        ->and($package->itineraries[0]->title)->toBe('Old town walk')
        ->and($package->itineraries[0]->media->sole()->media_asset_id)->toBe($image->id)
        ->and($package->itineraries[0]->media->sole()->role)->toBe('day')
        ->and($package->itineraries[1]->title)->toBe('Dune dinner')
        ->and($package->itineraries->pluck('id'))->not->toContain($arrival->id) // removed day is gone
        ->and($package->inclusions->pluck('text')->all())->toBe(['Guide', 'Water']); // blanks and duplicates dropped

    // An itinerary row id from another package is never adopted.
    $other = makePackage($package->destination, ['title' => 'Other Tour']);
    $foreignDay = $other->itineraries->first();

    $this->actingAs($admin)->put(adminUrl("packages/{$package->id}"), payloadFor($package, [
        'itinerary' => [['id' => $foreignDay->id, 'day_number' => 1, 'title' => 'Stolen day', 'media' => []]],
    ]))->assertSessionHasNoErrors();

    expect($foreignDay->fresh()->title)->toBe('Arrival day')
        ->and($foreignDay->fresh()->travel_package_id)->toBe($other->id)
        ->and($package->fresh()->itineraries->sole()->title)->toBe('Stolen day')
        ->and(PackageMedia::where('travel_package_id', $package->id)->where('role', 'day')->count())->toBe(0);
});

it('rolls the whole save back when any part fails', function () {
    $admin = superAdmin();
    $package = makePackage(makeDestination('Dubai', 0), ['title' => 'Atomic Tour']);

    // The last step of the save (refreshing the agency websites) blows up after everything else was written.
    $this->mock(TouchAgencies::class)->shouldReceive('forPackage')->once()->andThrow(new RuntimeException('Simulated failure'));

    $this->withoutExceptionHandling();

    expect(fn () => $this->actingAs($admin)->put(adminUrl("packages/{$package->id}"), payloadFor($package, [
        'title' => 'Should Not Stick', 'itinerary' => [], 'inclusions' => ['Never saved'],
    ])))->toThrow(RuntimeException::class, 'Simulated failure');

    $package->refresh();

    expect($package->title)->toBe('Atomic Tour')
        ->and($package->itineraries)->toHaveCount(2)
        ->and($package->inclusions->pluck('text')->all())->toBe(['Hotel accommodation']);
});

it('propagates a master package update to every agency website that sells it, unless the field is overridden', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 1);
    $package = TravelPackage::sole();
    $royal = makeAgency(['name' => 'Royal Horizon Travels', 'destination_ids' => [$dubai->id], 'theme' => 'luxe-voyage']);
    $blue = makeAgency(['name' => 'Bluewave Holidays', 'destination_ids' => [$dubai->id], 'theme' => 'nova-travel']);

    // Bluewave has written its own title and short description for this package.
    $assignment = AgencyPackage::withoutGlobalScopes()->where('agency_id', $blue->id)->where('travel_package_id', $package->id)->sole();
    $this->actingAs($admin)->put(adminUrl("agencies/{$blue->id}/packages/{$assignment->id}/override"), [
        'title' => 'Bluewave Exclusive Dubai', 'short_description' => 'Bluewave own teaser.',
    ])->assertSessionHasNoErrors();

    $this->get(tenantUrl($royal, "/packages/{$package->slug}"))->assertOk()->assertSee('Dubai Package 1')->assertSee('Arrive and check in.')->assertDontSee('Helicopter over the Palm');
    $this->get(tenantUrl($blue, "/packages/{$package->slug}"))->assertOk()->assertSee('Bluewave Exclusive Dubai')->assertDontSee('Helicopter over the Palm');

    $versions = [$royal->fresh()->content_version, $blue->fresh()->content_version];
    [$arrival, $tour] = $package->itineraries;

    // One edit of the single shared master record …
    $this->actingAs($admin)->put(adminUrl("packages/{$package->id}"), payloadFor($package, [
        'title' => 'Dubai Skyline Signature',
        'short_description' => 'Master teaser, second edition.',
        'itinerary' => [
            ['id' => $arrival->id, 'day_number' => 1, 'title' => 'Arrival and marina cruise', 'description' => 'Helicopter over the Palm, then a dhow dinner.', 'activities' => ['Dhow cruise'], 'meals' => ['dinner'], 'media' => []],
            ['id' => $tour->id, 'day_number' => 2, 'title' => $tour->title, 'description' => $tour->description, 'activities' => [], 'meals' => [], 'media' => []],
        ],
    ]))->assertSessionHasNoErrors()->assertSessionHas('success', fn ($message) => str_contains($message, '2 agency websites'));

    // … reaches both websites: no copies exist, and both were told to drop their cached content.
    expect(TravelPackage::count())->toBe(1)
        ->and($royal->fresh()->content_version)->toBeGreaterThan($versions[0])
        ->and($blue->fresh()->content_version)->toBeGreaterThan($versions[1]);

    $this->get(tenantUrl($royal, "/packages/{$package->slug}"))->assertOk()
        ->assertSee('Dubai Skyline Signature')
        ->assertSee('Master teaser, second edition.')
        ->assertSee('Arrival and marina cruise')
        ->assertSee('Helicopter over the Palm, then a dhow dinner.')
        ->assertDontSee('Arrive and check in.');

    // Bluewave gets the new itinerary too, but its overridden fields win over the master edit.
    $this->get(tenantUrl($blue, "/packages/{$package->slug}"))->assertOk()
        ->assertSee('Helicopter over the Palm, then a dhow dinner.')
        ->assertSee('Bluewave Exclusive Dubai')
        ->assertDontSee('Dubai Skyline Signature');
    $this->get(tenantUrl($blue, '/packages'))->assertOk()->assertSee('Bluewave own teaser.')->assertDontSee('Master teaser, second edition.');
    $this->get(tenantUrl($royal, '/packages'))->assertOk()->assertSee('Master teaser, second edition.');
});

it('changes status individually and in bulk, hiding unpublished packages from websites', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 2);
    [$one, $two] = TravelPackage::orderBy('id')->get();
    $agency = makeAgency(['destination_ids' => [$dubai->id]]);
    $version = $agency->fresh()->content_version;

    $this->get(tenantUrl($agency, "/packages/{$one->slug}"))->assertOk();

    $this->actingAs($admin)->patch(adminUrl("packages/{$one->id}/status"), ['status' => 'archived'])->assertSessionHas('success');

    expect($one->fresh()->status)->toBe(PackageStatus::Archived)
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version)
        ->and(AgencyPackage::withoutGlobalScopes()->where('travel_package_id', $one->id)->count())->toBe(1); // the assignment is kept

    $this->get(tenantUrl($agency, "/packages/{$one->slug}"))->assertNotFound();

    $this->actingAs($admin)->post(adminUrl('packages/bulk'), ['action' => 'publish', 'ids' => [$one->id, $two->id]])
        ->assertSessionHas('success', fn ($message) => str_contains($message, '1 package')); // only one actually changed
    $this->get(tenantUrl($agency, "/packages/{$one->slug}"))->assertOk();

    $this->actingAs($admin)->post(adminUrl('packages/bulk'), ['action' => 'draft', 'ids' => [$one->id, $two->id]])->assertSessionHas('success');
    expect(TravelPackage::where('status', PackageStatus::Draft)->count())->toBe(2);
    $this->get(tenantUrl($agency, '/packages'))->assertOk()->assertDontSee('Dubai Package 1');

    $this->actingAs($admin)->post(adminUrl('packages/bulk'), ['action' => 'archive', 'ids' => [$two->id]])->assertSessionHas('success');
    expect($two->fresh()->status)->toBe(PackageStatus::Archived);

    $this->actingAs($admin)->patch(adminUrl("packages/{$one->id}/status"), ['status' => 'nonsense'])->assertSessionHasErrors('status');
    $this->actingAs($admin)->post(adminUrl('packages/bulk'), ['action' => 'delete', 'ids' => [$one->id]])->assertSessionHasErrors('action');
});

it('duplicates a package as an unassigned draft with its own copies of the child rows', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 2);
    [$source, $sibling] = TravelPackage::orderBy('id')->get();
    $image = catalogImage();
    $source->media()->create(['media_asset_id' => $image->id, 'role' => 'gallery', 'caption' => 'Skyline', 'sort_order' => 0]);
    $source->media()->create(['media_asset_id' => $image->id, 'role' => 'day', 'package_itinerary_id' => $source->itineraries->first()->id, 'sort_order' => 0]);
    $source->related()->sync([$sibling->id => ['sort_order' => 0]]);
    makeAgency(['destination_ids' => [$dubai->id]]);

    $response = $this->actingAs($admin)->post(adminUrl("packages/{$source->id}/duplicate"));

    $copy = TravelPackage::orderByDesc('id')->first();
    $response->assertRedirect(adminUrl("packages/{$copy->id}/edit"))->assertSessionHas('success');
    $copy->load(['itineraries.media', 'gallery', 'inclusions', 'exclusions', 'related']);

    expect($copy->id)->not->toBe($source->id)
        ->and($copy->title)->toBe('Dubai Package 1 (Copy)')
        ->and($copy->slug)->toBe('dubai-package-1-copy')
        ->and($copy->status)->toBe(PackageStatus::Draft)
        ->and($copy->is_featured)->toBeFalse()
        ->and($copy->agencyPackages()->withoutGlobalScopes()->count())->toBe(0) // never assigned automatically
        ->and($copy->itineraries)->toHaveCount(2)
        ->and($copy->itineraries->pluck('id')->intersect($source->itineraries->pluck('id')))->toBeEmpty()
        ->and($copy->itineraries->first()->media->sole()->media_asset_id)->toBe($image->id)
        ->and($copy->gallery->sole()->caption)->toBe('Skyline')
        ->and($copy->inclusions->pluck('text')->all())->toBe(['Hotel accommodation'])
        ->and($copy->related->pluck('id')->all())->toBe([$sibling->id])
        ->and($source->fresh()->itineraries)->toHaveCount(2);

    // Duplicating again still yields a free slug.
    $this->actingAs($admin)->post(adminUrl("packages/{$source->id}/duplicate"))->assertRedirect();
    expect(TravelPackage::where('slug', 'dubai-package-1-copy-2')->exists())->toBeTrue();
});

it('only deletes packages that no agency website uses', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 1);
    $used = TravelPackage::sole();
    $agency = makeAgency(['destination_ids' => [$dubai->id]]);
    $unused = makePackage($dubai, ['title' => 'Unused Tour']);
    $unused->related()->sync([$used->id => ['sort_order' => 0]]);
    $used->related()->sync([$unused->id => ['sort_order' => 0]]);

    $this->actingAs($admin)->from(adminUrl('packages'))->delete(adminUrl("packages/{$used->id}"))
        ->assertRedirect(adminUrl('packages'))
        ->assertSessionHas('error', fn ($message) => str_contains($message, 'used by 1 agency website') && str_contains($message, 'Archive'));

    expect(TravelPackage::find($used->id))->not->toBeNull();
    $this->get(tenantUrl($agency, "/packages/{$used->slug}"))->assertOk();

    $this->actingAs($admin)->delete(adminUrl("packages/{$unused->id}"))->assertRedirect(adminUrl('packages'))->assertSessionHas('success');

    expect(TravelPackage::find($unused->id))->toBeNull()
        ->and(TravelPackage::withTrashed()->find($unused->id)->slug)->toBe('unused-tour-deleted-'.$unused->id)
        ->and($used->related()->count())->toBe(0)
        ->and(AuditLog::where('action', 'travel_package.deleted')->where('subject_id', $unused->id)->exists())->toBeTrue();

    $this->actingAs($admin)->get(adminUrl("packages/{$unused->id}/edit"))->assertNotFound();
});

it('searches packages for the related-packages picker', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 2);
    $bali = makeDestination('Bali', 1);
    [$one, $two] = TravelPackage::where('destination_id', $dubai->id)->orderBy('id')->get();

    $this->actingAs($admin)->getJson(adminUrl('packages/search?q=package&destination='.$bali->id.'&exclude[]='.$one->id))->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.title', 'Bali Package 1') // same destination first
        ->assertJsonPath('data.1.id', $two->id);

    $this->actingAs(restrictedAdmin([], ['agencies.view']))->getJson(adminUrl('packages/search'))->assertForbidden();
});

it('gives catalogue viewers read-only access to master packages', function () {
    $dubai = makeDestination('Dubai', 1);
    $package = TravelPackage::sole();
    $viewer = restrictedAdmin(); // catalog.view only

    $this->actingAs($viewer)->get(adminUrl('packages'))->assertOk();
    $this->actingAs($viewer)->get(adminUrl("packages/{$package->id}/edit"))->assertOk();
    $this->actingAs($viewer)->get(adminUrl('packages/create'))->assertForbidden();

    $this->actingAs($viewer)->post(adminUrl('packages'), packagePayload($dubai->id))->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl("packages/{$package->id}"), payloadFor($package, ['title' => 'Hacked']))->assertForbidden();
    $this->actingAs($viewer)->patch(adminUrl("packages/{$package->id}/status"), ['status' => 'archived'])->assertForbidden();
    $this->actingAs($viewer)->post(adminUrl('packages/bulk'), ['action' => 'archive', 'ids' => [$package->id]])->assertForbidden();
    $this->actingAs($viewer)->post(adminUrl("packages/{$package->id}/duplicate"))->assertForbidden();
    $this->actingAs($viewer)->delete(adminUrl("packages/{$package->id}"))->assertForbidden();

    $this->actingAs(restrictedAdmin([], ['agencies.view']))->get(adminUrl('packages'))->assertForbidden();
    $this->actingAs(restrictedAdmin([], ['agencies.view']))->get(adminUrl("packages/{$package->id}/edit"))->assertForbidden();

    // An explicit catalog.manage grant is enough – no Super Admin role needed.
    $manager = restrictedAdmin([], ['catalog.view', 'catalog.manage']);
    $this->actingAs($manager)->put(adminUrl("packages/{$package->id}"), payloadFor($package, ['title' => 'Managed Title']))->assertSessionHasNoErrors()->assertRedirect();

    expect($package->fresh()->title)->toBe('Managed Title')
        ->and($package->fresh()->status)->toBe(PackageStatus::Published)
        ->and(TravelPackage::count())->toBe(1);
});
