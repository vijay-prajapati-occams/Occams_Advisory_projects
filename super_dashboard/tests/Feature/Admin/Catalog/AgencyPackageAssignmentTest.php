<?php

use App\Enums\PackageStatus;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\TravelPackage;
use App\Site\TenantCatalog;

require_once __DIR__.'/CatalogTestHelpers.php';

/** @return array{0: \App\Models\Agency, 1: \Illuminate\Support\Collection<int, AgencyPackage>} */
function agencyWithPackages(int $packages = 3, array $overrides = []): array
{
    $destination = makeDestination($overrides['destination'] ?? 'Dubai', $packages);
    unset($overrides['destination']);
    $agency = makeAgency(['destination_ids' => [$destination->id], ...$overrides]);

    $assignments = AgencyPackage::withoutGlobalScopes()->where('agency_id', $agency->id)->orderBy('sort_order')->orderBy('id')->get();

    return [$agency, $assignments];
}

function assignmentUrl(AgencyPackage $assignment, string $suffix = ''): string
{
    return adminUrl("agencies/{$assignment->agency_id}/packages/{$assignment->id}".$suffix);
}

it('shows the assigned packages in display order with inherited master values', function () {
    $admin = superAdmin();
    [$agency, $assignments] = agencyWithPackages(3);

    $this->actingAs($admin)->get(adminUrl("agencies/{$agency->id}/packages"))->assertOk()
        ->assertInertia(fn ($page) => $page->component('AgencyPackages/Index')
            ->where('agency.id', $agency->id)
            ->has('assignments', 3)
            ->where('assignments.0.id', $assignments[0]->id)
            ->where('assignments.0.title', 'Dubai Package 1')
            ->where('assignments.0.master.title', 'Dubai Package 1')
            ->where('assignments.0.master.price', 500)
            ->where('assignments.0.override.title', null)
            ->where('assignments.0.overridden', [])
            ->where('assignments.0.is_live', true)
            ->has('collections', 5)
            ->where('overrideFields', AgencyPackageOverride::FIELDS)
            ->where('destinationNames', ['Dubai']));
});

it('offers unassigned published packages, the agency\'s destinations first', function () {
    $admin = superAdmin();
    [$agency] = agencyWithPackages(1);
    $dubai = $agency->destinations()->first();
    $extra = makePackage($dubai, ['title' => 'Dubai Extra', 'sort_order' => 50]);
    $bali = makeDestination('Bali', 2);
    makePackage($dubai, ['title' => 'Dubai Draft', 'status' => PackageStatus::Draft]);

    $response = $this->actingAs($admin)->getJson(adminUrl("agencies/{$agency->id}/packages/available"))->assertOk();

    expect($response->json('total'))->toBe(3) // already assigned + draft packages are not offered
        ->and($response->json('data.0.id'))->toBe($extra->id)
        ->and($response->json('data.0.suggested'))->toBeTrue()
        ->and($response->json('data.1.suggested'))->toBeFalse()
        ->and(collect($response->json('data'))->pluck('title'))->not->toContain('Dubai Draft', 'Dubai Package 1');

    $this->actingAs($admin)->getJson(adminUrl("agencies/{$agency->id}/packages/available?search=bali+package+2"))
        ->assertJsonCount(1, 'data')->assertJsonPath('data.0.title', 'Bali Package 2');
});

