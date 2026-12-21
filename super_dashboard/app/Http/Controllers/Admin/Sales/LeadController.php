<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Actions\Leads\AssignableUsers;
use App\Actions\Leads\AssignLead;
use App\Actions\Leads\ChangeLeadStatus;
use App\Actions\Leads\ExportLeadsCsv;
use App\Actions\Leads\LeadFilters;
use App\Enums\LeadStatus;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadNote;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuditLogger;
use App\Support\Admin\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Lead pipeline: list / board, detail page, status changes, assignment, notes and CSV export.
 * "leads.view" to see, "leads.manage" to change, "leads.export" to download.
 */
class LeadController extends SalesController
{
    private const int BOARD_COLUMN_LIMIT = 30;

    public function index(Request $request, LeadFilters $filters, AssignableUsers $assignable): Response
    {
        $this->authorizePermission('leads.view');

        $user = $request->user();
        $board = $request->query('view') === 'board';
        $relations = [
            'agency' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'assignee' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'package:id,title',
        ];

        $leads = TableQuery::for($filters->query($request, $user)->with($relations)->withCount(['inquiries', 'quotations']), $request)
            ->sortable(['name', 'status', 'created_at', 'last_activity_at', 'travel_date'], default: '-created_at')
            ->paginate()
            ->through($this->row(...));

        return Inertia::render('Leads/Index', [
            'leads' => $leads,
            'filters' => TableQuery::filters($request, [...LeadFilters::KEYS, 'view']),
            'statuses' => LeadStatus::options(),
            // Per-status totals for the tabs: every filter applies except the status itself.
            'counts' => $filters->query($request, $user, withStatus: false)
                ->selectRaw('leads.status as status, count(*) as aggregate')->groupBy('leads.status')->pluck('aggregate', 'status'),
            'agencies' => $this->agencyOptions($user),
            'assignees' => $assignable->visibleTo($user)->map(fn (User $u) => ['value' => $u->id, 'label' => $u->name])->values(),
            'board' => $board ? collect(LeadStatus::cases())->map(fn (LeadStatus $status) => [
                'status' => $status->value,
                'label' => $status->label(),
                'leads' => $filters->query($request, $user, withStatus: false)->where('leads.status', $status)
                    ->with($relations)->withCount(['inquiries', 'quotations'])
                    ->orderByRaw('coalesce(leads.last_activity_at, leads.created_at) desc')->orderByDesc('leads.id')
                    ->limit(self::BOARD_COLUMN_LIMIT)->get()->map($this->row(...)),
            ]) : null,
            'boardLimit' => self::BOARD_COLUMN_LIMIT,
        ]);
    }

