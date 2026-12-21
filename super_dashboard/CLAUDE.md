# Travel Agency Website Factory — engineering guide

One Laravel 13 app serves a Super Admin dashboard (central domain) and unlimited agency websites
(one per hostname) from a shared PostgreSQL database and a single master package catalogue.

## Run it locally

```sh
php artisan serve --host=127.0.0.1 --port=8000   # dashboard: http://localhost:8000/login
npm run dev                                      # Vite dev server (or `npm run build:fast` for a production build)
php artisan queue:work                           # image variants, notifications (QUEUE_CONNECTION=redis)
```

- Composer is not on PATH: use `php /Applications/MAMP/bin/php/composer <cmd>`.
- PostgreSQL 17 + Redis come from Homebrew (`~/homebrew/opt/postgresql@17/bin`, `~/homebrew/opt/redis/bin`).
- Logins: `admin@example.com` / `password` (Super Admin), `manager@example.com` / `password` (restricted Admin, Royal Horizon only).
- Demo sites: `royal-horizon.localhost:8000` (luxe-voyage), `bluewave.localhost:8000` (nova-travel),
  `paradise.localhost:8000` (explore-wild), `meridian.localhost:8000` (atlas-elite).
- Screenshots: `node scripts/screenshot.mjs <url> <out.png> [--full] [--scroll] [--mobile] [--reduced-motion] [--login=email:password] [--wait=ms]`.
- In zsh never name a loop variable `path` (it is tied to `$PATH`).

## Architecture map

| Area | Where |
| --- | --- |
| Tenancy (host → agency) | `app/Tenancy/*`, `app/Http/Middleware/ResolveTenant.php`, `config/tenancy.php` |
| Tenant-owned models | use `App\Models\Concerns\BelongsToAgency` (global `TenantScope` + `visibleTo($user)` / `forAgency()` scopes) |
| Website generation | `app/Actions/Agency/GenerateWebsite.php` (+ `WebsiteBlueprint`, `PublishAgency`, `ChangeAgencyStatus`), `app/Services/Website/*` |
| Public site engine | `app/Site/*` (`SiteContext`, `SiteRenderer`, `TenantCatalog`, `ResolvedPackage`, `PageComposer`, `SeoBuilder`, `SiteUrl`) |
| Page-builder schema | `app/Sections/*` (`SectionRegistry` declares every section type + fields; drives forms, validation, rendering) |
| Theme colour tokens | `app/Themes/ThemeTokens.php` → CSS custom properties `--c-*` |
| Media | `app/Services/Media/*` (`MediaLibrary`, `MediaUsage`), `App\Models\MediaAsset` |
| Dashboard backend | `app/Http/Controllers/Admin/*`, routes in `routes/admin/<module>.php` (auto-loaded) |
| Dashboard frontend | `resources/js/admin` (Vue 3 + Inertia 3 + TS + Tailwind 4), alias `@/` |
| Public themes | Blade in `resources/views/themes/<key>/` falling back to `themes/_shared/`; CSS `resources/css/themes/<key>.css`; JS `resources/js/site` |

Global data: destinations, master packages (itineraries, media), categories, themes.
Tenant data (has `agency_id`): branding, settings, domains, pages/sections/menus, package assignments + overrides, inquiries, leads, quotations.

## Rules that must hold

- **Tenant isolation.** Every dashboard action on agency data calls `$this->authorizeAgency($agency, 'permission.slug')`
  (`AdminController`). Listings across agencies use `->visibleTo($request->user())`. Nested routes are
  `/admin/agencies/{agency}/…/{child}` — bindings are scoped, so a child of another agency is a 404. Never accept
  `agency_id` from a public request; on the public site the agency always comes from `TenantContext`.
- **Permissions** live in `App\Support\Permissions::MAP`. Global modules call `$this->authorizePermission('slug')`.
  Hiding a button in Vue (`usePermissions().can()`) is cosmetic only — always authorise in the controller.
- **Master packages are never copied.** Agencies reference them via `agency_packages`; per-agency changes go in the sparse
  `agency_package_overrides` (NULL = inherit). Read packages for a site through `TenantCatalog` / `ResolvedPackage`.
- **Never fabricate agency facts** (addresses, phones, testimonials, awards, stats). Empty contact details are hidden.
  Seeded prices are flagged `is_sample_pricing`. Legal pages are review-required draft placeholders.
- **No executable CMS content.** Section data is validated + sanitised by its `SectionDefinition`; rich text goes through
  `App\Support\HtmlSanitizer`. Blade output is escaped (`{{ }}`) except already-sanitised rich text.
- After changing anything an agency site renders, call `$agency->touchContent()`.
- Validation in Form Requests (or `$request->validate`) — business logic in Actions / Services, not controllers.
- Schema changes after the base migrations: add a NEW migration (never edit an existing one) and run `php artisan migrate`.
  Do not run `migrate:fresh` on the dev database.

## Dashboard conventions (resources/js/admin)

