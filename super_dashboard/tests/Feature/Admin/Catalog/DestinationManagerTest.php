<?php

use App\Models\AuditLog;
use App\Models\Country;
use App\Models\Destination;
use App\Models\Region;

require_once __DIR__.'/CatalogTestHelpers.php';

function destinationPayload(int $countryId, array $overrides = []): array
{
    return [
        'name' => 'Galle', 'slug' => '', 'type' => 'city', 'country_id' => $countryId, 'region_id' => null, 'parent_id' => null,
        'tagline' => 'Fort city on the south coast', 'summary' => 'A walled Dutch fort by the sea.', 'description' => 'Long description.',
        'best_time' => 'December to April', 'latitude' => 6.0535, 'longitude' => 80.221, 'hero_media_id' => null, 'card_media_id' => null,
        'is_active' => true, 'is_featured' => false, 'sort_order' => 4, 'seo_title' => null, 'seo_description' => null,
        ...$overrides,
    ];
}

it('lists destinations with package and website counts, search, filters and sorting', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 2);
    $bali = makeDestination('Bali', 1, ['is_active' => false, 'type' => 'area']);
    makeAgency(['destination_ids' => [$dubai->id]]);

    $this->actingAs($admin)->get(adminUrl('destinations?sort=name'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Destinations/Index')
            ->has('destinations.data', 2)
            ->where('destinations.data.0.name', 'Bali')
            ->where('destinations.data.1.name', 'Dubai')
            ->where('destinations.data.1.packages_count', 2)
            ->where('destinations.data.1.websites_count', 1)
            ->where('destinations.data.0.websites_count', 0)
            ->where('stats.destinations', 2)->where('stats.active', 1));

    $this->actingAs($admin)->get(adminUrl('destinations?search=dub'))
        ->assertInertia(fn ($page) => $page->has('destinations.data', 1)->where('destinations.data.0.id', $dubai->id));
    $this->actingAs($admin)->get(adminUrl('destinations?active=no'))
        ->assertInertia(fn ($page) => $page->has('destinations.data', 1)->where('destinations.data.0.id', $bali->id));
    $this->actingAs($admin)->get(adminUrl('destinations?type=area&country='.$bali->country_id))
        ->assertInertia(fn ($page) => $page->has('destinations.data', 1)->where('destinations.data.0.id', $bali->id));
    $this->actingAs($admin)->get(adminUrl('destinations?country='.$dubai->country_id.'&type=area'))
        ->assertInertia(fn ($page) => $page->has('destinations.data', 0));
});