it('assigns, reorders, toggles and removes packages without copying the master', function () {
    $admin = superAdmin();
    [$agency, $assignments] = agencyWithPackages(2);
    $bali = makeDestination('Bali', 2);
    [$baliOne, $baliTwo] = TravelPackage::where('destination_id', $bali->id)->orderBy('id')->get();
    $draft = makePackage($bali, ['title' => 'Bali Draft', 'status' => PackageStatus::Draft]);
    $masters = TravelPackage::count();
    $version = $agency->fresh()->content_version;

    // Assign: published + new only; duplicates and drafts are skipped.
    $this->actingAs($admin)->post(adminUrl("agencies/{$agency->id}/packages"), ['package_ids' => [$baliTwo->id, $assignments[0]->travel_package_id, $draft->id, $baliOne->id]])
        ->assertSessionHas('success', fn ($message) => str_contains($message, '2 packages added'));

    $list = fn () => AgencyPackage::withoutGlobalScopes()->where('agency_id', $agency->id)->orderBy('sort_order')->orderBy('id')->get();

    expect($list()->pluck('travel_package_id')->all())->toBe([$assignments[0]->travel_package_id, $assignments[1]->travel_package_id, $baliTwo->id, $baliOne->id])
        ->and(TravelPackage::count())->toBe($masters) // references, never copies
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version);

    $this->get(tenantUrl($agency, "/packages/{$baliTwo->slug}"))->assertOk()->assertSee('Bali Package 2');

    $this->actingAs($admin)->post(adminUrl("agencies/{$agency->id}/packages"), ['package_ids' => [$draft->id]])->assertSessionHas('error');
    $this->actingAs($admin)->post(adminUrl("agencies/{$agency->id}/packages"), ['package_ids' => []])->assertSessionHasErrors('package_ids');

    // Reorder (drag and drop): unknown ids are ignored, unlisted rows follow.
    $rows = $list();
    $this->actingAs($admin)->put(adminUrl("agencies/{$agency->id}/packages/reorder"), ['ids' => [$rows[3]->id, $rows[0]->id, 424242]])->assertSessionHas('success');
    expect($list()->pluck('id')->all())->toBe([$rows[3]->id, $rows[0]->id, $rows[1]->id, $rows[2]->id])
        ->and((new TenantCatalog($agency->fresh()))->packages()->first()->id())->toBe($baliOne->id);

    // Featured, visibility and homepage collections.
    $target = $rows[3];
    $this->actingAs($admin)->patch(assignmentUrl($target), ['is_featured' => true])->assertSessionHas('success');
    $this->actingAs($admin)->patch(assignmentUrl($target), ['collections' => ['offers', 'popular', 'offers']])->assertSessionHasNoErrors();
    $this->actingAs($admin)->patch(assignmentUrl($target), ['collections' => ['made-up']])->assertSessionHasErrors('collections.0');
    $this->actingAs($admin)->patch(assignmentUrl($target), ['is_visible' => false])->assertSessionHas('success');

    $target->refresh();
    expect($target->is_featured)->toBeTrue()->and($target->is_visible)->toBeFalse()->and($target->collections)->toBe(['offers', 'popular']);
    $this->get(tenantUrl($agency, "/packages/{$baliOne->slug}"))->assertNotFound(); // hidden on the website

    // Remove: the assignment (and its override) goes, the master package stays.
    $this->actingAs($admin)->put(assignmentUrl($target, '/override'), ['price' => 450])->assertSessionHasNoErrors();
    $this->actingAs($admin)->delete(assignmentUrl($target))->assertSessionHas('success');

    expect(AgencyPackage::withoutGlobalScopes()->find($target->id))->toBeNull()
        ->and(AgencyPackageOverride::withoutGlobalScopes()->where('agency_package_id', $target->id)->exists())->toBeFalse()
        ->and(TravelPackage::find($baliOne->id))->not->toBeNull()
        ->and(TravelPackage::count())->toBe($masters);
});

