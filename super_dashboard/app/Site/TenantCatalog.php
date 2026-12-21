<?php

namespace App\Site;

use App\Enums\PackageStatus;
use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\Destination;
use App\Models\PackageCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Read model for the packages and destinations of ONE agency website.
 * Every query starts from the agency's own assignments, so nothing another agency
 * has not been given – and no unpublished master package – can leak into a site.
 */
final class TenantCatalog
{
    public const int PER_PAGE = 9;

    public const array SORTS = [
        'recommended' => 'Recommended',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'duration_asc' => 'Duration: shortest first',
        'duration_desc' => 'Duration: longest first',
    ];

    public const array DURATIONS = [
        '1-4' => 'Up to 4 days',
        '5-7' => '5 – 7 days',
        '8+' => '8 days or more',
    ];

    /** @var Collection<int, ResolvedPackage>|null */
    private ?Collection $packages = null;

    /** @var Collection<int, Destination>|null */
    private ?Collection $destinations = null;

    public function __construct(private readonly Agency $agency) {}

    /**
     * Every package visible on the site, in display order (card-level relations loaded).
     *
     * @return Collection<int, ResolvedPackage>
     */
    public function packages(): Collection
    {
        return $this->packages ??= $this->baseQuery()
            ->with($this->cardRelations())
            ->orderBy('agency_packages.sort_order')
            ->orderBy('agency_packages.id')
            ->get()
            ->map(fn (AgencyPackage $assignment) => new ResolvedPackage($assignment));
    }

    /** @return Collection<int, ResolvedPackage> */
    public function featured(int $limit = 6): Collection
    {
        $featured = $this->packages()->filter->isFeatured();

        return ($featured->isNotEmpty() ? $featured : $this->packages())->take($limit)->values();
    }

    /** @return Collection<int, ResolvedPackage> */
    public function collection(string $key, int $limit = 6): Collection
    {
        return $this->packages()
            ->filter(fn (ResolvedPackage $p) => in_array($key, $p->collections(), true))
            ->take($limit)->values();
    }

    /** Packages with a promotional label or in the "offers" collection. */
    public function offers(int $limit = 3): Collection
    {
        return $this->packages()
            ->filter(fn (ResolvedPackage $p) => $p->promoLabel() !== null || in_array('offers', $p->collections(), true))
            ->take($limit)->values();
    }

    /** @return Collection<int, ResolvedPackage> */
    public function forDestination(int $destinationId, int $limit = 6): Collection
    {
        return $this->packages()
            ->filter(fn (ResolvedPackage $p) => $p->master->destination_id === $destinationId)
            ->take($limit)->values();
    }

    /**
     * @param  list<int>  $packageIds
     * @return Collection<int, ResolvedPackage>
     */
    public function byIds(array $packageIds): Collection
    {
        $byId = $this->packages()->keyBy(fn (ResolvedPackage $p) => $p->id());

        return collect($packageIds)->map(fn (int $id) => $byId->get($id))->filter()->values();
    }

    /** Full detail view of one package (itinerary, gallery, lists) or null if this agency does not sell it. */
    public function find(string $slug): ?ResolvedPackage
    {
        $assignment = $this->baseQuery()
            ->whereHas('package', fn (Builder $q) => $q->where('slug', $slug))
            ->with([
                ...$this->cardRelations(),
                'package.bannerMedia',
                'package.itineraries.media.asset',
                'package.gallery.asset',
                'package.inclusions',
                'package.exclusions',
            ])
            ->first();

        return $assignment ? new ResolvedPackage($assignment) : null;
    }

    /** @return Collection<int, ResolvedPackage> */
    public function related(ResolvedPackage $package, int $limit = 3): Collection
    {
        $relatedIds = $package->master->related()->pluck('travel_packages.id')->all();

        $pool = $this->packages()->reject(fn (ResolvedPackage $p) => $p->id() === $package->id());

        $explicit = $pool->filter(fn (ResolvedPackage $p) => in_array($p->id(), $relatedIds, true));
        $sameDestination = $pool->filter(fn (ResolvedPackage $p) => $p->master->destination_id === $package->master->destination_id);

        return $explicit->concat($sameDestination)->concat($pool)
            ->unique(fn (ResolvedPackage $p) => $p->id())
            ->take($limit)->values();
    }

