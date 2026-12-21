<?php

namespace App\Actions\Leads;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use App\Support\Admin\TableQuery;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * The lead list's filters, shared by the table, the board, the status counters and the CSV export –
 * so an export always contains exactly what the filtered list shows, and never more than the user may see.
 */
final class LeadFilters
{
    public const array KEYS = ['search', 'agency', 'status', 'assignee', 'from', 'to'];

    /**
     * @param  bool  $withStatus  false for the per-status counters (which ignore the active status tab)
     * @return Builder<Lead>
     */
    public function query(Request $request, User $user, bool $withStatus = true): Builder
    {
        $query = Lead::query()->visibleTo($user);

        if (filled($search = $request->query('search')) && is_string($search)) {
            $like = TableQuery::like($search);
            $query->where(function (Builder $q) use ($like): void {
                $q->whereRaw('lower(leads.name) like ?', [$like])
                    ->orWhereRaw("lower(coalesce(leads.email, '')) like ?", [$like])
                    ->orWhereRaw("lower(coalesce(leads.phone, '')) like ?", [$like])
                    ->orWhereRaw("lower(coalesce(leads.whatsapp, '')) like ?", [$like]);
            });
        }

        if (is_numeric($agency = $request->query('agency'))) {
            $query->where('leads.agency_id', (int) $agency);
        }

        if ($withStatus && ($status = LeadStatus::tryFrom((string) $request->query('status', '')))) {
            $query->where('leads.status', $status);
        }

        $assignee = $request->query('assignee');
        if ($assignee === 'unassigned') {
            $query->whereNull('leads.assigned_to');
        } elseif (is_numeric($assignee)) {
            $query->where('leads.assigned_to', (int) $assignee);
        }

        if ($from = self::date($request->query('from'))) {
            $query->where('leads.created_at', '>=', $from->startOfDay());
        }

        if ($to = self::date($request->query('to'))) {
            $query->where('leads.created_at', '<=', $to->endOfDay());
        }

        return $query;
    }

    public static function date(mixed $value): ?CarbonImmutable
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!Y-m-d', $value) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
