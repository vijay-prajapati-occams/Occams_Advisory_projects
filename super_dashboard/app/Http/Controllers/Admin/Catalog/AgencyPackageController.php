<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Enums\PackageStatus;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Catalog\SaveOverrideRequest;
use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\TravelPackage;
use App\Sections\SectionRegistry;
use App\Services\AuditLogger;
use App\Services\Website\PackageAssigner;
use App\Site\ResolvedPackage;
use App\Support\Admin\AgencyPresenter;
use App\Support\Admin\TableQuery;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Which master packages one agency website sells, in what order, and with which per-agency overrides.
 * Assignments reference the master package – nothing is ever copied – so every field that is not
 * overridden keeps following the master catalogue.
 */
class AgencyPackageController extends AdminController
{
    public function index(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $assignments = AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->id)
            ->whereHas('package')
            ->with(['package.destination:id,name', 'package.category:id,name', 'package.coverMedia', 'override.coverMedia'])
            ->orderBy('sort_order')->orderBy('id')
            ->get();

        return Inertia::render('AgencyPackages/Index', [
            'agency' => AgencyPresenter::summary($agency),
            'assignments' => $assignments->map(fn (AgencyPackage $assignment) => $this->present($assignment))->values(),
            'collections' => collect(SectionRegistry::PACKAGE_COLLECTIONS)->map(fn (string $label, string $key) => ['value' => $key, 'label' => $label])->values(),
            'currencies' => Money::CURRENCIES,
            'overrideFields' => AgencyPackageOverride::FIELDS,
            'destinationNames' => $agency->destinations()->pluck('destinations.name'),
        ]);
    }

    /** JSON for the "Add packages" picker: published master packages not yet assigned, the agency's destinations first. */
    public function available(Request $request, Agency $agency): JsonResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:80'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $destinationIds = $agency->destinations()->pluck('destinations.id')->map(fn ($id) => (int) $id)->all();

        $query = TravelPackage::query()
            ->published()
            ->with(['destination:id,name', 'category:id,name', 'coverMedia'])
            ->whereNotIn('id', AgencyPackage::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->select('travel_package_id'))
            ->search($data['search'] ?? null);

        if ($destinationIds !== []) {
            $query->orderByRaw('case when destination_id in ('.implode(',', $destinationIds).') then 0 else 1 end');
        }

        $packages = $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->paginate(24);

        return response()->json([
            'data' => $packages->getCollection()->map(fn (TravelPackage $package) => [
                'id' => $package->id,
                'title' => $package->title,
                'destination' => $package->destination?->name,
                'category' => $package->category?->name,
                'duration' => $package->durationLabel(),
                'price_formatted' => $package->starting_price === null ? null : Money::format($package->starting_price, $package->currency),
                'cover' => $package->coverMedia?->thumbUrl(),
                'is_featured' => $package->is_featured,
                'suggested' => in_array($package->destination_id, $destinationIds, true),
            ]),
            'next_page' => $packages->hasMorePages() ? $packages->currentPage() + 1 : null,
            'total' => $packages->total(),
        ]);
    }

    public function store(Request $request, Agency $agency, PackageAssigner $assigner, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $data = $request->validate([
            'package_ids' => ['required', 'array', 'min:1', 'max:100'],
            'package_ids.*' => ['integer', 'distinct'],
        ]);

        $added = $assigner->assign($agency, $data['package_ids']);

        if ($added === 0) {
            return back()->with('error', 'No packages were added. Only published master packages that are not already on this website can be assigned.');
        }

        $audit->record('agency_package.assigned', "{$added} ".Str::plural('package', $added)." assigned to \"{$agency->name}\"", $agency, $agency);

        return back()->with('success', "{$added} ".Str::plural('package', $added).' added to '.$agency->name.'.');
    }

    public function reorder(Request $request, Agency $agency, PackageAssigner $assigner): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:1000'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $assigner->reorder($agency, $data['ids']);

        return back()->with('success', 'Package order saved.');
    }

    /** Featured / visibility toggles and homepage collections. */
    public function update(Request $request, Agency $agency, AgencyPackage $agencyPackage, PackageAssigner $assigner): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $data = $request->validate([
            'is_visible' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'collections' => ['sometimes', 'array', 'max:'.count(SectionRegistry::PACKAGE_COLLECTIONS)],
            'collections.*' => ['string', Rule::in(array_keys(SectionRegistry::PACKAGE_COLLECTIONS))],
        ]);

        $assigner->updateAssignment($agencyPackage, $data);

        return back()->with('success', match (true) {
            array_key_exists('is_visible', $data) => $data['is_visible'] ? 'Package is visible on the website.' : 'Package is hidden from the website.',
            array_key_exists('is_featured', $data) => $data['is_featured'] ? 'Package marked as featured.' : 'Package is no longer featured.',
            default => 'Homepage collections updated.',
        });
    }

    public function override(SaveOverrideRequest $request, Agency $agency, AgencyPackage $agencyPackage, PackageAssigner $assigner, AuditLogger $audit): RedirectResponse
    {
        $override = $assigner->saveOverride($agencyPackage, $request->overrides());
        $title = $agencyPackage->package?->title;

        $audit->record(
            'agency_package.override_saved',
            $override === null ? "Overrides cleared for \"{$title}\" on \"{$agency->name}\"" : "Overrides saved for \"{$title}\" on \"{$agency->name}\"",
            $agencyPackage, $agency,
            $override === null ? null : ['overridden' => ['from' => null, 'to' => implode(', ', $override->overriddenFields())]],
        );

        return back()->with('success', $override === null
            ? 'No overrides are set — this package now follows the master catalogue completely.'
            : 'Overrides saved. Every other field keeps following the master package.');
    }

    /** Reset every override, or only the listed fields, back to the master package. */
    public function resetOverride(Request $request, Agency $agency, AgencyPackage $agencyPackage, PackageAssigner $assigner, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $data = $request->validate([
            'fields' => ['nullable', 'array'],
            'fields.*' => ['string', Rule::in(AgencyPackageOverride::FIELDS)],
        ]);

        $fields = $data['fields'] ?? null;
        $assigner->resetOverride($agencyPackage, $fields ?: null);

        $audit->record('agency_package.override_reset', "Overrides reset to master for \"{$agencyPackage->package?->title}\" on \"{$agency->name}\"", $agencyPackage, $agency);

        return back()->with('success', $fields ? 'Field reset to the master value.' : 'All overrides removed. The package follows the master catalogue again.');
    }

    public function destroy(Agency $agency, AgencyPackage $agencyPackage, PackageAssigner $assigner, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.update');

        $title = $agencyPackage->package?->title ?? 'Package';
        $assigner->unassign($agencyPackage);

        $audit->record('agency_package.removed', "\"{$title}\" removed from \"{$agency->name}\"", $agency, $agency);

        return back()->with('success', "\"{$title}\" was removed from this website. The master package is unchanged.");
    }

    /** @return array<string, mixed> */
    private function present(AgencyPackage $assignment): array
    {
        $resolved = new ResolvedPackage($assignment);
        $master = $resolved->master;
        $override = $resolved->override;

        return [
            'id' => $assignment->id,
            'package_id' => $master->id,
            'slug' => $master->slug,
            'title' => $resolved->title(),
            'destination' => $master->destination?->name,
            'category' => $master->category?->name,
            'duration' => $master->durationLabel(),
            'status' => $master->status->value,
            'is_live' => $master->status === PackageStatus::Published && $assignment->is_visible,
            'cover' => $resolved->cover()?->thumbUrl(),
            'price_formatted' => $resolved->priceFormatted(),
            'is_sample_price' => $resolved->isSamplePrice(),
            'promo_label' => $resolved->promoLabel(),
            'is_visible' => $assignment->is_visible,
            'is_featured' => $assignment->is_featured,
            'collections' => $assignment->collections ?? [],
            'overridden' => $override?->overriddenFields() ?? [],
            // What the website shows when a field is NOT overridden.
            'master' => [
                'title' => $master->title,
                'price' => $master->starting_price === null ? null : (float) $master->starting_price,
                'currency' => $master->currency,
                'short_description' => $master->short_description,
                'description' => $master->description,
                'cover' => $master->coverMedia?->toSummary(),
                'promo_label' => null,
                'seo_title' => $master->seo_title ?: $master->title,
                'seo_description' => $master->seo_description ?: $master->short_description,
            ],
            'override' => [
                'title' => $override?->title,
                'price' => $override?->price === null ? null : (float) $override->price,
                'currency' => $override?->currency,
                'short_description' => $override?->short_description,
                'description' => $override?->description,
                'cover_media_id' => $override?->cover_media_id,
                'cover' => $override?->coverMedia?->toSummary(),
                'promo_label' => $override?->promo_label,
                'seo_title' => $override?->seo_title,
                'seo_description' => $override?->seo_description,
            ],
        ];
    }
}
