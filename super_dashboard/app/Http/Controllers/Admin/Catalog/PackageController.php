<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Actions\Catalog\DeletePackage;
use App\Actions\Catalog\DuplicatePackage;
use App\Actions\Catalog\SavePackage;
use App\Actions\Catalog\TouchAgencies;
use App\Enums\PackageStatus;
use App\Enums\PricingType;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Catalog\SavePackageRequest;
use App\Models\Destination;
use App\Models\PackageCategory;
use App\Models\PackageItinerary;
use App\Models\PackageMedia;
use App\Models\TravelPackage;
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
 * Master Travel Packages: the single shared catalogue every agency website sells from.
 * A package is edited here once; agencies reference it (never copy it) and may layer sparse overrides on top.
 */
class PackageController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('catalog.view');

        $status = $request->query('status');

        $query = TravelPackage::query()
            ->with(['destination:id,name', 'category:id,name', 'coverMedia'])
            ->withCount(['agencies as websites_count', 'itineraries'])
            ->search($request->query('search'))
            ->when($request->query('destination'), fn ($q, $id) => $q->where('destination_id', (int) $id))
            ->when($request->query('category'), fn ($q, $id) => $q->where('package_category_id', (int) $id))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when(in_array($request->query('featured'), ['yes', 'no'], true), fn ($q) => $q->where('is_featured', $request->query('featured') === 'yes'))
            // Archived packages stay out of the default list, exactly like archived websites.
            ->when($status !== PackageStatus::Archived->value, fn ($q) => $q->where('status', '!=', PackageStatus::Archived));

        $packages = TableQuery::for($query, $request)
            ->sortable([
                'title', 'status', 'starting_price', 'duration_days', 'sort_order', 'websites_count', 'updated_at', 'created_at',
            ], default: 'sort_order')
            ->paginate()
            ->through(fn (TravelPackage $package) => [
                'id' => $package->id,
                'title' => $package->title,
                'slug' => $package->slug,
                'destination' => $package->destination?->name,
                'category' => $package->category?->name,
                'city' => $package->city,
                'duration' => $package->durationLabel(),
                'duration_days' => $package->duration_days,
                'starting_price' => $package->starting_price === null ? null : (float) $package->starting_price,
                'price_formatted' => $package->starting_price === null ? null : Money::format($package->starting_price, $package->currency),
                'pricing_label' => $package->pricing_type->label(),
                'is_sample_pricing' => $package->is_sample_pricing,
                'is_featured' => $package->is_featured,
                'status' => $package->status->value,
                'sort_order' => $package->sort_order,
                'cover' => $package->coverMedia?->thumbUrl(),
                'websites_count' => $package->websites_count,
                'itineraries_count' => $package->itineraries_count,
                'updated_at' => $package->updated_at?->toIso8601String(),
            ]);

        return Inertia::render('Packages/Index', [
            'packages' => $packages,
            'filters' => TableQuery::filters($request, ['search', 'destination', 'category', 'status', 'featured']),
            'statuses' => PackageStatus::options(),
            'destinations' => $this->destinationOptions(),
            'categories' => $this->categoryOptions(),
            'counts' => TravelPackage::query()->selectRaw('status, count(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status'),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorizePermission('catalog.manage');

        return Inertia::render('Packages/Form', [
            'pkg' => null,
            'defaults' => [
                'destination_id' => Destination::query()->whereKey($request->integer('destination'))->value('id'),
                'sort_order' => ((int) TravelPackage::max('sort_order')) + 1,
            ],
            ...$this->formOptions(),
        ]);
    }

    public function store(SavePackageRequest $request, SavePackage $save): RedirectResponse
    {
        $package = $save->handle(null, $request->payload());

        return redirect()->route('admin.packages.edit', $package)->with('success', "\"{$package->title}\" was created as a {$package->status->label()} package.");
    }

    public function edit(TravelPackage $package): Response
    {
        $this->authorizePermission('catalog.view');

        $package->load([
            'coverMedia', 'bannerMedia', 'gallery.asset', 'itineraries.media.asset', 'inclusions', 'exclusions',
            'related' => fn ($q) => $q->with('destination:id,name'),
        ]);

        $websites = $package->agencies()->orderBy('name')->get(['agencies.id', 'agencies.name']);

        return Inertia::render('Packages/Form', [
            'pkg' => [
                ...$package->only([
                    'id', 'title', 'slug', 'destination_id', 'package_category_id', 'city', 'duration_days', 'duration_nights',
                    'short_description', 'description', 'currency', 'is_sample_pricing', 'is_featured', 'sort_order',
                    'cover_media_id', 'banner_media_id', 'video_url', 'transfers', 'visa_info', 'travel_notes',
                    'cancellation_policy', 'terms', 'seo_title', 'seo_description',
                ]),
                'status' => $package->status->value,
                'pricing_type' => $package->pricing_type->value,
                'starting_price' => $package->starting_price === null ? null : (float) $package->starting_price,
                'highlights' => $package->highlights ?? [],
                'cover' => $package->coverMedia?->toSummary(),
                'banner' => $package->bannerMedia?->toSummary(),
                'gallery' => $package->gallery->filter->asset->map(fn (PackageMedia $image) => $this->image($image))->values(),
                'itinerary' => $package->itineraries->map(fn (PackageItinerary $day) => [
                    'id' => $day->id,
                    'day_number' => $day->day_number,
                    'title' => $day->title,
                    'description' => $day->description,
                    'activities' => $day->activities ?? [],
                    'hotel' => $day->hotel,
                    'transfers' => $day->transfers,
                    'meals' => $day->meals ?? [],
                    'notes' => $day->notes,
                    'media' => $day->media->filter->asset->map(fn (PackageMedia $image) => $this->image($image))->values(),
                ])->values(),
                'inclusions' => $package->inclusions->pluck('text'),
                'exclusions' => $package->exclusions->pluck('text'),
                'accommodation' => collect($package->accommodation ?? [])->map(fn ($stay) => [
                    'name' => $stay['name'] ?? '', 'category' => $stay['category'] ?? null, 'location' => $stay['location'] ?? null,
                    'nights' => $stay['nights'] ?? null, 'room_type' => $stay['room_type'] ?? null,
                ])->values(),
                'faqs' => collect($package->faqs ?? [])->map(fn ($faq) => ['question' => $faq['question'] ?? '', 'answer' => $faq['answer'] ?? ''])->values(),
                'related' => $package->related->map(fn (TravelPackage $related) => $this->option($related))->values(),
                'websites' => $websites->map(fn ($agency) => ['id' => $agency->id, 'name' => $agency->name]),
                'view_count' => $package->view_count,
                'updated_at' => $package->updated_at?->toIso8601String(),
                'content_updated_at' => $package->content_updated_at?->toIso8601String(),
            ],
            'defaults' => null,
            ...$this->formOptions(),
        ]);
    }

    public function update(SavePackageRequest $request, TravelPackage $package, SavePackage $save): RedirectResponse
    {
        $save->handle($package, $request->payload());

        $websites = $package->agencies()->count();

        return back()->with('success', 'Package saved.'.($websites > 0
            ? " The update is live on {$websites} agency ".Str::plural('website', $websites).' (fields an agency has overridden keep its own value).'
            : ''));
    }

    public function status(Request $request, TravelPackage $package, TouchAgencies $touch): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $data = $request->validate(['status' => ['required', Rule::enum(PackageStatus::class)]]);
        $status = PackageStatus::from($data['status']);

        $this->applyStatus($package, $status);
        $touch->forPackage($package);

        return back()->with('success', match ($status) {
            PackageStatus::Published => "\"{$package->title}\" is published and available to agency websites.",
            PackageStatus::Archived => "\"{$package->title}\" was archived. It is hidden on every website but its assignments are kept.",
            PackageStatus::Draft => "\"{$package->title}\" is now a draft and hidden on agency websites.",
        });
    }

    public function bulk(Request $request, TouchAgencies $touch): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $data = $request->validate([
            'action' => ['required', Rule::in(['publish', 'draft', 'archive'])],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        $status = match ($data['action']) {
            'publish' => PackageStatus::Published,
            'draft' => PackageStatus::Draft,
            'archive' => PackageStatus::Archived,
        };

        $packages = TravelPackage::query()->whereIn('id', $data['ids'])->where('status', '!=', $status)->get();
        $packages->each(fn (TravelPackage $package) => $this->applyStatus($package, $status));
        $touch->forPackages($packages->modelKeys());

        $count = $packages->count();

        return back()->with('success', $count === 0
            ? "Nothing to change — the selected packages are already {$status->label()}."
            : $count.' '.Str::plural('package', $count).' set to '.Str::lower($status->label()).'.');
    }

    public function duplicate(TravelPackage $package, DuplicatePackage $duplicate): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $copy = $duplicate->handle($package);

        return redirect()->route('admin.packages.edit', $copy)->with('success', "Duplicated as a draft: \"{$copy->title}\". It is not assigned to any website yet.");
    }

    /**
     * Safe deletion (soft delete). A package that agency websites still sell cannot be deleted –
     * archive it (reversible) or remove it from those websites first.
     */
    public function destroy(TravelPackage $package, DeletePackage $delete): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $websites = $delete->usage($package);

        if ($websites > 0) {
            return back()->with('error', "\"{$package->title}\" is used by {$websites} agency ".Str::plural('website', $websites).' and cannot be deleted. Archive it instead to hide it everywhere, or remove it from those websites first.');
        }

        $delete->handle($package);

        return redirect()->route('admin.packages.index')->with('success', "\"{$package->title}\" was deleted.");
    }

    /** JSON search used by the "related packages" selector. */
    public function search(Request $request): JsonResponse
    {
        $this->authorizePermission('catalog.view');

        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'exclude' => ['nullable', 'array', 'max:60'],
            'exclude.*' => ['integer'],
            'destination' => ['nullable', 'integer'],
        ]);

        $packages = TravelPackage::query()
            ->with('destination:id,name')
            ->search($data['q'] ?? null)
            ->where('status', '!=', PackageStatus::Archived)
            ->when($data['exclude'] ?? [], fn ($q, $ids) => $q->whereNotIn('id', $ids))
            // Packages in the same destination are the most likely "related" picks.
            ->when($data['destination'] ?? null, fn ($q, $id) => $q->orderByRaw('case when destination_id = ? then 0 else 1 end', [(int) $id]))
            ->orderBy('title')
            ->limit(20)
            ->get();

        return response()->json(['data' => $packages->map(fn (TravelPackage $package) => $this->option($package))]);
    }

    private function applyStatus(TravelPackage $package, PackageStatus $status): void
    {
        if ($package->status === $status) {
            return;
        }

        $package->status = $status;
        $package->content_updated_at = now();
        $package->save();
    }

    /** @return array<string, mixed> */
    private function image(PackageMedia $image): array
    {
        return [
            'media_asset_id' => $image->media_asset_id,
            'caption' => $image->caption,
            'alt_text' => $image->alt_text,
            'asset' => $image->asset->toSummary(),
        ];
    }

    /** @return array<string, mixed> */
    private function option(TravelPackage $package): array
    {
        return [
            'id' => $package->id,
            'title' => $package->title,
            'destination' => $package->destination?->name,
            'duration' => $package->durationLabel(),
            'status' => $package->status->value,
        ];
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'destinations' => $this->destinationOptions(),
            'categories' => $this->categoryOptions(),
            'statuses' => PackageStatus::options(),
            'pricingTypes' => PricingType::options(),
            'currencies' => Money::CURRENCIES,
            'videoHosts' => config('media.video_hosts'),
        ];
    }

    private function destinationOptions(): mixed
    {
        return Destination::query()->with('country:id,name')->orderBy('name')->get(['id', 'name', 'country_id', 'is_active'])
            ->map(fn (Destination $d) => ['value' => $d->id, 'label' => $d->displayName().($d->is_active ? '' : ' (inactive)')]);
    }

    private function categoryOptions(): mixed
    {
        return PackageCategory::query()->orderBy('sort_order')->get(['id', 'name', 'is_active'])
            ->map(fn (PackageCategory $c) => ['value' => $c->id, 'label' => $c->name.($c->is_active ? '' : ' (inactive)')]);
    }
}
