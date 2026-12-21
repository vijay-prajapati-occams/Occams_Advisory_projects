<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Actions\Catalog\TouchAgencies;
use App\Enums\DestinationType;
use App\Enums\PackageStatus;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Catalog\SaveDestinationRequest;
use App\Models\Country;
use App\Models\Destination;
use App\Models\Region;
use App\Services\AuditLogger;
use App\Support\Admin\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Destination Manager: the tourism destinations of the master catalogue (global, shared by every agency website).
 * Countries and regions – the geography they hang off – are managed by CountryController in the same module.
 */
class DestinationController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('catalog.view');

        $query = Destination::query()
            ->with(['country:id,name,iso2', 'region:id,name', 'parent:id,name', 'cardMedia', 'heroMedia'])
            ->withCount([
                'packages',
                'packages as published_packages_count' => fn ($q) => $q->where('status', PackageStatus::Published),
                'agencies as websites_count',
            ])
            ->search($request->query('search'))
            ->when($request->query('country'), fn ($q, $id) => $q->where('country_id', (int) $id))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->when(in_array($request->query('active'), ['yes', 'no'], true), fn ($q) => $q->where('is_active', $request->query('active') === 'yes'));

        $destinations = TableQuery::for($query, $request)
            ->sortable(['name', 'type', 'sort_order', 'is_active', 'packages_count', 'websites_count', 'updated_at'], default: 'sort_order')
            ->paginate()
            ->through(fn (Destination $destination) => [
                'id' => $destination->id,
                'name' => $destination->name,
                'slug' => $destination->slug,
                'type' => $destination->type->value,
                'type_label' => $destination->type->label(),
                'country' => $destination->country?->name,
                'iso2' => $destination->country?->iso2,
                'region' => $destination->region?->name,
                'parent' => $destination->parent?->name,
                'image' => $destination->image()?->thumbUrl(),
                'is_active' => $destination->is_active,
                'is_featured' => $destination->is_featured,
                'sort_order' => $destination->sort_order,
                'packages_count' => $destination->packages_count,
                'published_packages_count' => $destination->published_packages_count,
                'websites_count' => $destination->websites_count,
                'updated_at' => $destination->updated_at?->toIso8601String(),
            ]);

        return Inertia::render('Destinations/Index', [
            'destinations' => $destinations,
            'filters' => TableQuery::filters($request, ['search', 'country', 'type', 'active']),
            'countries' => Country::query()->whereHas('destinations')->orderBy('name')->get(['id', 'name'])
                ->map(fn (Country $c) => ['value' => $c->id, 'label' => $c->name]),
            'types' => DestinationType::options(),
            'stats' => [
                'destinations' => Destination::count(),
                'active' => Destination::query()->active()->count(),
                'countries' => Country::count(),
                'regions' => Region::count(),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorizePermission('catalog.manage');

        return Inertia::render('Destinations/Form', [
            'destination' => null,
            ...$this->formOptions(null),
        ]);
    }

    public function store(SaveDestinationRequest $request): RedirectResponse
    {
        $destination = Destination::create($request->payload());

        return redirect()->route('admin.destinations.edit', $destination)->with('success', "{$destination->name} was added to the destination catalogue.");
    }

    public function edit(Destination $destination): Response
    {
        $this->authorizePermission('catalog.view');

        $destination->load(['heroMedia', 'cardMedia'])->loadCount(['packages', 'children']);

        return Inertia::render('Destinations/Form', [
            'destination' => [
                ...$destination->only([
                    'id', 'name', 'slug', 'country_id', 'region_id', 'parent_id', 'tagline', 'summary', 'description', 'best_time',
                    'latitude', 'longitude', 'hero_media_id', 'card_media_id', 'is_active', 'is_featured', 'sort_order',
                    'seo_title', 'seo_description',
                ]),
                'type' => $destination->type->value,
                'hero' => $destination->heroMedia?->toSummary(),
                'card' => $destination->cardMedia?->toSummary(),
                'packages_count' => $destination->packages_count,
                'children_count' => $destination->children_count,
                'websites' => $destination->agencies()->orderBy('name')->get(['agencies.id', 'agencies.name'])
                    ->map(fn ($agency) => ['id' => $agency->id, 'name' => $agency->name]),
                'updated_at' => $destination->updated_at?->toIso8601String(),
            ],
            ...$this->formOptions($destination),
        ]);
    }

    public function update(SaveDestinationRequest $request, Destination $destination, TouchAgencies $touch): RedirectResponse
    {
        $destination->update($request->payload());
        $touch->forDestination($destination);

        return back()->with('success', 'Destination saved. Websites that feature it now show the update.');
    }

    /** Safe deletion: only a destination nothing depends on can be removed; otherwise it should be deactivated. */
    public function destroy(Destination $destination, AuditLogger $audit): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        if ($reason = $this->deletionBlocker($destination)) {
            return back()->with('error', "{$destination->name} cannot be deleted: {$reason} Deactivate it instead to hide it from new websites.");
        }

        DB::transaction(function () use ($destination, $audit): void {
            $name = $destination->name;

            $audit->withoutLogging(function () use ($destination): void {
                Destination::query()->where('parent_id', $destination->id)->update(['parent_id' => null]);
                // Free the slug for reuse (soft-deleted rows still occupy the unique index).
                $destination->forceFill(['slug' => Str::limit($destination->slug, 80, '').'-deleted-'.$destination->id])->saveQuietly();
                $destination->delete();
            });

            $audit->record('destination.deleted', "Destination \"{$name}\" was deleted", $destination);
        });

        return redirect()->route('admin.destinations.index')->with('success', "{$destination->name} was deleted.");
    }

    public function bulk(Request $request, TouchAgencies $touch): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $data = $request->validate([
            'action' => ['required', Rule::in(['activate', 'deactivate'])],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        $active = $data['action'] === 'activate';
        $destinations = Destination::query()->whereIn('id', $data['ids'])->where('is_active', ! $active)->get();

        // Saved one by one so every change lands in the audit log.
        $destinations->each(fn (Destination $destination) => $destination->update(['is_active' => $active]));
        $touch->forDestinations($destinations->modelKeys());

        $count = $destinations->count();

        return back()->with('success', $count === 0
            ? 'Nothing to change — the selected destinations were already '.($active ? 'active.' : 'inactive.')
            : $count.' '.Str::plural('destination', $count).' '.($active ? 'activated.' : 'deactivated.'));
    }

    /** Why the destination cannot be deleted, or NULL when it is safe. */
    private function deletionBlocker(Destination $destination): ?string
    {
        $packages = $destination->packages()->count();

        if ($packages > 0) {
            return $packages.' master '.Str::plural('package', $packages).' '.($packages === 1 ? 'belongs' : 'belong').' to it.';
        }

        $websites = $destination->agencies()->count();

        if ($websites > 0) {
            return $websites.' agency '.Str::plural('website', $websites).' '.($websites === 1 ? 'features' : 'feature').' it.';
        }

        return null;
    }

    /** @return array<string, mixed> */
    private function formOptions(?Destination $destination): array
    {
        return [
            'types' => DestinationType::options(),
            'countries' => Country::query()->orderBy('name')->get(['id', 'name', 'iso2'])
                ->map(fn (Country $c) => ['value' => $c->id, 'label' => "{$c->name} ({$c->iso2})"]),
            'regions' => Region::query()->orderBy('name')->get(['id', 'name', 'country_id'])
                ->map(fn (Region $r) => ['value' => $r->id, 'label' => $r->name, 'country_id' => $r->country_id]),
            'parents' => Destination::query()->with('country:id,name')->orderBy('name')
                ->when($destination, fn ($q) => $q->whereKeyNot($destination->id))
                ->get(['id', 'name', 'country_id'])
                ->map(fn (Destination $d) => ['value' => $d->id, 'label' => $d->displayName(), 'country_id' => $d->country_id]),
            'deleteBlocker' => $destination ? $this->deletionBlocker($destination) : null,
        ];
    }
}
