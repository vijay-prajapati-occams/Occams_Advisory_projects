<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Enums\AgencyStatus;
use App\Enums\InquiryType;
use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\PageViewStat;
use App\Models\User;
use App\Support\Admin\TableQuery;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Website Analytics. Numbers come from two sources only:
 *  - page_view_stats: aggregate, cookieless counters (one row per agency / day / path, no visitor data)
 *  - inquiries / leads: what visitors actually submitted
 * Nothing is estimated – an empty period shows as empty.
 */
class AnalyticsController extends AdminController
{
    public const array RANGES = [7, 30, 90];

    public function index(Request $request): Response
    {
        $this->authorizePermission('analytics.view');

        $user = $request->user();
        $days = in_array($request->integer('range'), self::RANGES, true) ? $request->integer('range') : 30;

        $agency = null;
        if (is_string($request->query('agency')) && ctype_digit($request->query('agency'))) {
            $agency = Agency::query()->find((int) $request->query('agency'));
            abort_if($agency === null, 404);
            abort_unless($user->canAccessAgency($agency), 403);
        }

        // null = every agency (Super Admin without a filter); otherwise an explicit id list.
        $agencyIds = $agency ? [$agency->id] : ($user->isSuperAdmin() ? null : $user->accessibleAgencyIds());

        $to = CarbonImmutable::now()->endOfDay();
        $from = $to->subDays($days - 1)->startOfDay();
        $previousTo = $from->subSecond();
        $previousFrom = $from->subDays($days);

        $current = $this->totals($agencyIds, $from, $to);
        $previous = $this->totals($agencyIds, $previousFrom, $previousTo);

        return Inertia::render('Analytics/Index', [
            'filters' => [
                ...TableQuery::filters($request, ['agency']),
                'range' => (string) $days,
            ],
            'ranges' => collect(self::RANGES)->map(fn (int $range) => ['value' => (string) $range, 'label' => "Last $range days"]),
            'agencies' => Agency::query()->accessibleBy($user)->orderBy('name')->get(['id', 'name'])
                ->map(fn (Agency $a) => ['value' => $a->id, 'label' => $a->name]),
            'selectedAgency' => $agency ? ['id' => $agency->id, 'name' => $agency->name] : null,
            'period' => [
                'days' => $days,
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'previous_from' => $previousFrom->toDateString(),
                'previous_to' => $previousTo->toDateString(),
            ],
            'kpis' => [
                'views' => ['value' => $current['views'], 'change' => $this->change($current['views'], $previous['views'])],
                'inquiries' => ['value' => $current['inquiries'], 'change' => $this->change($current['inquiries'], $previous['inquiries'])],
                'quotation_requests' => ['value' => $current['quotation_requests'], 'change' => $this->change($current['quotation_requests'], $previous['quotation_requests'])],
                'conversion' => [
                    'value' => $current['conversion'],
                    // Percentage-point difference; only meaningful when both periods had traffic.
                    'change' => $current['conversion'] !== null && $previous['conversion'] !== null ? round($current['conversion'] - $previous['conversion'], 2) : null,
                ],
            ],
            'trend' => $this->trend($agencyIds, $from, $to),
            'topPages' => $this->topPages($agencyIds, $from, $to, $agency === null),
            'topPackages' => $this->topPackages($agencyIds, $from, $to),
            'websites' => $this->websites($request, $user, $agency, $from, $to),
        ]);
    }

    /** @return array{views: int, inquiries: int, quotation_requests: int, conversion: ?float} */
    private function totals(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $views = (int) $this->views($agencyIds, $from, $to)->sum('views');

        $inquiries = $this->inquiries($agencyIds, $from, $to)
            ->selectRaw('count(*) as total, count(*) filter (where type = ?) as quotes', [InquiryType::QuotationRequest->value])
            ->first();

        return [
            'views' => $views,
            'inquiries' => (int) $inquiries->total,
            'quotation_requests' => (int) $inquiries->quotes,
            'conversion' => $views > 0 ? round((int) $inquiries->total / $views * 100, 2) : null,
        ];
    }

    private function views(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to): QueryBuilder
    {
        return DB::table('page_view_stats')
            ->when($agencyIds !== null, fn ($q) => $q->whereIn('page_view_stats.agency_id', $agencyIds))
            ->where('page_view_stats.date', '>=', $from->toDateString())
            ->where('page_view_stats.date', '<=', $to->toDateString());
    }

    private function inquiries(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to): QueryBuilder
    {
        return DB::table('inquiries')->whereNull('inquiries.deleted_at')
            ->when($agencyIds !== null, fn ($q) => $q->whereIn('inquiries.agency_id', $agencyIds))
            ->whereBetween('inquiries.created_at', [$from, $to]);
    }

    /** Percentage change vs. the previous period; null when there is nothing to compare against. */
    private function change(int $now, int $before): ?int
    {
        return $before > 0 ? (int) round(($now - $before) / $before * 100) : null;
    }

