<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Catalog\SaveCountryRequest;
use App\Http\Requests\Admin\Catalog\SaveRegionRequest;
use App\Models\Country;
use App\Models\Destination;
use App\Models\Region;
use App\Services\AuditLogger;
use App\Support\Admin\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Countries and their regions – the geography behind the Destination Manager.
 */
class CountryController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('catalog.view');

        $query = Country::query()
            ->with(['regions' => fn ($q) => $q->withCount('destinations')->orderBy('name')])
            ->withCount(['destinations', 'regions'])
            ->when($request->query('search'), function ($q, $term): void {
                $like = TableQuery::like($term);
                $q->where(fn ($w) => $w->whereRaw('lower(name) like ?', [$like])->orWhereRaw('lower(iso2) like ?', [$like])
                    ->orWhereHas('regions', fn ($r) => $r->whereRaw('lower(regions.name) like ?', [$like])));
            })
            ->when($request->query('continent'), fn ($q, $continent) => $q->where('continent', $continent))
            ->when($request->query('usage') === 'used', fn ($q) => $q->whereHas('destinations'))
            ->when($request->query('usage') === 'unused', fn ($q) => $q->whereDoesntHave('destinations'));

        $countries = TableQuery::for($query, $request)
            ->sortable(['name', 'iso2', 'continent', 'destinations_count', 'regions_count'], default: 'name')
            ->paginate(25)
            ->through(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'iso2' => $country->iso2,
                'continent' => $country->continent,
                'currency_code' => $country->currency_code,
                'latitude' => $country->latitude,
                'longitude' => $country->longitude,
                'is_active' => $country->is_active,
                'destinations_count' => $country->destinations_count,
                'regions_count' => $country->regions_count,
                'regions' => $country->regions->map(fn (Region $region) => [
                    'id' => $region->id, 'name' => $region->name, 'destinations_count' => $region->destinations_count,
                ]),
            ]);

        return Inertia::render('Destinations/Countries', [
            'countries' => $countries,
            'filters' => TableQuery::filters($request, ['search', 'continent', 'usage']),
            'continents' => SaveCountryRequest::CONTINENTS,
            'stats' => [
                'destinations' => Destination::count(),
                'active' => Destination::query()->active()->count(),
                'countries' => Country::count(),
                'regions' => Region::count(),
            ],
        ]);
    }

    public function store(SaveCountryRequest $request, AuditLogger $audit): RedirectResponse
    {
        $country = Country::create($request->payload());
        $audit->record('country.created', "Country \"{$country->name}\" created", $country);

        return back()->with('success', "{$country->name} was added.");
    }

    public function update(SaveCountryRequest $request, Country $country, AuditLogger $audit): RedirectResponse
    {
        $country->update($request->payload());

        if ($country->wasChanged()) {
            $audit->record('country.updated', "Country \"{$country->name}\" updated", $country);
        }

        return back()->with('success', "{$country->name} saved.");
    }

    public function destroy(Country $country, AuditLogger $audit): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $live = $country->destinations()->count();
        // Deleted destinations are only soft-deleted and still reference their country.
        $all = $country->destinations()->withTrashed()->count();

        if ($all > 0) {
            return back()->with('error', $live > 0
                ? "{$country->name} cannot be deleted: {$live} ".Str::plural('destination', $live).' '.($live === 1 ? 'belongs' : 'belong').' to it. Move or delete them first, or mark the country inactive.'
                : "{$country->name} cannot be deleted because previously deleted destinations still reference it. Mark it inactive instead.");
        }

        $name = $country->name;
        $country->delete(); // regions cascade
        $audit->record('country.deleted', "Country \"{$name}\" deleted", $country);

        return back()->with('success', "{$name} was deleted.");
    }

    public function storeRegion(SaveRegionRequest $request, Country $country): RedirectResponse
    {
        $region = $country->regions()->create($request->payload());

        return back()->with('success', "{$region->name} was added to {$country->name}.");
    }

    public function updateRegion(SaveRegionRequest $request, Country $country, Region $region): RedirectResponse
    {
        $region->update($request->payload());

        return back()->with('success', "{$region->name} saved.");
    }

    /** Destinations in the region stay in the country; they simply lose their region. */
    public function destroyRegion(Country $country, Region $region): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $name = $region->name;
        $region->delete();

        return back()->with('success', "{$name} was removed. Its destinations remain under {$country->name}.");
    }
}
