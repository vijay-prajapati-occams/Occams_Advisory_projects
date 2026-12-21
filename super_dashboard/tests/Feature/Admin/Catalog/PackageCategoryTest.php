<?php

use App\Models\PackageCategory;

require_once __DIR__.'/CatalogTestHelpers.php';

function makeCategories(): array
{
    return [
        PackageCategory::create(['name' => 'Honeymoon', 'slug' => 'honeymoon', 'icon' => 'heart', 'is_active' => true, 'sort_order' => 0]),
        PackageCategory::create(['name' => 'Luxury', 'slug' => 'luxury', 'icon' => 'gem', 'is_active' => true, 'sort_order' => 1]),
        PackageCategory::create(['name' => 'Legacy', 'slug' => 'legacy', 'icon' => 'building', 'is_active' => true, 'sort_order' => 2]),
    ];
}

it('lists categories in display order with package counts and the icon set', function () {
    $admin = superAdmin();
    [$honeymoon, $luxury] = makeCategories();
    makePackage(makeDestination('Dubai', 0), ['package_category_id' => $luxury->id]);

    $this->actingAs($admin)->get(adminUrl('categories'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Categories/Index')
            // Ordered by sort_order, then id ("Family" is created by the makeDestination() helper at position 0).
            ->where('categories', fn ($categories) => collect($categories)->pluck('name')->all() === ['Honeymoon', 'Family', 'Luxury', 'Legacy'])
            ->where('categories.0.packages_count', 0)
            ->where('categories.2.packages_count', 1)->where('categories.2.published_packages_count', 1)->where('categories.2.icon', 'gem')
            ->where('icons', fn ($icons) => collect($icons)->contains('heart') && count($icons) > 40));
});

it('creates, updates and validates categories', function () {
    $admin = superAdmin();
    [$honeymoon, , $legacy] = makeCategories();

    $this->actingAs($admin)->post(adminUrl('categories'), ['name' => 'City Break', 'slug' => '', 'description' => 'Short urban trips.', 'icon' => 'landmark', 'is_active' => true])
        ->assertSessionHasNoErrors()->assertSessionHas('success');

    $created = PackageCategory::where('name', 'City Break')->sole();
    expect($created->slug)->toBe('city-break')->and($created->icon)->toBe('landmark')->and($created->sort_order)->toBe(3); // appended last

    $this->actingAs($admin)->post(adminUrl('categories'), ['name' => 'Honeymoon', 'slug' => 'luxury', 'icon' => 'not-an-icon', 'description' => str_repeat('x', 501)])
        ->assertSessionHasErrors(['name', 'slug', 'icon', 'description']);

    $this->actingAs($admin)->put(adminUrl("categories/{$honeymoon->id}"), ['name' => 'Romance', 'slug' => 'romance', 'description' => null, 'icon' => 'sparkles', 'is_active' => false])
        ->assertSessionHasNoErrors();

    expect($honeymoon->fresh()->only(['name', 'slug', 'icon', 'is_active']))->toBe(['name' => 'Romance', 'slug' => 'romance', 'icon' => 'sparkles', 'is_active' => false]);

    // A legacy icon that is no longer offered may be kept on the category that has it – but not chosen elsewhere.
    $this->actingAs($admin)->put(adminUrl("categories/{$legacy->id}"), ['name' => 'Legacy', 'slug' => 'legacy', 'icon' => 'building', 'is_active' => true])->assertSessionHasNoErrors();
    $this->actingAs($admin)->put(adminUrl("categories/{$honeymoon->id}"), ['name' => 'Romance', 'slug' => 'romance', 'icon' => 'building', 'is_active' => true])->assertSessionHasErrors('icon');
});

it('persists drag-and-drop ordering', function () {
    $admin = superAdmin();
    [$honeymoon, $luxury, $legacy] = makeCategories();

    $this->actingAs($admin)->put(adminUrl('categories/reorder'), ['ids' => [$legacy->id, $honeymoon->id, 999999]])->assertSessionHas('success');

    // Listed ids first (unknown ids ignored), the unlisted category keeps its place at the end.
    expect(PackageCategory::orderBy('sort_order')->pluck('id')->all())->toBe([$legacy->id, $honeymoon->id, $luxury->id]);

    $this->actingAs($admin)->put(adminUrl('categories/reorder'), ['ids' => []])->assertSessionHasErrors('ids');
});

it('refuses to delete a category that packages use', function () {
    $admin = superAdmin();
    [$honeymoon, $luxury] = makeCategories();
    $package = makePackage(makeDestination('Dubai', 0), ['package_category_id' => $luxury->id]);

    $this->actingAs($admin)->from(adminUrl('categories'))->delete(adminUrl("categories/{$luxury->id}"))
        ->assertRedirect(adminUrl('categories'))->assertSessionHas('error', fn ($message) => str_contains($message, '1 package uses it'));
    expect(PackageCategory::find($luxury->id))->not->toBeNull()->and($package->fresh()->package_category_id)->toBe($luxury->id);

    $this->actingAs($admin)->delete(adminUrl("categories/{$honeymoon->id}"))->assertSessionHas('success');
    expect(PackageCategory::find($honeymoon->id))->toBeNull();
});

it('requires catalog.manage for every category write', function () {
    [$honeymoon, $luxury] = makeCategories();
    $viewer = restrictedAdmin();

    $this->actingAs($viewer)->get(adminUrl('categories'))->assertOk();
    $this->actingAs($viewer)->post(adminUrl('categories'), ['name' => 'Nope'])->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl("categories/{$honeymoon->id}"), ['name' => 'Nope'])->assertForbidden();
    $this->actingAs($viewer)->put(adminUrl('categories/reorder'), ['ids' => [$luxury->id, $honeymoon->id]])->assertForbidden();
    $this->actingAs($viewer)->delete(adminUrl("categories/{$honeymoon->id}"))->assertForbidden();
    $this->actingAs(restrictedAdmin([], ['agencies.view']))->get(adminUrl('categories'))->assertForbidden();

    expect(PackageCategory::orderBy('sort_order')->pluck('name')->all())->toBe(['Honeymoon', 'Luxury', 'Legacy']);
});