it('creates a destination with an auto-generated unique slug and edits it', function () {
    $admin = superAdmin();
    $country = catalogCountry();
    $region = Region::create(['country_id' => $country->id, 'name' => 'Southern Province', 'slug' => 'southern-province']);
    $hero = catalogImage();
    Destination::create(['country_id' => $country->id, 'name' => 'Old Galle', 'slug' => 'galle', 'type' => 'city']);

    $this->actingAs($admin)->get(adminUrl('destinations/create'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Destinations/Form')->where('destination', null)->has('countries', 1)->has('regions', 1)->has('types', 4));

    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload($country->id, ['region_id' => $region->id, 'hero_media_id' => $hero->id]))
        ->assertRedirect()->assertSessionHas('success');

    $galle = Destination::where('name', 'Galle')->sole();

    expect($galle->slug)->toBe('galle-2') // "galle" is taken
        ->and($galle->region_id)->toBe($region->id)
        ->and($galle->hero_media_id)->toBe($hero->id)
        ->and($galle->latitude)->toBe(6.0535)
        ->and($galle->best_time)->toBe('December to April')
        ->and(AuditLog::where('action', 'destination.created')->where('subject_id', $galle->id)->exists())->toBeTrue();

    $this->actingAs($admin)->get(adminUrl("destinations/{$galle->id}/edit"))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Destinations/Form')->where('destination.slug', 'galle-2')->where('destination.hero.id', $hero->id)->where('deleteBlocker', null));

    $this->actingAs($admin)->put(adminUrl("destinations/{$galle->id}"), destinationPayload($country->id, [
        'name' => 'Galle Fort', 'slug' => 'galle-fort', 'tagline' => '<b>Bold</b> tagline', 'is_featured' => true,
    ]))->assertRedirect()->assertSessionHas('success');

    $galle->refresh();

    expect($galle->name)->toBe('Galle Fort')
        ->and($galle->slug)->toBe('galle-fort')
        ->and($galle->tagline)->toBe('Bold tagline') // markup is stripped
        ->and($galle->region_id)->toBeNull()
        ->and($galle->is_featured)->toBeTrue();
});

it('validates slug uniqueness, coordinates, type, region ownership and parent cycles', function () {
    $admin = superAdmin();
    $country = catalogCountry();
    $other = catalogCountry('India', 'IN');
    $foreignRegion = Region::create(['country_id' => $other->id, 'name' => 'Kerala', 'slug' => 'kerala']);
    $agencyImage = catalogImage(agencyId: makeAgency()->id);
    $parent = Destination::create(['country_id' => $country->id, 'name' => 'Parent', 'slug' => 'parent', 'type' => 'region']);
    $child = Destination::create(['country_id' => $country->id, 'name' => 'Child', 'slug' => 'child', 'type' => 'city', 'parent_id' => $parent->id]);

    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload($country->id, [
        'name' => '', 'slug' => 'parent', 'type' => 'planet', 'latitude' => 91, 'longitude' => -181, 'region_id' => $foreignRegion->id,
        'card_media_id' => $agencyImage->id,
    ]))->assertSessionHasErrors(['name', 'slug', 'type', 'latitude', 'longitude', 'region_id', 'card_media_id']);

    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload($country->id, ['slug' => 'Not A Slug!']))->assertSessionHasErrors('slug');
    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload($country->id, ['longitude' => null]))->assertSessionHasErrors('longitude');
    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload(999999))->assertSessionHasErrors('country_id');

    // A destination cannot become a child of its own descendant.
    $this->actingAs($admin)->put(adminUrl("destinations/{$parent->id}"), destinationPayload($country->id, ['name' => 'Parent', 'slug' => 'parent', 'parent_id' => $child->id]))
        ->assertSessionHasErrors('parent_id');

    expect(Destination::count())->toBe(3); // makeAgency() created one, plus parent + child
});

it('only deletes destinations that no package or website depends on', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 1);
    $empty = Destination::create(['country_id' => $dubai->country_id, 'name' => 'Empty Quarter', 'slug' => 'empty-quarter', 'type' => 'area']);
    $child = Destination::create(['country_id' => $dubai->country_id, 'name' => 'Liwa', 'slug' => 'liwa', 'type' => 'area', 'parent_id' => $empty->id]);

    $this->actingAs($admin)->from(adminUrl('destinations'))->delete(adminUrl("destinations/{$dubai->id}"))
        ->assertRedirect(adminUrl('destinations'))->assertSessionHas('error', fn ($message) => str_contains($message, '1 master package') && str_contains($message, 'Deactivate'));
    expect(Destination::find($dubai->id))->not->toBeNull();

    $this->actingAs($admin)->get(adminUrl("destinations/{$dubai->id}/edit"))
        ->assertInertia(fn ($page) => $page->where('deleteBlocker', fn ($reason) => str_contains((string) $reason, '1 master package')));

    $this->actingAs($admin)->delete(adminUrl("destinations/{$empty->id}"))->assertRedirect(adminUrl('destinations'))->assertSessionHas('success');

    expect(Destination::find($empty->id))->toBeNull()
        ->and(Destination::withTrashed()->find($empty->id)->slug)->toBe('empty-quarter-deleted-'.$empty->id) // slug released
        ->and($child->fresh()->parent_id)->toBeNull()
        ->and(AuditLog::where('action', 'destination.deleted')->where('subject_id', $empty->id)->exists())->toBeTrue();

    // The freed slug can be used again.
    $this->actingAs($admin)->post(adminUrl('destinations'), destinationPayload($dubai->country_id, ['name' => 'Empty Quarter', 'slug' => 'empty-quarter']))
        ->assertSessionHasNoErrors();
});

