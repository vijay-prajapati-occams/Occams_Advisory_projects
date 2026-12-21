<?php

namespace App\Site;

use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Models\WebsitePage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Renders the public pages of the agency in the current SiteContext.
 * Used by the tenant-host controllers and by the dashboard's embedded previews alike,
 * so what an admin previews is byte-for-byte what visitors will get.
 */
final class SiteRenderer
{
    public function __construct(
        private readonly SiteContext $site,
        private readonly PageComposer $composer,
    ) {}

    /** A CMS page: "" is the homepage. */
    public function page(string $slug = ''): Response
    {
        $page = $this->findPage($slug) ?? throw new NotFoundHttpException;

        $sections = $this->composer->compose($this->site->agency, $page, $this->site->catalog, $this->site->isPreview);

        return response()->view($this->site->view('pages.page'), [
            'page' => $page,
            'sections' => $sections,
            'seo' => (new SeoBuilder($this->site))->forPage($page),
        ]);
    }

    public function packages(Request $request): Response
    {
        $filters = $this->filters($request);
        $page = $this->findPage('packages', PageType::Packages);
        $catalog = $this->site->catalog;
        $packages = $catalog->paginate($filters);

        return response()->view($this->site->view('pages.packages'), [
            'page' => $page,
            'sections' => $page ? $this->composer->compose($this->site->agency, $page, $catalog, $this->site->isPreview) : [],
            'packages' => $packages,
            'filters' => $filters,
            'filterOptions' => [
                'destinations' => $catalog->destinations(),
                'categories' => $catalog->categories(),
                'durations' => TenantCatalog::DURATIONS,
                'sorts' => TenantCatalog::SORTS,
                'price' => $catalog->priceRange(),
            ],
            'hasFilters' => collect($filters)->except('sort')->filter(fn ($v) => filled($v))->isNotEmpty(),
            'seo' => (new SeoBuilder($this->site))->forPackageListing($page, $filters, $packages),
        ]);
    }

    public function package(Request $request, string $slug): Response
    {
        $package = $this->site->catalog->find($slug) ?? throw new NotFoundHttpException;

        $request->attributes->set('tracked_package_id', $package->id());

        return response()->view($this->site->view('pages.package'), [
            'package' => $package,
            'related' => $this->site->catalog->related($package),
            'seo' => (new SeoBuilder($this->site))->forPackage($package),
        ]);
    }

    /**
     * Dispatch a site-relative path (used by dashboard previews, which mount the site under a prefix).
     */
    public function dispatch(Request $request, string $path): Response
    {
        $path = trim($path, '/');

        return match (true) {
            $path === 'packages' => $this->packages($request),
            str_starts_with($path, 'packages/') => $this->package($request, substr($path, 9)),
            default => $this->page($path),
        };
    }

    public function findPage(string $slug, ?PageType $type = null): ?WebsitePage
    {
        return WebsitePage::query()->withoutGlobalScopes()
            ->where('agency_id', $this->site->agency->getKey())
            ->whereNull('deleted_at')
            ->when($type, fn ($q) => $q->where('type', $type), fn ($q) => $q->where('slug', $slug))
            ->when(! $this->site->isPreview, fn ($q) => $q->where('status', PageStatus::Published))
            ->with('ogMedia')
            ->first();
    }

    /** @return array<string, mixed> validated listing filters (invalid values are dropped, never errors) */
    private function filters(Request $request): array
    {
        $validator = validator($request->query(), [
            'q' => ['nullable', 'string', 'max:80'],
            'destination' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'category' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'duration' => ['nullable', Rule::in(array_keys(TenantCatalog::DURATIONS))],
            'price_min' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'price_max' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'sort' => ['nullable', Rule::in(array_keys(TenantCatalog::SORTS))],
        ]);

        $clean = collect($validator->valid())->only(['q', 'destination', 'category', 'duration', 'price_min', 'price_max', 'sort']);

        return [
            'q' => $clean->get('q'),
            'destination' => $clean->get('destination'),
            'category' => $clean->get('category'),
            'duration' => $clean->get('duration'),
            'price_min' => $clean->get('price_min'),
            'price_max' => $clean->get('price_max'),
            'sort' => $clean->get('sort') ?: 'recommended',
        ];
    }
}