    /** @return list<array{label: string, date: string, views: int, inquiries: int}> */
    private function trend(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $views = $this->views($agencyIds, $from, $to)->selectRaw('date, sum(views) as aggregate')->groupBy('date')->pluck('aggregate', 'date')
            ->mapWithKeys(fn ($value, $date) => [substr((string) $date, 0, 10) => (int) $value]);

        $inquiries = $this->inquiries($agencyIds, $from, $to)->selectRaw('date(created_at) as day, count(*) as aggregate')->groupBy('day')->pluck('aggregate', 'day')
            ->mapWithKeys(fn ($value, $date) => [substr((string) $date, 0, 10) => (int) $value]);

        $days = [];
        foreach (CarbonPeriod::create($from, $to->startOfDay()) as $day) {
            $key = $day->toDateString();
            $days[] = ['label' => $day->format('j M'), 'date' => $key, 'views' => $views[$key] ?? 0, 'inquiries' => $inquiries[$key] ?? 0];
        }

        return $days;
    }

    /** @return list<array<string, mixed>> */
    private function topPages(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to, bool $withAgency): array
    {
        return $this->views($agencyIds, $from, $to)
            ->join('agencies', 'agencies.id', '=', 'page_view_stats.agency_id')
            ->groupBy('page_view_stats.agency_id', 'agencies.name', 'page_view_stats.path')
            ->selectRaw('page_view_stats.agency_id, agencies.name as agency, page_view_stats.path, sum(page_view_stats.views) as views')
            ->orderByDesc('views')->orderBy('page_view_stats.path')->limit(10)->get()
            ->map(fn ($row) => [
                'label' => $row->path,
                'value' => (int) $row->views,
                'sublabel' => $withAgency ? $row->agency : null,
                'href' => null,
            ])->all();
    }

    /** @return list<array<string, mixed>> */
    private function topPackages(?array $agencyIds, CarbonImmutable $from, CarbonImmutable $to): array
    {
        return $this->views($agencyIds, $from, $to)
            ->join('travel_packages', 'travel_packages.id', '=', 'page_view_stats.travel_package_id')
            ->groupBy('travel_packages.id', 'travel_packages.title')
            ->selectRaw('travel_packages.id, travel_packages.title, sum(page_view_stats.views) as views, count(distinct page_view_stats.agency_id) as sites')
            ->orderByDesc('views')->orderBy('travel_packages.title')->limit(8)->get()
            ->map(fn ($row) => [
                'label' => $row->title,
                'value' => (int) $row->views,
                'sublabel' => $agencyIds !== null && count($agencyIds) === 1 ? null : $row->sites.' '.str('site')->plural((int) $row->sites),
                'href' => null,
            ])->all();
    }

    /** Per-website comparison, sortable on every metric (server-side, so it scales past one page). */
    private function websites(Request $request, User $user, ?Agency $agency, CarbonImmutable $from, CarbonImmutable $to)
    {
        $metrics = Agency::query()->accessibleBy($user)
            ->when($agency, fn ($q) => $q->whereKey($agency->id), fn ($q) => $q->where('agencies.status', '!=', AgencyStatus::Archived))
            ->select('agencies.*')
            ->selectSub(PageViewStat::query()->withoutGlobalScopes()->selectRaw('coalesce(sum(views), 0)')
                ->whereColumn('page_view_stats.agency_id', 'agencies.id')->betweenDates($from->toDateString(), $to->toDateString()), 'views')
            ->selectSub(Inquiry::query()->withoutGlobalScopes()->selectRaw('count(*)')->whereNull('inquiries.deleted_at')
                ->whereColumn('inquiries.agency_id', 'agencies.id')->whereBetween('inquiries.created_at', [$from, $to]), 'inquiries_count')
            ->selectSub(Lead::query()->withoutGlobalScopes()->selectRaw('count(*)')->whereNull('leads.deleted_at')
                ->whereColumn('leads.agency_id', 'agencies.id')->whereBetween('leads.created_at', [$from, $to]), 'leads_count');

        // Wrap the metrics so "conversion" can be sorted on like any other column.
        $query = Agency::query()->fromSub($metrics, 'agencies')->select('agencies.*')
            ->selectRaw('case when views > 0 then round(inquiries_count::numeric / views * 100, 2) else 0 end as conversion')
            ->with('primaryDomain');

        return TableQuery::for($query, $request)
            ->sortable(['name', 'views', 'inquiries' => 'inquiries_count', 'leads' => 'leads_count', 'conversion'], default: '-views')
            ->paginate(10)
            ->through(fn (Agency $row) => [
                'id' => $row->id,
                'name' => $row->name,
                'host' => $row->primaryDomain?->host,
                'status' => $row->status->value,
                'views' => (int) $row->views,
                'inquiries' => (int) $row->inquiries_count,
                'leads' => (int) $row->leads_count,
                // No views = no meaningful rate (inquiries can still exist, e.g. from previews or imports).
                'conversion' => (int) $row->views > 0 ? (float) $row->conversion : null,
                'href' => route('admin.agencies.show', $row->id),
            ]);
    }
}