it('blocks deleting a destination that an agency website features and bulk (de)activates', function () {
    $admin = superAdmin();
    $dubai = makeDestination('Dubai', 0);
    $bali = makeDestination('Bali', 0);
    $agency = makeAgency(['destination_ids' => [$dubai->id]]);
    $version = $agency->fresh()->content_version;

    $this->actingAs($admin)->from(adminUrl('destinations'))->delete(adminUrl("destinations/{$dubai->id}"))
        ->assertSessionHas('error', fn ($message) => str_contains($message, '1 agency website'));

    $this->actingAs($admin)->post(adminUrl('destinations/bulk'), ['action' => 'deactivate', 'ids' => [$dubai->id, $bali->id]])->assertSessionHas('success');

    expect($dubai->fresh()->is_active)->toBeFalse()
        ->and($bali->fresh()->is_active)->toBeFalse()
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version); // the website drops its cached destinations

    $this->actingAs($admin)->post(adminUrl('destinations/bulk'), ['action' => 'activate', 'ids' => [$bali->id]])->assertSessionHas('success');
    expect($bali->fresh()->is_active)->toBeTrue()->and($dubai->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)->post(adminUrl('destinations/bulk'), ['action' => 'explode', 'ids' => []])->assertSessionHasErrors(['action', 'ids']);
});