- Pages: `Pages/<Module>/<Name>.vue`, rendered with `Inertia::render('<Module>/<Name>', [...])`, wrapped in
  `<AdminLayout title="…" :breadcrumbs="[{ label, href? }]">` and usually starting with `<PageHeader>`.
- Use the UI kit in `Components/ui` — do not restyle from scratch: `Button` (variant primary|accent|secondary|outline|ghost|danger,
  `href` for links), `Field` + `Input`/`Textarea`/`Select`/`Checkbox`/`Switch`, `Card`, `Modal`, `Drawer`, `Dropdown` + `DropdownItem`,
  `Tabs`, `DataTable`, `Pagination`, `SearchInput`, `EmptyState`, `Badge`, `StatusBadge`, `StatCard`, `Avatar`, `CopyButton`,
  `ColorField`, `TagInput`, `RichTextEditor`, `SortableList` (drag & drop + keyboard move). Media: `Components/media/ImageField`
  (bound to a media id) and `MediaPicker`. Charts: `Components/charts/{AreaChart,BarList,Donut}`.
  Agency-scoped pages start with `<AgencyHeader :agency="agency" current="…" />` where `agency` =
  `App\Support\Admin\AgencyPresenter::summary($agency)`.
- Icons: `@lucide/vue`. Design tokens: `resources/css/admin.css` (`text-ink`, `text-muted`, `bg-canvas`, `bg-surface`,
  `border-line`, `brand-*`, `success|warning|danger|info`). Dense 13–14px UI, generous whitespace, no gradients-for-decoration.
- Tables are server-driven: controller uses `App\Support\Admin\TableQuery` (whitelisted sorting, pagination,
  `TableQuery::filters()`); page uses `useTable(url, props.filters, { only: [...] })` + `DataTable` + `Pagination`.
  Management tables support search, filters, sorting, pagination and (where safe) bulk actions.
- Forms: `useForm` from `@inertiajs/vue3`; show `form.errors.x` through `<Field :error>`. Success/error feedback via
  `->with('success'|'error', '…')` flash (auto-toasted). Destructive actions go through `useConfirm()`.
- Routes: `route('admin.x.y', params)` from `@/lib/route` (Ziggy). Guard cross-module links with `hasRoute('…')`.
  JSON endpoints (pickers, autosave): `http` from `@/lib/http`.
- Every interactive element is keyboard reachable with a visible focus state and an accessible name. Pages work at 375px.
- Verify with `npx vue-tsc --noEmit` (must be clean) and a screenshot of the real page.
- vue-tsc gotcha: a STATIC template attribute containing `//` (e.g. `placeholder="https://…"`) breaks its scope analysis for the
  rest of the template ("Cannot find name" for v-for / v-slot variables). Bind it instead: `:placeholder="'https:/' + '/…'"`.
- In feature tests build dashboard URLs with `adminUrl()` or `'http://localhost'.route(name, params, false)` — `route()` reuses
  the host of the previous request, which is a tenant host after any `tenantUrl()` call. In app code use `admin_url()` for
  links placed in e-mails / notifications.

## Public theme conventions

- Templates receive `$site` (`App\Site\SiteContext`), `$seo`, and per page: `$page` + `$sections`
  (`RenderableSection[]`), or `$packages`/`$filters`/`$filterOptions`, or `$package` (`ResolvedPackage`) + `$related`.
- A theme overrides any view by creating the same path under `resources/views/themes/<key>/`
  (`partials/header`, `partials/footer`, `partials/package-card`, `sections/<type>`, `pages/packages`, `pages/package`, …).
  Everything not overridden falls back to `themes/_shared`. Resolve views with `$site->view('partials.x')`.
- Always build links with `site_url('/path')` / `$site->url->…` (previews mount the site under a prefix). Icons: `{{ icon('name') }}`.
  Images: `<x-site.image :media="$asset" sizes="…" />` (responsive `srcset`, lazy by default, `:priority="true"` above the fold).
- CSS: `resources/css/themes/<key>.css` imports `../site/base.css` (shared component classes driven by design variables)
  and sets the variables + bespoke styles inside `@layer components`. Brand colours only through `var(--c-primary|secondary|
  accent|header|footer|button|text|background)` and `--c-on-*` / `--c-*-rgb` — never hard-code a brand colour, the agency can
  change all eight.
- Motion is opt-in via data attributes handled by `resources/js/site/motion.ts` (`data-reveal`, `data-reveal-group` +
  `data-reveal-item`, `data-split`, `data-mask`, `data-parallax`, `data-counter`, `data-hero-*`). Content must be complete and
  visible without JavaScript and with `prefers-reduced-motion`. Theme-specific JS goes in `resources/js/site/themes/<key>.ts`
  (default export function), using `gsap.matchMedia()` and cleaning up after itself. Three.js only via the lazy globe
  (`data-globe`, see `globe-loader.ts`) — never blocking content or forms.

## Tests

`php artisan test` (Pest 4) runs against PostgreSQL database `travel_factory_test` (see `phpunit.xml`).
When several people/agents run tests at once, each must use its own database:
`DB_DATABASE=travel_factory_test_a php artisan test --filter=…` (`_a` … `_e` exist).