it('layers sparse overrides on the master and inherits everything else', function () {
    $admin = superAdmin();
    [$agency, $assignments] = agencyWithPackages(1);
    $assignment = $assignments->sole();
    $master = $assignment->package;
    $cover = catalogImage(agencyId: $agency->id, name: 'own-cover');

    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), [
        'title' => '  Royal Dubai Signature  ',
        'price' => '749.999',
        'currency' => 'aed',
        'short_description' => '',
        'description' => null,
        'cover_media_id' => $cover->id,
        'promo_label' => 'Early bird <b>-10%</b>',
        'seo_title' => '',
        'seo_description' => 'Our own meta description.',
    ])->assertSessionHasNoErrors()->assertSessionHas('success');

    $override = AgencyPackageOverride::withoutGlobalScopes()->where('agency_package_id', $assignment->id)->sole();

    expect($override->agency_id)->toBe($agency->id)
        ->and($override->title)->toBe('Royal Dubai Signature')
        ->and((float) $override->price)->toBe(750.0)
        ->and($override->currency)->toBe('AED')
        ->and($override->short_description)->toBeNull() // empty string = inherit
        ->and($override->description)->toBeNull()
        ->and($override->promo_label)->toBe('Early bird -10%')
        ->and($override->seo_title)->toBeNull()
        ->and($override->overriddenFields())->toBe(['title', 'price', 'currency', 'cover_media_id', 'promo_label', 'seo_description']);

    $resolved = (new TenantCatalog($agency->fresh()))->find($master->slug);

    expect($resolved->title())->toBe('Royal Dubai Signature')
        ->and($resolved->price())->toBe(750.0)
        ->and($resolved->currency())->toBe('AED')
        ->and($resolved->isSamplePrice())->toBeFalse()
        ->and($resolved->cover()->id)->toBe($cover->id)
        ->and($resolved->shortDescription())->toBe($master->short_description) // inherited
        ->and($resolved->description())->toBe($master->description)            // inherited
        ->and($resolved->master->title)->toBe('Dubai Package 1');              // the master itself is untouched

    $this->get(tenantUrl($agency, "/packages/{$master->slug}"))->assertOk()
        ->assertSee('Royal Dubai Signature')->assertSee('Early bird -10%')->assertSee('Full description of Dubai Package 1.');

    $this->actingAs($admin)->get(adminUrl("agencies/{$agency->id}/packages"))
        ->assertInertia(fn ($page) => $page
            ->where('assignments.0.title', 'Royal Dubai Signature')
            ->where('assignments.0.master.title', 'Dubai Package 1')
            ->where('assignments.0.override.price', 750)
            ->where('assignments.0.override.cover.id', $cover->id)
            ->where('assignments.0.overridden', ['title', 'price', 'currency', 'cover_media_id', 'promo_label', 'seo_description']));
});

it('resets single fields and all fields back to the master', function () {
    $admin = superAdmin();
    [$agency, $assignments] = agencyWithPackages(1);
    $assignment = $assignments->sole();
    $master = $assignment->package;
    $find = fn () => AgencyPackageOverride::withoutGlobalScopes()->where('agency_package_id', $assignment->id)->first();

    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['title' => 'Own Title', 'price' => 640, 'description' => 'Own description.'])->assertSessionHasNoErrors();
    expect($find()->overriddenFields())->toBe(['title', 'price', 'description']);

    // Per-field "Reset to master" from the editor: the field is submitted empty.
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['title' => '', 'price' => 640, 'description' => 'Own description.'])->assertSessionHasNoErrors();
    expect($find()->overriddenFields())->toBe(['price', 'description'])
        ->and((new TenantCatalog($agency->fresh()))->find($master->slug)->title())->toBe('Dubai Package 1');

    // Per-field reset through the dedicated endpoint.
    $this->actingAs($admin)->delete(assignmentUrl($assignment, '/override'), ['fields' => ['description']])->assertSessionHas('success');
    expect($find()->overriddenFields())->toBe(['price']);
    $this->actingAs($admin)->delete(assignmentUrl($assignment, '/override'), ['fields' => ['is_admin']])->assertSessionHasErrors('fields.0');

    // "Reset all to master": the empty row is deleted, and the site shows master values again.
    $this->actingAs($admin)->delete(assignmentUrl($assignment, '/override'))->assertSessionHas('success');

    $resolved = (new TenantCatalog($agency->fresh()))->find($master->slug);

    expect($find())->toBeNull()
        ->and($resolved->price())->toBe((float) $master->starting_price)
        ->and($resolved->isSamplePrice())->toBeTrue()
        ->and($resolved->description())->toBe($master->description);

    // Saving a form where every field is empty also leaves no row behind.
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['title' => 'Temp'])->assertSessionHasNoErrors();
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), array_fill_keys(AgencyPackageOverride::FIELDS, null))
        ->assertSessionHas('success', fn ($message) => str_contains($message, 'No overrides'));
    expect($find())->toBeNull();
});

it('validates overrides, including which media an agency may use', function () {
    $admin = superAdmin();
    [$agency, $assignments] = agencyWithPackages(1);
    $assignment = $assignments->sole();
    $other = makeAgency(['name' => 'Bluewave Holidays', 'destination_ids' => [$agency->destinations()->first()->id]]);
    $foreign = catalogImage(agencyId: $other->id, name: 'foreign');
    $shared = catalogImage(name: 'shared');

    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), [
        'title' => 'x', 'price' => -1, 'short_description' => str_repeat('a', 501), 'promo_label' => str_repeat('b', 61), 'cover_media_id' => $foreign->id,
    ])->assertSessionHasErrors(['title', 'price', 'short_description', 'promo_label', 'cover_media_id']);

    // A currency override without a price override would misprice the package.
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['currency' => 'EUR'])->assertSessionHasErrors('currency');
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['price' => 100, 'currency' => 'ZZZ'])->assertSessionHasErrors('currency');

    expect(AgencyPackageOverride::withoutGlobalScopes()->count())->toBe(0);

    // Shared-library media is fine.
    $this->actingAs($admin)->put(assignmentUrl($assignment, '/override'), ['cover_media_id' => $shared->id])->assertSessionHasNoErrors();
    expect(AgencyPackageOverride::withoutGlobalScopes()->sole()->cover_media_id)->toBe($shared->id);
});