it('manages countries and regions with unique ISO codes', function () {
    $admin = superAdmin();

    $this->actingAs($admin)->post(adminUrl('countries'), ['name' => 'Sri Lanka', 'iso2' => 'lk', 'continent' => 'Asia', 'currency_code' => 'lkr', 'latitude' => 7.87, 'longitude' => 80.77, 'is_active' => true])
        ->assertSessionHasNoErrors()->assertSessionHas('success');

    $country = Country::where('iso2', 'LK')->sole();
    expect($country->slug)->toBe('sri-lanka')->and($country->currency_code)->toBe('LKR');

    // ISO2 must be unique and well-formed; coordinates are range-checked.
    $this->actingAs($admin)->post(adminUrl('countries'), ['name' => 'Lanka', 'iso2' => 'LK'])->assertSessionHasErrors('iso2');
    $this->actingAs($admin)->post(adminUrl('countries'), ['name' => 'Nowhere', 'iso2' => 'N1', 'currency_code' => 'EURO', 'continent' => 'Atlantis', 'latitude' => 120, 'longitude' => 10])
        ->assertSessionHasErrors(['iso2', 'currency_code', 'continent', 'latitude']);

    $this->actingAs($admin)->put(adminUrl("countries/{$country->id}"), ['name' => 'Sri Lanka', 'iso2' => 'LK', 'continent' => 'Asia', 'currency_code' => 'LKR', 'is_active' => false])
        ->assertSessionHasNoErrors();
    expect($country->fresh()->is_active)->toBeFalse()->and($country->fresh()->slug)->toBe('sri-lanka');

    // Regions belong to a country and are unique within it.
    $this->actingAs($admin)->post(adminUrl("countries/{$country->id}/regions"), ['name' => 'Southern Province'])->assertSessionHas('success');
    $this->actingAs($admin)->post(adminUrl("countries/{$country->id}/regions"), ['name' => 'Southern Province'])->assertSessionHasErrors('name');
    $region = Region::where('country_id', $country->id)->sole();
    expect($region->slug)->toBe('southern-province');

    $this->actingAs($admin)->put(adminUrl("countries/{$country->id}/regions/{$region->id}"), ['name' => 'Southern'])->assertSessionHasNoErrors();
    expect($region->fresh()->name)->toBe('Southern')->and($region->fresh()->slug)->toBe('southern');

    // A region of another country is a 404 under this country's URL (scoped binding).
    $other = catalogCountry('India', 'IN');
    $this->actingAs($admin)->put(adminUrl("countries/{$other->id}/regions/{$region->id}"), ['name' => 'Hijack'])->assertNotFound();

    $this->actingAs($admin)->get(adminUrl('countries?search=south'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Destinations/Countries')->has('countries.data', 1)->where('countries.data.0.iso2', 'LK')->where('countries.data.0.regions.0.name', 'Southern'));

    // Countries with destinations cannot be deleted; removing a region keeps its destinations.
    $destination = Destination::create(['country_id' => $country->id, 'region_id' => $region->id, 'name' => 'Galle', 'slug' => 'galle', 'type' => 'city']);
    $this->actingAs($admin)->from(adminUrl('countries'))->delete(adminUrl("countries/{$country->id}"))->assertSessionHas('error');
    expect(Country::find($country->id))->not->toBeNull();

    $this->actingAs($admin)->delete(adminUrl("countries/{$country->id}/regions/{$region->id}"))->assertSessionHas('success');
    expect(Region::find($region->id))->toBeNull()->and($destination->fresh()->region_id)->toBeNull();

    $this->actingAs($admin)->delete(adminUrl("countries/{$other->id}"))->assertSessionHas('success');
    expect(Country::find($other->id))->toBeNull();
});

it('lets catalogue viewers read but never write the destination catalogue', function () {
    $dubai = makeDestination('Dubai', 0);
    $country = Country::first();
    $region = Region::create(['country_id' => $country->id, 'name' => 'Emirate', 'slug' => 'emirate']);
    $viewer = restrictedAdmin(); // Admin role: catalog.view without catalog.manage
    $nobody = restrictedAdmin([], ['agencies.view']);

    $this->actingAs($viewer)->get(adminUrl('destinations'))->assertOk();
    $this->actingAs($viewer)->get(adminUrl('countries'))->assertOk();
    $this->actingAs($viewer)->get(adminUrl("destinations/{$dubai->id}/edit"))->assertOk();
    $this->actingAs($viewer)->get(adminUrl('destinations/create'))->assertForbidden();

    $this->actingAs($viewer)->post(adminUrl('destinations'), destinationPayload($country->id))->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl("destinations/{$dubai->id}"), destinationPayload($country->id, ['name' => 'Hacked']))->assertForbidden();
    $this->actingAs($viewer)->delete(adminUrl("destinations/{$dubai->id}"))->assertForbidden();
    $this->actingAs($viewer)->post(adminUrl('destinations/bulk'), ['action' => 'deactivate', 'ids' => [$dubai->id]])->assertForbidden();
    $this->actingAs($viewer)->post(adminUrl('countries'), ['name' => 'X', 'iso2' => 'XX'])->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl("countries/{$country->id}"), ['name' => 'X', 'iso2' => 'XX'])->assertForbidden();
    $this->actingAs($viewer)->delete(adminUrl("countries/{$country->id}"))->assertForbidden();
    $this->actingAs($viewer)->post(adminUrl("countries/{$country->id}/regions"), ['name' => 'X'])->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl("countries/{$country->id}/regions/{$region->id}"), ['name' => 'X'])->assertForbidden();
    $this->actingAs($viewer)->delete(adminUrl("countries/{$country->id}/regions/{$region->id}"))->assertForbidden();

    // Without catalog.view even reading is refused.
    $this->actingAs($nobody)->get(adminUrl('destinations'))->assertForbidden();
    $this->actingAs($nobody)->get(adminUrl('countries'))->assertForbidden();

    expect($dubai->fresh()->name)->toBe('Dubai')->and($dubai->fresh()->is_active)->toBeTrue()->and(Region::count())->toBe(1);
});

it('sends guests to the login page', function () {
    makeDestination('Dubai', 0);

    $this->get(adminUrl('destinations'))->assertRedirect();
    $this->get(adminUrl('countries'))->assertRedirect();
    $this->post(adminUrl('destinations/bulk'), ['action' => 'deactivate', 'ids' => [1]])->assertRedirect();

    expect(App\Models\Destination::sole()->is_active)->toBeTrue();
});