    /**
     * Destinations assigned to the agency (with the number of visible packages in each).
     *
     * @return Collection<int, Destination>
     */
    public function destinations(): Collection
    {
        if ($this->destinations !== null) {
            return $this->destinations;
        }

        $counts = $this->packages()->countBy(fn (ResolvedPackage $p) => $p->master->destination_id);

        return $this->destinations = $this->agency->destinations()
            ->where('destinations.is_active', true)
            ->with(['country', 'heroMedia', 'cardMedia'])
            ->get()
            ->each(fn (Destination $d) => $d->setAttribute('site_package_count', $counts->get($d->id, 0)));
    }

    /** @return Collection<int, PackageCategory> */
    public function categories(): Collection
    {
        return $this->packages()->map->category()->filter()->unique('id')->sortBy('sort_order')->values();
    }

    /**
     * Filtered, sorted, paginated listing. Price filters and sorting use the agency's
     * effective price (override first, then master).
     *
     * @param  array{q?: ?string, destination?: ?string, category?: ?string, duration?: ?string, price_min?: mixed, price_max?: mixed, sort?: ?string}  $filters
     */
    public function paginate(array $filters, int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        $effectivePrice = 'coalesce(agency_package_overrides.price, travel_packages.starting_price)';

        $query = $this->baseQuery()
            ->select('agency_packages.*')
            ->join('travel_packages', 'travel_packages.id', '=', 'agency_packages.travel_package_id')
            ->leftJoin('agency_package_overrides', 'agency_package_overrides.agency_package_id', '=', 'agency_packages.id')
            ->with($this->cardRelations());

        if (filled($filters['q'] ?? null)) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], mb_strtolower(trim($filters['q']))).'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereRaw('lower(coalesce(agency_package_overrides.title, travel_packages.title)) like ?', [$like])
                    ->orWhereRaw('lower(coalesce(travel_packages.short_description, \'\')) like ?', [$like])
                    ->orWhereRaw('lower(coalesce(travel_packages.city, \'\')) like ?', [$like]);
            });
        }

        if (filled($filters['destination'] ?? null)) {
            $query->whereIn('travel_packages.destination_id', Destination::query()->where('slug', $filters['destination'])->select('id'));
        }

        if (filled($filters['category'] ?? null)) {
            $query->whereIn('travel_packages.package_category_id', PackageCategory::query()->where('slug', $filters['category'])->select('id'));
        }

        match ($filters['duration'] ?? null) {
            '1-4' => $query->where('travel_packages.duration_days', '<=', 4),
            '5-7' => $query->whereBetween('travel_packages.duration_days', [5, 7]),
            '8+' => $query->where('travel_packages.duration_days', '>=', 8),
            default => null,
        };

        if (is_numeric($filters['price_min'] ?? null)) {
            $query->whereRaw("$effectivePrice >= ?", [(float) $filters['price_min']]);
        }

        if (is_numeric($filters['price_max'] ?? null)) {
            $query->whereRaw("$effectivePrice <= ?", [(float) $filters['price_max']]);
        }

        match ($filters['sort'] ?? 'recommended') {
            'price_asc' => $query->orderByRaw("$effectivePrice asc nulls last"),
            'price_desc' => $query->orderByRaw("$effectivePrice desc nulls last"),
            'duration_asc' => $query->orderBy('travel_packages.duration_days'),
            'duration_desc' => $query->orderByDesc('travel_packages.duration_days'),
            default => $query->orderByDesc('agency_packages.is_featured')->orderBy('agency_packages.sort_order'),
        };

        return $query->orderBy('agency_packages.id')
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (AgencyPackage $assignment) => new ResolvedPackage($assignment));
    }

    /** @return array{min: int, max: int} */
    public function priceRange(): array
    {
        $prices = $this->packages()->map->price()->filter();

        return ['min' => (int) floor($prices->min() ?? 0), 'max' => (int) ceil($prices->max() ?? 0)];
    }

    private function baseQuery(): Builder
    {
        return AgencyPackage::query()
            ->withoutGlobalScopes()                       // scoped explicitly: works for the public site AND dashboard previews
            ->where('agency_packages.agency_id', $this->agency->getKey())
            ->where('agency_packages.is_visible', true)
            ->whereHas('package', fn (Builder $q) => $q->where('status', PackageStatus::Published));
    }

    /** @return list<string> */
    private function cardRelations(): array
    {
        return ['package.destination.country', 'package.category', 'package.coverMedia', 'override.coverMedia'];
    }
}