    public function show(Request $request, Lead $lead, AssignableUsers $assignable): Response
    {
        $agency = $this->authorizeRecord($lead, 'leads.view');

        $user = $request->user();
        $canManage = $user->can('agency', [$agency, 'leads.manage']);
        $canQuote = $user->can('agency', [$agency, 'quotations.manage']);

        $lead->load([
            'assignee' => fn ($q) => $q->withTrashed()->select('id', 'name', 'email'),
            'package:id,title,slug',
            'notes.author' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'activities.user' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'inquiries',
            'quotations',
        ]);

        return Inertia::render('Leads/Show', [
            'lead' => [
                'id' => $lead->id,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'whatsapp' => $lead->whatsapp,
                'whatsapp_link' => InquiryController::whatsappLink($lead->whatsapp ?: $lead->phone),
                'status' => $lead->status->value,
                'source' => $lead->source,
                'assignee' => $lead->assignee ? ['id' => $lead->assignee->id, 'name' => $lead->assignee->name] : null,
                'package' => $lead->package ? ['id' => $lead->package->id, 'title' => $lead->package->title] : null,
                'destination' => $lead->destination,
                'travel_date' => $lead->travel_date?->toDateString(),
                'adults' => $lead->adults,
                'children' => $lead->children,
                'budget' => $lead->budget,
                'created_at' => $lead->created_at?->toIso8601String(),
                'last_activity_at' => $lead->last_activity_at?->toIso8601String(),
            ],
            'agency' => ['id' => $agency->id, 'name' => $agency->name, 'deleted' => $agency->trashed()],
            'statuses' => LeadStatus::options(),
            'assignees' => $canManage
                ? $assignable->forAgency($agency)->map(fn (User $u) => ['value' => $u->id, 'label' => $u->name])->values()
                : [],
            'notes' => $lead->notes->map(fn (LeadNote $note) => [
                'id' => $note->id,
                'body' => $note->body,
                'author' => $note->author?->name ?? 'Former user',
                'created_at' => $note->created_at?->toIso8601String(),
                'can_delete' => $canManage && $note->user_id === $user->id,
            ]),
            'activities' => $lead->activities->map(fn (LeadActivity $activity) => [
                'id' => $activity->id,
                'type' => $activity->type,
                'description' => $activity->description,
                'meta' => $activity->meta,
                'user' => $activity->user?->name,
                'created_at' => $activity->created_at?->toIso8601String(),
            ]),
            'inquiries' => $lead->inquiries->map(fn (Inquiry $inquiry) => [
                'id' => $inquiry->id,
                'type' => $inquiry->type->value,
                'package_title' => $inquiry->package_title,
                'message' => $inquiry->message,
                'travel_date' => $inquiry->travel_date?->toDateString(),
                'adults' => $inquiry->adults,
                'children' => $inquiry->children,
                'budget' => $inquiry->budget,
                'is_read' => $inquiry->read_at !== null,
                'created_at' => $inquiry->created_at?->toIso8601String(),
            ]),
            'quotations' => $lead->quotations->map(fn (Quotation $quotation) => [
                'id' => $quotation->id,
                'reference' => $quotation->reference(),
                'status' => $quotation->status->value,
                'package_title' => $quotation->package_title,
                'total' => (float) $quotation->total,
                'currency' => $quotation->currency,
                'valid_until' => $quotation->valid_until?->toDateString(),
                'created_at' => $quotation->created_at?->toIso8601String(),
            ]),
            'can' => ['manage' => $canManage, 'quote' => $canQuote && ! $agency->trashed()],
        ]);
    }

    public function status(Request $request, Lead $lead, ChangeLeadStatus $change): RedirectResponse
    {
        $this->authorizeRecord($lead, 'leads.manage');

        $data = $request->validate(['status' => ['required', Rule::enum(LeadStatus::class)]]);
        $status = LeadStatus::from($data['status']);

        return $change->handle($lead, $status, $request->user())
            ? back()->with('success', "{$lead->name} moved to {$status->label()}.")
            : back();
    }

    public function assign(Request $request, Lead $lead, AssignLead $assign): RedirectResponse
    {
        $this->authorizeRecord($lead, 'leads.manage');

        $data = $request->validate(['assigned_to' => ['nullable', 'integer']]);
        $assignee = filled($data['assigned_to'] ?? null) ? User::query()->find((int) $data['assigned_to']) : null;

        if (filled($data['assigned_to'] ?? null) && $assignee === null) {
            throw ValidationException::withMessages(['assigned_to' => 'This user does not exist.']);
        }

        $changed = $assign->handle($lead, $assignee, $request->user());   // rejects users without access to this agency

        return $changed
            ? back()->with('success', $assignee ? "Lead assigned to {$assignee->name}." : 'Lead is now unassigned.')
            : back();
    }

    public function storeNote(Request $request, Lead $lead, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeRecord($lead, 'leads.manage');

        $data = $request->validate(['body' => ['required', 'string', 'min:1', 'max:5000']]);
        $body = trim(strip_tags($data['body']));

        if ($body === '') {
            throw ValidationException::withMessages(['body' => 'Write a note first.']);
        }

        $note = $lead->notes()->create([
            'agency_id' => $lead->agency_id,
            'user_id' => $request->user()->id,
            'body' => $body,
        ]);

        $lead->recordActivity('note_added', 'Note added: '.Str::limit(Str::squish($body), 140), ['note_id' => $note->id], $request->user());
        $audit->record('lead.note_added', "Note added to lead \"{$lead->name}\"", $lead, $lead->agency_id);

        return back()->with('success', 'Note added.');
    }

