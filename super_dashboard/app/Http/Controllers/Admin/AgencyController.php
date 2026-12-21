<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Agency\ChangeAgencyStatus;
use App\Actions\Agency\PublishAgency;
use App\Enums\AgencyStatus;
use App\Enums\LeadStatus;
use App\Exceptions\WebsiteNotReadyException;
use App\Http\Requests\Admin\Agency\UpdateAgencyRequest;
use App\Models\Agency;
use App\Models\Destination;
use App\Models\PageViewStat;
use App\Models\Theme;
use App\Services\AuditLogger;
use App\Services\Website\ProfileTextSync;
use App\Support\Admin\AgencyPresenter;
use App\Support\Admin\TableQuery;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AgencyController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('agencies.view');

        $since = now()->subDays(29)->toDateString();

        $query = Agency::query()->accessibleBy($request->user())
            ->with(['theme:id,key,name', 'primaryDomain', 'branding.logo', 'branding.favicon', 'destinations:id,name'])
            ->withCount(['agencyPackages as packages_count', 'leads'])
            ->addSelect(['views_30d' => PageViewStat::query()->withoutGlobalScopes()
                ->selectRaw('coalesce(sum(views), 0)')->whereColumn('agency_id', 'agencies.id')->where('date', '>=', $since)])
            ->search($request->query('search'))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('theme'), fn ($q, $theme) => $q->where('theme_id', (int) $theme))
            ->when($request->query('destination'), fn ($q, $id) => $q->whereHas('destinations', fn ($d) => $d->where('destinations.id', (int) $id)))
            ->when($request->query('status') !== AgencyStatus::Archived->value && ! $request->boolean('with_archived'),
                fn ($q) => $q->where('status', '!=', AgencyStatus::Archived));

        $agencies = TableQuery::for($query, $request)
            ->sortable(['name', 'status', 'created_at', 'published_at', 'leads_count', 'packages_count', 'views_30d'], default: '-created_at')
            ->paginate()
            ->through(fn (Agency $agency) => [
                'id' => $agency->id,
                'name' => $agency->name,
                'slug' => $agency->slug,
                'status' => $agency->status->value,
                'is_demo' => $agency->is_demo,
                'host' => $agency->primaryDomain?->host,
                'url' => $agency->url('/'),
                'theme' => $agency->theme?->name,
                'logo' => $agency->branding?->favicon?->url() ?? $agency->branding?->logo?->url(),
                'tokens' => $agency->tokens()->toArray(),
                'destinations' => $agency->destinations->pluck('name'),
                'packages_count' => $agency->packages_count,
                'leads_count' => $agency->leads_count,
                'views_30d' => (int) $agency->views_30d,
                'created_at' => $agency->created_at?->toIso8601String(),
                'published_at' => $agency->published_at?->toIso8601String(),
            ]);

        return Inertia::render('Agencies/Index', [
            'agencies' => $agencies,
            'filters' => TableQuery::filters($request, ['search', 'status', 'theme', 'destination']),
            'statuses' => AgencyStatus::options(),
            'themes' => Theme::query()->orderBy('sort_order')->get(['id', 'name'])->map(fn ($t) => ['value' => $t->id, 'label' => $t->name]),
            'destinations' => Destination::query()->orderBy('name')->get(['id', 'name'])->map(fn ($d) => ['value' => $d->id, 'label' => $d->name]),
            'counts' => Agency::query()->accessibleBy($request->user())->selectRaw('status, count(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status'),
        ]);
    }

    public function show(Request $request, Agency $agency, PublishAgency $publish): Response
    {
        $this->authorizeAgency($agency, 'agencies.view');

        $agency->load(['destinations.country', 'domains', 'settings', 'creator:id,name', 'clonedFrom:id,name']);
        $since = CarbonImmutable::now()->subDays(29)->startOfDay();

        $views = PageViewStat::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->where('date', '>=', $since->toDateString())
            ->selectRaw('date, sum(views) as aggregate')->groupBy('date')->pluck('aggregate', 'date')
            ->mapWithKeys(fn ($value, $date) => [substr((string) $date, 0, 10) => (int) $value]);

        $trend = [];
        foreach (CarbonPeriod::create($since, now()) as $day) {
            $trend[] = ['label' => $day->format('j M'), 'value' => $views[$day->toDateString()] ?? 0];
        }

        $pages = $agency->pages()->withoutGlobalScopes()->where('agency_id', $agency->id)->whereNull('deleted_at')
            ->orderBy('sort_order')->get(['id', 'title', 'slug', 'type', 'status', 'requires_review', 'has_unpublished_changes']);

        return Inertia::render('Agencies/Show', [
            'agency' => AgencyPresenter::summary($agency),
            'profile' => [
                'tagline' => $agency->tagline,
                'short_description' => $agency->short_description,
                'email' => $agency->email,
                'phone' => $agency->phone,
                'whatsapp' => $agency->whatsapp,
                'address' => $agency->fullAddress(),
                'created_at' => $agency->created_at?->toIso8601String(),
                'published_at' => $agency->published_at?->toIso8601String(),
                'created_by' => $agency->creator?->name,
                'cloned_from' => $agency->clonedFrom?->name,
                'share_preview_url' => $request->user()->can('agency', [$agency, 'agencies.publish']) ? $agency->previewUrl() : null,
            ],
            'destinations' => $agency->destinations->map(fn (Destination $d) => ['id' => $d->id, 'name' => $d->displayName(), 'is_primary' => (bool) $d->pivot->is_primary]),
            'domains' => $agency->domains->map(fn ($domain) => [
                'id' => $domain->id, 'host' => $domain->host, 'type' => $domain->type->value,
                'status' => $domain->status->value, 'is_primary' => $domain->is_primary,
            ]),
            'stats' => [
                'packages' => $agency->agencyPackages()->count(),
                'pages_published' => $pages->where('status.value', 'published')->count(),
                'pages_total' => $pages->count(),
                'leads_total' => $agency->leads()->count(),
                'leads_open' => $agency->leads()->whereNotIn('status', [LeadStatus::Converted, LeadStatus::Closed])->count(),
                'inquiries_30d' => $agency->inquiries()->where('created_at', '>=', $since)->count(),
                'views_30d' => array_sum(array_column($trend, 'value')),
            ],
            'trend' => $trend,
            'pages' => $pages->map(fn ($page) => [
                'id' => $page->id, 'title' => $page->title, 'path' => $page->path(), 'type' => $page->type->value,
                'status' => $page->status->value, 'requires_review' => $page->requires_review,
                'has_unpublished_changes' => $page->has_unpublished_changes,
            ]),
            'recentLeads' => $agency->leads()->latest()->limit(5)->get(['id', 'name', 'email', 'status', 'created_at'])
                ->map(fn ($lead) => ['id' => $lead->id, 'name' => $lead->name, 'email' => $lead->email, 'status' => $lead->status->value, 'created_at' => $lead->created_at?->toIso8601String()]),
            // Why the website cannot go live yet (empty = ready).
            'publishProblems' => $publish->problems($agency),
            'statuses' => AgencyStatus::options(),
        ]);
    }

    public function edit(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'agencies.update');

        return Inertia::render('Agencies/Edit', [
            'agency' => AgencyPresenter::summary($agency),
            'profile' => $agency->only([
                'name', 'tagline', 'short_description', 'about', 'email', 'phone', 'whatsapp', 'address', 'city', 'state',
                'country', 'is_demo',
            ]) + [
                'social_links' => (object) ($agency->social_links ?? []),
                'business_hours' => $agency->business_hours ?? [],
            ],
        ]);
    }

    public function update(UpdateAgencyRequest $request, Agency $agency, ProfileTextSync $sync): RedirectResponse
    {
        $original = $agency->only(['name', 'tagline', 'short_description']);

        $agency->update($request->profile());

        // Starter copy that quotes the old name / tagline / description follows the change.
        $updated = $sync->apply($agency, $original);
        $agency->touchContent();

        return back()->with('success', 'Agency details saved.'.($updated ? ' Website text that used the previous wording was updated too.' : ''));
    }

    public function status(Request $request, Agency $agency, ChangeAgencyStatus $change): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.publish');

        $data = $request->validate(['status' => ['required', Rule::enum(AgencyStatus::class)]]);
        $status = AgencyStatus::from($data['status']);

        $change->handle($agency, $status); // throws WebsiteNotReadyException → flashed as an error

        return back()->with('success', match ($status) {
            AgencyStatus::Published => "{$agency->name} is live at {$agency->primaryDomain?->host}.",
            AgencyStatus::Suspended => "{$agency->name} has been suspended. Visitors see a temporary-unavailable page.",
            AgencyStatus::Archived => "{$agency->name} has been archived.",
            default => "{$agency->name} is now in {$status->label()} mode and is not publicly visible.",
        });
    }

    /** Revokes every preview link that has been shared so far. */
    public function regeneratePreviewToken(Agency $agency, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.publish');

        $agency->forceFill(['preview_token' => Str::random(48)])->saveQuietly();
        $audit->record('agency.preview_token_regenerated', "Preview links for \"{$agency->name}\" were reset", $agency, $agency);

        return back()->with('success', 'Preview link reset. Previously shared links no longer work.');
    }

    /** Safe deletion: only archived websites can be deleted, and the record is soft-deleted (recoverable). */
    public function destroy(Agency $agency, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.delete');

        if ($agency->status !== AgencyStatus::Archived) {
            return back()->with('error', 'Archive the website first. Only archived websites can be deleted.');
        }

        $this->softDelete($agency, $audit);

        return redirect()->route('admin.agencies.index')->with('success', "{$agency->name} was deleted. Its subdomain has been released.");
    }

    public function bulk(Request $request, ChangeAgencyStatus $change, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['publish', 'draft', 'suspend', 'archive', 'delete'])],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        $this->authorizePermission($data['action'] === 'delete' ? 'agencies.delete' : 'agencies.publish');

        // Only agencies the user may access are ever touched, whatever ids were posted.
        $agencies = Agency::query()->accessibleBy($request->user())->whereIn('id', $data['ids'])->get();
        $done = 0;
        $skipped = [];

        foreach ($agencies as $agency) {
            try {
                match ($data['action']) {
                    'publish' => $change->handle($agency, AgencyStatus::Published),
                    'draft' => $change->handle($agency, AgencyStatus::Draft),
                    'suspend' => $change->handle($agency, AgencyStatus::Suspended),
                    'archive' => $change->handle($agency, AgencyStatus::Archived),
                    'delete' => $agency->status === AgencyStatus::Archived
                        ? $this->softDelete($agency, $audit)
                        : throw new WebsiteNotReadyException(['Only archived websites can be deleted.']),
                };
                $done++;
            } catch (WebsiteNotReadyException $e) {
                $skipped[] = $agency->name;
            }
        }

        $message = "$done ".Str::plural('website', $done).' updated.';

        return $skipped === []
            ? back()->with('success', $message)
            : back()->with('error', $message.' Skipped: '.implode(', ', array_slice($skipped, 0, 5)).(count($skipped) > 5 ? '…' : '').'.');
    }

    private function softDelete(Agency $agency, AuditLogger $audit): void
    {
        $audit->withoutLogging(function () use ($agency): void {
            // Free the hostnames so they can be reused; tenant data stays until the record is purged.
            $agency->domains()->withoutGlobalScopes()->where('agency_id', $agency->id)->get()->each->delete();
            $agency->forceFill(['slug' => Str::limit($agency->slug, 40, '').'-deleted-'.$agency->id])->saveQuietly();
            $agency->delete();
        });

        $audit->record('agency.deleted', "Website \"{$agency->name}\" was deleted", $agency, $agency);
    }
}
