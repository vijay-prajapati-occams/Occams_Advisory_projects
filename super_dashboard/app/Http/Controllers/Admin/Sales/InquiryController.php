<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Actions\Leads\LeadFilters;
use App\Enums\InquiryType;
use App\Models\Inquiry;
use App\Services\AuditLogger;
use App\Support\Admin\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Website inquiries and quotation requests, across every agency the user may see.
 * Viewing needs "leads.view"; changing the read state in bulk or deleting needs "leads.manage".
 */
class InquiryController extends SalesController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('leads.view');

        $user = $request->user();

        $query = Inquiry::query()->visibleTo($user)
            ->with(['agency' => fn ($q) => $q->withTrashed()->select('id', 'name')])
            ->when(filled($request->query('search')) && is_string($request->query('search')), function (Builder $q) use ($request): void {
                $like = TableQuery::like($request->query('search'));
                $q->where(function (Builder $w) use ($like): void {
                    $w->whereRaw('lower(inquiries.name) like ?', [$like])
                        ->orWhereRaw("lower(coalesce(inquiries.email, '')) like ?", [$like])
                        ->orWhereRaw("lower(coalesce(inquiries.phone, '')) like ?", [$like])
                        ->orWhereRaw("lower(coalesce(inquiries.package_title, '')) like ?", [$like])
                        ->orWhereRaw("lower(coalesce(inquiries.message, '')) like ?", [$like]);
                });
            })
            ->when(is_numeric($request->query('agency')), fn (Builder $q) => $q->where('inquiries.agency_id', (int) $request->query('agency')))
            ->when(InquiryType::tryFrom((string) $request->query('type', '')), fn (Builder $q, InquiryType $type) => $q->where('inquiries.type', $type))
            ->when($request->query('unread') === '1', fn (Builder $q) => $q->whereNull('inquiries.read_at'))
            ->when($request->query('unread') === '0', fn (Builder $q) => $q->whereNotNull('inquiries.read_at'))
            ->when(LeadFilters::date($request->query('from')), fn (Builder $q, $from) => $q->where('inquiries.created_at', '>=', $from->startOfDay()))
            ->when(LeadFilters::date($request->query('to')), fn (Builder $q, $to) => $q->where('inquiries.created_at', '<=', $to->endOfDay()));

        $inquiries = TableQuery::for($query, $request)
            ->sortable(['name', 'type', 'created_at', 'travel_date', 'read_at'], default: '-created_at')
            ->paginate()
            ->through(fn (Inquiry $inquiry) => [
                'id' => $inquiry->id,
                'name' => $inquiry->name,
                'email' => $inquiry->email,
                'phone' => $inquiry->phone,
                'type' => $inquiry->type->value,
                'agency' => $inquiry->agency ? ['id' => $inquiry->agency->id, 'name' => $inquiry->agency->name] : null,
                'package_title' => $inquiry->package_title,
                'destination' => $inquiry->destination,
                'excerpt' => filled($inquiry->message) ? Str::limit(Str::squish($inquiry->message), 110) : null,
                'travel_date' => $inquiry->travel_date?->toDateString(),
                'lead_id' => $inquiry->lead_id,
                'is_read' => $inquiry->read_at !== null,
                'created_at' => $inquiry->created_at?->toIso8601String(),
            ]);

        return Inertia::render('Inquiries/Index', [
            'inquiries' => $inquiries,
            'filters' => TableQuery::filters($request, ['search', 'agency', 'type', 'unread', 'from', 'to']),
            'types' => InquiryType::options(),
            'agencies' => $this->agencyOptions($user),
            'counts' => [
                'all' => Inquiry::query()->visibleTo($user)->count(),
                'unread' => Inquiry::query()->visibleTo($user)->whereNull('read_at')->count(),
            ],
            // Deep link: /admin/inquiries/{id} redirects here and the page opens that inquiry.
            'open' => is_numeric($request->query('open')) ? (int) $request->query('open') : null,
        ]);
    }

    /**
     * The full submission (JSON, for the detail drawer). Opening an inquiry marks it as read.
     * A normal browser visit is redirected to the list with the drawer opened.
     */
    public function show(Request $request, Inquiry $inquiry): JsonResponse|RedirectResponse
    {
        $this->authorizeRecord($inquiry, 'leads.view');

        if (! $request->wantsJson()) {
            return redirect()->route('admin.inquiries.index', ['open' => $inquiry->id]);
        }

        if ($inquiry->read_at === null) {
            $inquiry->forceFill(['read_at' => now()])->save();
        }

        $inquiry->load([
            'agency' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'lead:id,name,status,assigned_to',
            'lead.assignee:id,name',
            'package:id,title,slug',
        ]);

        $sourceUrl = filled($inquiry->source_url) && preg_match('#^https?://#i', (string) $inquiry->source_url) ? $inquiry->source_url : null;

        return response()->json([
            'inquiry' => [
                'id' => $inquiry->id,
                'type' => $inquiry->type->value,
                'type_label' => $inquiry->type->label(),
                'name' => $inquiry->name,
                'email' => $inquiry->email,
                'phone' => $inquiry->phone,
                'whatsapp' => $inquiry->whatsapp,
                'whatsapp_link' => self::whatsappLink($inquiry->whatsapp),
                'destination' => $inquiry->destination,
                'travel_date' => $inquiry->travel_date?->toDateString(),
                'adults' => $inquiry->adults,
                'children' => $inquiry->children,
                'budget' => $inquiry->budget,
                'message' => $inquiry->message,
                'package' => $inquiry->package_title || $inquiry->package ? [
                    'id' => $inquiry->package?->id,
                    'title' => $inquiry->package_title ?? $inquiry->package?->title,
                    'current_title' => $inquiry->package?->title,
                ] : null,
                'source_url' => $sourceUrl,
                'user_agent' => $inquiry->user_agent,
                'agency' => $inquiry->agency ? ['id' => $inquiry->agency->id, 'name' => $inquiry->agency->name] : null,
                'lead' => $inquiry->lead ? [
                    'id' => $inquiry->lead->id,
                    'name' => $inquiry->lead->name,
                    'status' => $inquiry->lead->status->value,
                    'assignee' => $inquiry->lead->assignee?->name,
                ] : null,
                'is_read' => true,
                'read_at' => $inquiry->read_at?->toIso8601String(),
                'created_at' => $inquiry->created_at?->toIso8601String(),
            ],
        ]);
    }

    /** Explicit read / unread toggle for one inquiry. */
    public function read(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $this->authorizeRecord($inquiry, 'leads.manage');

        $data = $request->validate(['read' => ['required', 'boolean']]);

        $inquiry->forceFill(['read_at' => $data['read'] ? ($inquiry->read_at ?? now()) : null])->save();

        return back()->with('success', $data['read'] ? 'Inquiry marked as read.' : 'Inquiry marked as unread.');
    }

    public function destroy(Inquiry $inquiry, AuditLogger $audit): RedirectResponse
    {
        $agency = $this->authorizeRecord($inquiry, 'leads.manage');

        $inquiry->delete();
        $audit->record('inquiry.deleted', "Inquiry from \"{$inquiry->name}\" deleted", $inquiry, $agency);

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted. The lead and its history are kept.');
    }

    public function bulk(Request $request, AuditLogger $audit): RedirectResponse
    {
        $this->authorizePermission('leads.manage');

        $data = $request->validate([
            'action' => ['required', Rule::in(['read', 'unread', 'delete'])],
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer'],
        ]);

        // Only inquiries of agencies the user may access are ever touched, whatever ids were posted.
        $inquiries = Inquiry::query()->visibleTo($request->user())->whereIn('id', $data['ids'])->get();

        foreach ($inquiries as $inquiry) {
            match ($data['action']) {
                'read' => $inquiry->read_at ?? $inquiry->forceFill(['read_at' => now()])->save(),
                'unread' => $inquiry->forceFill(['read_at' => null])->save(),
                'delete' => $inquiry->delete(),
            };
        }

        if ($data['action'] === 'delete') {
            foreach ($inquiries->groupBy('agency_id') as $agencyId => $group) {
                $audit->record('inquiry.bulk_deleted', $group->count().' '.Str::plural('inquiry', $group->count()).' deleted', null, (int) $agencyId, ['ids' => $group->modelKeys()]);
            }
        }

        $count = $inquiries->count();
        $noun = $count.' '.Str::plural('inquiry', $count);

        return back()->with('success', match ($data['action']) {
            'read' => "$noun marked as read.",
            'unread' => "$noun marked as unread.",
            'delete' => "$noun deleted.",
        });
    }

    public static function whatsappLink(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        return $digits !== '' && $digits !== null && strlen($digits) >= 6 ? 'https://wa.me/'.$digits : null;
    }
}