it('keeps package assignments tenant-isolated', function () {
    [$royal, $royalAssignments] = agencyWithPackages(1);
    $blue = makeAgency(['name' => 'Bluewave Holidays', 'destination_ids' => [$royal->destinations()->first()->id]]);
    $blueAssignment = AgencyPackage::withoutGlobalScopes()->where('agency_id', $blue->id)->sole();
    $royalAssignment = $royalAssignments->sole();

    $manager = restrictedAdmin([$royal]); // Admin role assigned to Royal only
    $viewerOnly = restrictedAdmin([$royal], ['agencies.view']); // assigned, but without agencies.update

    // Own agency: allowed.
    $this->actingAs($manager)->get(adminUrl("agencies/{$royal->id}/packages"))->assertOk();
    $this->actingAs($manager)->getJson(adminUrl("agencies/{$royal->id}/packages/available"))->assertOk();
    $this->actingAs($manager)->put(assignmentUrl($royalAssignment, '/override'), ['price' => 555])->assertSessionHasNoErrors();

    // Another agency: every route is refused.
    $this->actingAs($manager)->get(adminUrl("agencies/{$blue->id}/packages"))->assertForbidden();
    $this->actingAs($manager)->getJson(adminUrl("agencies/{$blue->id}/packages/available"))->assertForbidden();
    $this->actingAs($manager)->post(adminUrl("agencies/{$blue->id}/packages"), ['package_ids' => [1]])->assertForbidden();
    $this->actingAs($manager)->put(adminUrl("agencies/{$blue->id}/packages/reorder"), ['ids' => [$blueAssignment->id]])->assertForbidden();
    $this->actingAs($manager)->patch(assignmentUrl($blueAssignment), ['is_visible' => false])->assertForbidden();
    $this->actingAs($manager)->put(assignmentUrl($blueAssignment, '/override'), ['price' => 1])->assertForbidden();
    $this->actingAs($manager)->delete(assignmentUrl($blueAssignment, '/override'))->assertForbidden();
    $this->actingAs($manager)->delete(assignmentUrl($blueAssignment))->assertForbidden();

    // Another agency's assignment under the manager's own agency URL is a 404 (scoped binding), never a cross-tenant write.
    $this->actingAs($manager)->patch(adminUrl("agencies/{$royal->id}/packages/{$blueAssignment->id}"), ['is_visible' => false])->assertNotFound();
    $this->actingAs($manager)->put(adminUrl("agencies/{$royal->id}/packages/{$blueAssignment->id}/override"), ['price' => 1])->assertNotFound();
    $this->actingAs($manager)->delete(adminUrl("agencies/{$royal->id}/packages/{$blueAssignment->id}"))->assertNotFound();

    // Assigned to the agency but lacking agencies.update.
    $this->actingAs($viewerOnly)->get(adminUrl("agencies/{$royal->id}/packages"))->assertForbidden();
    $this->actingAs($viewerOnly)->put(assignmentUrl($royalAssignment, '/override'), ['price' => 1])->assertForbidden();

    expect($blueAssignment->fresh()->is_visible)->toBeTrue()
        ->and(AgencyPackageOverride::withoutGlobalScopes()->where('agency_id', $blue->id)->count())->toBe(0)
        ->and((float) AgencyPackageOverride::withoutGlobalScopes()->where('agency_id', $royal->id)->sole()->price)->toBe(555.0);

    // A price override on Royal never leaks to Bluewave: both reference the same master.
    $slug = $royalAssignment->package->slug;
    expect((new TenantCatalog($royal->fresh()))->find($slug)->price())->toBe(555.0)
        ->and((new TenantCatalog($blue->fresh()))->find($slug)->price())->toBe(500.0);
});
