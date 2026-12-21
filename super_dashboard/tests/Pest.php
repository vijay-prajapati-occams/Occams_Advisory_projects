<?php

use App\Actions\Agency\GenerateWebsite;
use App\Actions\Agency\WebsiteBlueprint;
use App\Enums\DestinationType;
use App\Enums\PackageStatus;
use App\Enums\RoleSlug;
use App\Models\Agency;
use App\Models\Country;
use App\Models\Destination;
use App\Models\PackageCategory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Theme;
use App\Models\TravelPackage;
use App\Models\User;
use Database\Seeders\AccessSeeder;
use Database\Seeders\ThemeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test case
|--------------------------------------------------------------------------
| Feature tests run against PostgreSQL (see phpunit.xml) inside a transaction per test.
| Running suites in parallel? Give each runner its own database:
|   DB_DATABASE=travel_factory_test_a php artisan test --filter=…
*/
pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/*
|--------------------------------------------------------------------------
| Shared helpers
|--------------------------------------------------------------------------
*/

/** Roles, permissions and the four themes. Cheap; call at the start of most tests. */
function seedPlatform(): void
{
    test()->seed([AccessSeeder::class, ThemeSeeder::class]);
}

function superAdmin(): User
{
    if (Role::count() === 0) {
        seedPlatform();
    }

    $user = User::factory()->create(['is_active' => true]);
    $user->roles()->sync([Role::where('slug', RoleSlug::SuperAdmin->value)->value('id')]);

    return $user->fresh();
}

/**
 * A restricted "Admin" limited to the given agencies.
 *
 * @param  list<Agency>  $agencies
 * @param  list<string>|null  $permissions  null = the Admin role's default permissions; a list replaces them
 */
function restrictedAdmin(array $agencies = [], ?array $permissions = null): User
{
    if (Role::count() === 0) {
        seedPlatform();
    }

    $user = User::factory()->create(['is_active' => true]);

    if ($permissions === null) {
        $user->roles()->sync([Role::where('slug', RoleSlug::Admin->value)->value('id')]);
    } else {
        // A role-less user holding exactly the listed permissions.
        $user->permissions()->sync(Permission::whereIn('slug', $permissions)->pluck('id'));
    }

    $user->agencies()->sync(collect($agencies)->map->getKey()->all());

    return $user->fresh();
}

/**
 * A destination with published master packages (each with a short itinerary, inclusions and exclusions).
 */
function makeDestination(string $name = 'Dubai', int $packages = 3, array $attributes = []): Destination
{
    $country = Country::firstOrCreate(['iso2' => strtoupper(substr(md5($name), 0, 2))], [
        'name' => $name.' Country', 'slug' => str($name)->slug().'-country', 'continent' => 'Asia', 'currency_code' => 'USD', 'is_active' => true,
    ]);

    $destination = Destination::create([
        'country_id' => $country->id, 'name' => $name, 'slug' => str($name)->slug()->toString(), 'type' => DestinationType::City,
        'tagline' => "Discover $name", 'summary' => "Summary of $name.", 'latitude' => 25.2, 'longitude' => 55.3,
        'is_active' => true, 'is_featured' => true, ...$attributes,
    ]);

    $category = PackageCategory::firstOrCreate(['slug' => 'family'], ['name' => 'Family', 'is_active' => true]);

    for ($i = 1; $i <= $packages; $i++) {
        makePackage($destination, ['title' => "$name Package $i", 'starting_price' => 500 * $i, 'duration_days' => 2 + $i, 'duration_nights' => 1 + $i, 'is_featured' => $i === 1, 'sort_order' => $i, 'package_category_id' => $category->id]);
    }

    return $destination->fresh();
}

function makePackage(Destination $destination, array $attributes = []): TravelPackage
{
    $title = $attributes['title'] ?? $destination->name.' Package '.fake()->unique()->numberBetween(100, 99999);

    $package = TravelPackage::create([
        'destination_id' => $destination->id,
        'title' => $title,
        'slug' => str($title)->slug()->toString(),
        'duration_days' => 4, 'duration_nights' => 3,
        'short_description' => "Short description of $title.",
        'description' => "Full description of $title.",
        'highlights' => ['Highlight one', 'Highlight two'],
        'starting_price' => 1000, 'currency' => 'USD', 'pricing_type' => 'per_person',
        'is_sample_pricing' => true, 'status' => PackageStatus::Published,
        'faqs' => [['question' => 'Is breakfast included?', 'answer' => 'Yes, daily.']],
        ...$attributes,
    ]);

    $package->itineraries()->createMany([
        ['day_number' => 1, 'title' => 'Arrival day', 'description' => 'Arrive and check in.', 'activities' => ['Airport transfer'], 'meals' => ['dinner'], 'sort_order' => 0],
        ['day_number' => 2, 'title' => 'City tour', 'description' => 'Explore the city.', 'activities' => ['Guided tour'], 'meals' => ['breakfast'], 'sort_order' => 1],
    ]);
    $package->inclusions()->create(['text' => 'Hotel accommodation', 'sort_order' => 0]);
    $package->exclusions()->create(['text' => 'International flights', 'sort_order' => 0]);

    return $package->fresh();
}

/**
 * Generate a complete agency website through the real one-click pipeline.
 *
 * @param  array<string, mixed>  $overrides  WebsiteBlueprint::fromArray keys (name, slug, theme_id, destination_ids, publish, tokens, email, …)
 */
function makeAgency(array $overrides = []): Agency
{
    if (Theme::count() === 0) {
        seedPlatform();
    }

    $destinationIds = $overrides['destination_ids'] ?? [(Destination::first() ?? makeDestination())->id];
    $theme = $overrides['theme'] ?? 'luxe-voyage';
    unset($overrides['theme']);

    return app(GenerateWebsite::class)->handle(WebsiteBlueprint::fromArray([
        'name' => 'Royal Horizon Travels',
        'theme_id' => Theme::where('key', $theme)->value('id'),
        'destination_ids' => $destinationIds,
        'publish' => true,
        'is_demo' => false,
        ...$overrides,
    ]));
}

/** Absolute URL on the agency's own hostname (drives tenant resolution in tests). */
function tenantUrl(Agency $agency, string $path = '/'): string
{
    $agency->loadMissing('primaryDomain');

    return 'http://'.$agency->primaryDomain->host.'/'.ltrim($path, '/');
}

/** Dashboard URL on the central domain. */
function adminUrl(string $path = ''): string
{
    return 'http://localhost/admin/'.ltrim($path, '/');
}