    /** Notes are personal: only their author may delete them. */
    public function destroyNote(Request $request, Lead $lead, LeadNote $note, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeRecord($lead, 'leads.manage');

        abort_unless((int) $note->lead_id === (int) $lead->id, 404);
        abort_unless($note->user_id !== null && (int) $note->user_id === (int) $request->user()->id, 403, 'You can only delete your own notes.');

        $note->delete();

        $lead->recordActivity('note_deleted', 'Note deleted', ['note_id' => $note->id], $request->user());
        $audit->record('lead.note_deleted', "Note deleted from lead \"{$lead->name}\"", $lead, $lead->agency_id);

        return back()->with('success', 'Note deleted.');
    }

    public function bulk(Request $request, ChangeLeadStatus $change, AssignLead $assign): RedirectResponse
    {
        $this->authorizePermission('leads.manage');

        $data = $request->validate([
            'action' => ['required', Rule::in(['status', 'assign'])],
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer'],
            'status' => ['required_if:action,status', 'nullable', Rule::enum(LeadStatus::class)],
            'assigned_to' => ['nullable', 'integer'],
        ]);

        $user = $request->user();

        // Only leads of agencies the user may access are ever touched, whatever ids were posted.
        $leads = Lead::query()->visibleTo($user)->whereIn('id', $data['ids'])->get();
        $done = 0;
        $skipped = 0;

        if ($data['action'] === 'status') {
            $status = LeadStatus::from($data['status']);

            foreach ($leads as $lead) {
                $change->handle($lead, $status, $user);
                $done++;
            }

            return back()->with('success', $done.' '.Str::plural('lead', $done)." moved to {$status->label()}.");
        }

        $assignee = filled($data['assigned_to'] ?? null) ? User::query()->find((int) $data['assigned_to']) : null;

        if (filled($data['assigned_to'] ?? null) && $assignee === null) {
            throw ValidationException::withMessages(['assigned_to' => 'This user does not exist.']);
        }

        foreach ($leads as $lead) {
            try {
                $assign->handle($lead, $assignee, $user);
                $done++;
            } catch (ValidationException) {
                $skipped++;   // the assignee has no access to this lead's agency
            }
        }

        $message = $assignee
            ? $done.' '.Str::plural('lead', $done)." assigned to {$assignee->name}."
            : $done.' '.Str::plural('lead', $done).' unassigned.';

        return $skipped === 0
            ? back()->with('success', $message)
            : back()->with('error', $message." $skipped skipped: {$assignee?->name} has no access to their agency.");
    }

    /** CSV download of exactly what the current filters show – never more than the user may see. */
    public function export(Request $request, LeadFilters $filters, ExportLeadsCsv $export, AuditLogger $audit): StreamedResponse
    {
        $this->authorizePermission('leads.export');

        $user = $request->user();
        $query = $filters->query($request, $user);

        $audit->record(
            'leads.exported',
            (clone $query)->count().' leads exported to CSV',
            null,
            is_numeric($request->query('agency')) && $user->canAccessAgency((int) $request->query('agency')) ? (int) $request->query('agency') : null,
            ['filters' => array_filter($request->only(LeadFilters::KEYS), 'filled')],
        );

        return $export->stream($query->orderBy('leads.id'), 'leads-'.now()->format('Y-m-d-His').'.csv');
    }

    /** @return array<string, mixed> */
    private function row(Lead $lead): array
    {
        return [
            'id' => $lead->id,
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'status' => $lead->status->value,
            'agency' => $lead->agency ? ['id' => $lead->agency->id, 'name' => $lead->agency->name] : null,
            'assignee' => $lead->assignee ? ['id' => $lead->assignee->id, 'name' => $lead->assignee->name] : null,
            'package' => $lead->package?->title,
            'destination' => $lead->destination,
            'travel_date' => $lead->travel_date?->toDateString(),
            'travellers' => (int) $lead->adults + (int) $lead->children,
            'inquiries_count' => $lead->inquiries_count,
            'quotations_count' => $lead->quotations_count,
            'created_at' => $lead->created_at?->toIso8601String(),
            'last_activity_at' => $lead->last_activity_at?->toIso8601String(),
        ];
    }
}
