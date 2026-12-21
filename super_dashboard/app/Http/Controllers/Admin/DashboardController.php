<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AgencyStatus;
use App\Enums\InquiryType;
use App\Enums\LeadStatus;
use App\Enums\PackageStatus;
use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\Destination;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\PageViewStat;
use App\Models\TravelPackage;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends AdminController
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $agencyIds = $user->isSuperAdmin() ? null : $user->accessibleAgencyIds();

        $since = CarbonImmutable::now()->subDays(29)->startOfDay();
        $previousSince = $since->subDays(30);

        $statusCounts = Agency::query()->accessibleBy($user)
            ->selectRaw('status, count(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status');

        $inquiries = fn () => Inquiry::query()->visibleTo($user);
        $leads = fn () => Lead::query()->visibleTo($user);

        $inquiriesNow = $inquiries()->where('created_at', '>=', $since)->count();
        $inquiriesBefore = $inquiries()->whereBetween('created_at', [$previousSince, $since])->count();

        return Inertia::render('Dashboard', [
            'stats' => [
                'agencies_total' => (int) $statusCounts->sum(),
                'agencies_published' => (int) ($statusCounts[AgencyStatus::Published->value] ?? 0),
                'agencies_draft' => (int) (($statusCounts[AgencyStatus::Draft->value] ?? 0) + ($statusCounts[AgencyStatus::Preview->value] ?? 0)),
                'destinations_active' => Destination::query()->where('is_active', true)->count(),
                'packages_total' => TravelPackage::query()->where('status', '!=', PackageStatus::Archived)->count(),
                'inquiries_total' => $inquiries()->count(),
                'inquiries_30d' => $inquiriesNow,
                'inquiries_change' => $inquiriesBefore > 0 ? (int) round(($inquiriesNow - $inquiriesBefore) / $inquiriesBefore * 100) : null,
                'quotation_requests' => $inquiries()->where('type', InquiryType::QuotationRequest)->count(),
                'leads_open' => $leads()->whereNotIn('status', [LeadStatus::Converted, LeadStatus::Closed])->count(),
            ],
            'statusBreakdown' => collect(AgencyStatus::cases())->map(fn (AgencyStatus $status) => [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => (int) ($statusCounts[$status->value] ?? 0),
            ]),
            'trend' => $this->trend($since, $agencyIds),
            'leadPipeline' => collect(LeadStatus::cases())->map(fn (LeadStatus $status) => [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => $leads()->where('status', $status)->count(),
            ]),
            'recentLeads' => $leads()->with(['agency:id,name', 'package:id,title'])->latest()->limit(6)->get()
                ->map(fn (Lead $lead) => [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'status' => $lead->status->value,
                    'agency' => $lead->agency?->name,
                    'package' => $lead->package?->title,
                    'created_at' => $lead->created_at?->toIso8601String(),
                ]),
            'topAgencies' => $this->topAgencies($since, $user),
            'topPackages' => $this->topPackages($since, $agencyIds),
            'activity' => $user->hasPermission('audit.view')
                ? AuditLog::query()->visibleTo($user)->with('user:id,name')->latest('created_at')->latest('id')->limit(8)->get()
                    ->map(fn (AuditLog $log) => [
                        'id' => $log->id,
                        'description' => $log->description,
                        'action' => $log->action,
                        'user' => $log->user?->name ?? 'System',
                        'created_at' => $log->created_at?->toIso8601String(),
                    ])
                : [],
            'needsAttention' => $this->needsAttention($user),
        ]);
    }

    /** Daily page views and inquiries for the last 30 days. */
    private function trend(CarbonImmutable $since, ?array $agencyIds): array
    {
        $views = PageViewStat::query()->withoutGlobalScopes()
            ->when($agencyIds !== null, fn ($q) => $q->whereIn('agency_id', $agencyIds))
            ->where('date', '>=', $since->toDateString())
            ->selectRaw('date, sum(views) as aggregate')->groupBy('date')->pluck('aggregate', 'date')
            ->mapWithKeys(fn ($value, $date) => [substr((string) $date, 0, 10) => (int) $value]);

        $inquiries = Inquiry::query()->withoutGlobalScopes()->whereNull('deleted_at')
            ->when($agencyIds !== null, fn ($q) => $q->whereIn('agency_id', $agencyIds))
            ->where('created_at', '>=', $since)
            ->selectRaw('date(created_at) as day, count(*) as aggregate')->groupBy('day')->pluck('aggregate', 'day')
            ->mapWithKeys(fn ($value, $date) => [substr((string) $date, 0, 10) => (int) $value]);

        $days = [];
        foreach (CarbonPeriod::create($since, now()) as $day) {
            $key = $day->toDateString();
            $days[] = ['label' => $day->format('j M'), 'views' => $views[$key] ?? 0, 'inquiries' => $inquiries[$key] ?? 0];
        }

        return $days;
    }

    private function topAgencies(CarbonImmutable $since, User $user): array
    {
        return Agency::query()->accessibleBy($user)
            ->where('status', AgencyStatus::Published)
            ->withCount(['inquiries as inquiries_30d' => fn ($q) => $q->where('created_at', '>=', $since)])
            ->addSelect(['views_30d' => PageViewStat::query()->withoutGlobalScopes()
                ->selectRaw('coalesce(sum(views), 0)')->whereColumn('agency_id', 'agencies.id')->where('date', '>=', $since->toDateString())])
            ->orderByDesc('views_30d')->orderByDesc('inquiries_30d')->orderBy('name')
            ->limit(5)->get()
            ->map(fn (Agency $agency) => [
                'id' => $agency->id,
                'label' => $agency->name,
                'value' => (int) $agency->views_30d,
                'sublabel' => $agency->inquiries_30d.' '.str('inquiry')->plural($agency->inquiries_30d),
                'href' => route('admin.agencies.show', $agency),
            ])->all();
    }

    private function topPackages(CarbonImmutable $since, ?array $agencyIds): array
    {
        return DB::table('page_view_stats')
            ->join('travel_packages', 'travel_packages.id', '=', 'page_view_stats.travel_package_id')
            ->when($agencyIds !== null, fn ($q) => $q->whereIn('page_view_stats.agency_id', $agencyIds))
            ->where('page_view_stats.date', '>=', $since->toDateString())
            ->groupBy('travel_packages.id', 'travel_packages.title')
            ->selectRaw('travel_packages.id, travel_packages.title, sum(page_view_stats.views) as views, count(distinct page_view_stats.agency_id) as sites')
            ->orderByDesc('views')->limit(5)->get()
            ->map(fn ($row) => [
                'label' => $row->title,
                'value' => (int) $row->views,
                'sublabel' => $row->sites.' '.str('site')->plural((int) $row->sites),
                'href' => null,
            ])->all();
    }

    /** Things an admin should act on: review-required legal pages, unverified domains, unread inquiries. */
    private function needsAttention(User $user): array
    {
        $items = [];
        $agencyScope = fn ($query) => $user->isSuperAdmin() ? $query : $query->whereIn('agency_id', $user->accessibleAgencyIds());

        $legal = $agencyScope(DB::table('website_pages')->whereNull('deleted_at')->where('requires_review', true))->distinct()->count('agency_id');
        if ($legal > 0) {
            $items[] = ['tone' => 'warning', 'title' => "$legal ".str('website')->plural($legal).' with legal pages awaiting review', 'text' => 'Privacy, terms and cancellation pages are generated as unpublished placeholders and need your own reviewed content.'];
        }

        $domains = $agencyScope(DB::table('agency_domains')->where('type', 'custom')->where('status', 'pending'))->count();
        if ($domains > 0) {
            $items[] = ['tone' => 'info', 'title' => "$domains custom ".str('domain')->plural($domains).' pending verification', 'text' => 'Custom domains stay inactive until DNS ownership has been verified.'];
        }

        $unread = Inquiry::query()->visibleTo($user)->whereNull('read_at')->count();
        if ($unread > 0 && $user->hasPermission('leads.view')) {
            $items[] = ['tone' => 'brand', 'title' => "$unread unread ".str('inquiry')->plural($unread), 'text' => 'New website inquiries are waiting for a first response.'];
        }

        return $items;
    }
}
