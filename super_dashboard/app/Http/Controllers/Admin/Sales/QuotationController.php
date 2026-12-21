<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Actions\Leads\LeadFilters;
use App\Actions\Quotations\ChangeQuotationStatus;
use App\Actions\Quotations\MarkQuotationSent;
use App\Actions\Quotations\QuotationLocked;
use App\Actions\Quotations\ReviseQuotation;
use App\Actions\Quotations\SaveQuotation;
use App\Enums\DiscountType;
use App\Enums\QuotationStatus;
use App\Http\Requests\Admin\Sales\SaveQuotationRequest;
use App\Models\Agency;
use App\Models\Lead;
use App\Models\Quotation;
use App\Services\AuditLogger;
use App\Services\Quotations\AgencyPackageOptions;
use App\Support\Admin\TableQuery;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Quotation builder. Everything here needs "quotations.manage" for the quotation's agency.
 * Documents (preview / PDF / e-mail) live in QuotationDocumentController.
 */
class QuotationController extends SalesController
{
    private const string PERMISSION = 'quotations.manage';

    public function index(Request $request): Response
    {
        $this->authorizePermission(self::PERMISSION);

        $user = $request->user();

        $base = fn (): Builder => Quotation::query()->visibleTo($user)
            ->when(filled($request->query('search')) && is_string($request->query('search')), function (Builder $q) use ($request): void {
                $like = TableQuery::like($request->query('search'));
                $q->where(function (Builder $w) use ($like): void {
                    $w->whereRaw('lower(quotations.number) like ?', [$like])
                        ->orWhereRaw('lower(quotations.customer_name) like ?', [$like])
                        ->orWhereRaw("lower(coalesce(quotations.customer_email, '')) like ?", [$like])
                        ->orWhereRaw("lower(coalesce(quotations.package_title, '')) like ?", [$like])
                        ->orWhereRaw("lower(coalesce(quotations.destination, '')) like ?", [$like]);
                });
            })
            ->when(is_numeric($request->query('agency')), fn (Builder $q) => $q->where('quotations.agency_id', (int) $request->query('agency')))
            ->when(LeadFilters::date($request->query('from')), fn (Builder $q, $from) => $q->where('quotations.created_at', '>=', $from->startOfDay()))
            ->when(LeadFilters::date($request->query('to')), fn (Builder $q, $to) => $q->where('quotations.created_at', '<=', $to->endOfDay()));

        $query = $base()
            ->with(['agency' => fn ($q) => $q->withTrashed()->select('id', 'name')])
            ->when(QuotationStatus::tryFrom((string) $request->query('status', '')), fn (Builder $q, QuotationStatus $status) => $q->where('quotations.status', $status));

        $quotations = TableQuery::for($query, $request)
            ->sortable(['number', 'customer_name', 'total', 'status', 'valid_until', 'created_at'], default: '-created_at')
            ->paginate()
            ->through(fn (Quotation $quotation) => [
                'id' => $quotation->id,
                'reference' => $quotation->reference(),
                'version' => $quotation->version,
                'customer_name' => $quotation->customer_name,
                'customer_email' => $quotation->customer_email,
                'agency' => $quotation->agency ? ['id' => $quotation->agency->id, 'name' => $quotation->agency->name] : null,
                'package_title' => $quotation->package_title,
                'destination' => $quotation->destination,
                'total' => (float) $quotation->total,
                'currency' => $quotation->currency,
                'status' => $quotation->status->value,
                'valid_until' => $quotation->valid_until?->toDateString(),
                'is_overdue' => $quotation->status === QuotationStatus::Sent && $quotation->valid_until !== null && $quotation->valid_until->isBefore(today()),
                'created_at' => $quotation->created_at?->toIso8601String(),
            ]);

        return Inertia::render('Quotations/Index', [
            'quotations' => $quotations,
            'filters' => TableQuery::filters($request, ['search', 'agency', 'status', 'from', 'to']),
            'statuses' => QuotationStatus::options(),
            'counts' => $base()->selectRaw('quotations.status as status, count(*) as aggregate')->groupBy('quotations.status')->pluck('aggregate', 'status'),
            'agencies' => $this->agencyOptions($user),
        ]);
    }

    /** New quotation – optionally started from a lead (?lead=ID), which fixes the agency and prefills the form. */
    public function create(Request $request, AgencyPackageOptions $packages): Response
    {
        $this->authorizePermission(self::PERMISSION);

        $user = $request->user();
        $lead = null;
        $agency = null;

        if (is_numeric($request->query('lead'))) {
            $lead = Lead::query()->findOrFail((int) $request->query('lead'));
            $agency = $this->authorizeRecord($lead, self::PERMISSION);
            abort_if($agency->trashed(), 404);
        } elseif (is_numeric($request->query('agency'))) {
            $agency = Agency::query()->findOrFail((int) $request->query('agency'));
            $this->authorizeAgency($agency, self::PERMISSION);
        }

        $agencies = $this->agencyOptions($user);

        if ($agency === null && $agencies->count() === 1) {
            $agency = Agency::query()->find($agencies->first()['value']);
        }

        $packageId = $lead?->travel_package_id;
        $prefill = $agency && $packageId ? $packages->prefill($agency, (int) $packageId) : null;

        return Inertia::render('Quotations/Form', [
            'mode' => 'create',
            'quotation' => [
                'id' => null,
                'reference' => null,
                'agency_id' => $agency?->id,
                'lead_id' => $lead?->id,
                'travel_package_id' => $prefill['id'] ?? null,
                'customer_name' => $lead?->name ?? '',
                'customer_email' => $lead?->email,
                'customer_phone' => $lead?->phone ?: $lead?->whatsapp,
                'destination' => $prefill['destination'] ?? $lead?->destination,
                'package_title' => $prefill['title'] ?? null,
                'travel_start' => $lead?->travel_date?->toDateString(),
                'travel_end' => $lead?->travel_date && ($prefill['nights'] ?? 0) > 0 ? $lead->travel_date->copy()->addDays((int) $prefill['nights'])->toDateString() : null,
                'adults' => max(1, (int) ($lead?->adults ?? 2)),
                'children' => (int) ($lead?->children ?? 0),
                'adult_price' => $prefill['adult_price'] ?? 0,
                'child_price' => 0,
                'currency' => $prefill['currency'] ?? 'USD',
                'hotels' => $prefill['hotels'] ?? [],
                'activities' => $prefill['activities'] ?? [],
                'transfers' => $prefill['transfers'] ?? [],
                'items' => [],
                'tax_rate' => 0,
                'discount_type' => DiscountType::None->value,
                'discount_value' => 0,
                'valid_until' => today()->addDays(14)->toDateString(),
                'terms' => $prefill['terms'] ?? null,
                'notes' => null,
            ],
            'lead' => $lead ? ['id' => $lead->id, 'name' => $lead->name, 'status' => $lead->status->value] : null,
            'agencies' => $agencies,
            'packages' => $agency ? $packages->list($agency) : [],
            'packageHint' => $prefill ? ['pricing_label' => $prefill['pricing_label'], 'is_sample_price' => $prefill['is_sample_price']] : null,
            ...$this->formOptions(),
        ]);
    }

    public function store(SaveQuotationRequest $request, SaveQuotation $save): RedirectResponse
    {
        $agency = $request->agency();
        abort_if($agency === null, 404);

        $quotation = $save->create($agency, $request->payload(), $request->user(), $request->lead());

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', "Quotation {$quotation->reference()} saved as a draft.");
    }

    public function show(Request $request, Quotation $quotation): Response
    {
        $agency = $this->authorizeRecord($quotation, self::PERMISSION);

        $quotation->load(['items', 'lead:id,name,status,agency_id', 'creator' => fn ($q) => $q->withTrashed()->select('id', 'name')]);

        $versions = Quotation::query()
            ->where('agency_id', $quotation->agency_id)->where('number', $quotation->number)
            ->orderByDesc('version')->get();

        $status = $quotation->status;

        return Inertia::render('Quotations/Show', [
            'quotation' => [
                ...$this->detail($quotation),
                'status' => $status->value,
                'sent_at' => $quotation->sent_at?->toIso8601String(),
                'created_at' => $quotation->created_at?->toIso8601String(),
                'updated_at' => $quotation->updated_at?->toIso8601String(),
                'created_by' => $quotation->creator?->name,
                'subtotal' => (float) $quotation->subtotal,
                'discount_amount' => (float) $quotation->discount_amount,
                'tax_amount' => (float) $quotation->tax_amount,
                'total' => (float) $quotation->total,
                'is_overdue' => $status === QuotationStatus::Sent && $quotation->valid_until !== null && $quotation->valid_until->isBefore(today()),
                'snapshot_agency' => data_get($quotation->snapshot, 'agency.name'),
                'captured_at' => data_get($quotation->snapshot, 'captured_at'),
            ],
            'agency' => ['id' => $agency->id, 'name' => $agency->name, 'deleted' => $agency->trashed()],
            'lead' => $quotation->lead ? [
                'id' => $quotation->lead->id,
                'name' => $quotation->lead->name,
                'status' => $quotation->lead->status->value,
                'can_view' => $request->user()->can('agency', [$agency, 'leads.view']),
            ] : null,
            'versions' => $versions->map(fn (Quotation $version) => [
                'id' => $version->id,
                'reference' => $version->reference(),
                'version' => $version->version,
                'status' => $version->status->value,
                'total' => (float) $version->total,
                'currency' => $version->currency,
                'created_at' => $version->created_at?->toIso8601String(),
                'sent_at' => $version->sent_at?->toIso8601String(),
                'is_current' => $version->is($quotation),
            ]),
            'can' => [
                'edit' => $quotation->isEditable(),
                'delete' => $quotation->isEditable(),
                'mark_sent' => $status === QuotationStatus::Draft,
                'email' => in_array($status, [QuotationStatus::Draft, QuotationStatus::Sent, QuotationStatus::Accepted], true),
                'revise' => ! in_array($status, [QuotationStatus::Draft, QuotationStatus::Revised], true) && ! $agency->trashed(),
                'accept' => in_array($status->value, ChangeQuotationStatus::TRANSITIONS['accepted'], true),
                'expire' => in_array($status->value, ChangeQuotationStatus::TRANSITIONS['expired'], true),
            ],
            'urls' => [
                'preview' => route('admin.quotations.preview', $quotation),
                'pdf' => route('admin.quotations.pdf', $quotation),
            ],
        ]);
    }

    public function edit(Quotation $quotation, AgencyPackageOptions $packages): Response|RedirectResponse
    {
        $agency = $this->authorizeRecord($quotation, self::PERMISSION);

        if (! $quotation->isEditable()) {
            return redirect()->route('admin.quotations.show', $quotation)
                ->with('error', "Quotation {$quotation->reference()} is {$quotation->status->label()} and can no longer be edited. Create a revision instead.");
        }

        $quotation->load(['items', 'lead:id,name,status']);

        $options = $packages->list($agency);

        // A draft may reference a package the agency has hidden since: keep it selectable.
        if ($quotation->travel_package_id && ! collect($options)->contains('id', $quotation->travel_package_id)) {
            $snapshot = data_get($quotation->snapshot, 'package');
            array_unshift($options, [
                'id' => $quotation->travel_package_id,
                'title' => ($snapshot['title'] ?? $quotation->package_title ?? 'Package').' (no longer on the website)',
                'destination' => $snapshot['destination'] ?? null, 'duration' => $snapshot['duration'] ?? null,
                'price' => $snapshot['list_price'] ?? null, 'currency' => $snapshot['currency'] ?? $quotation->currency, 'pricing_label' => null,
            ]);
        }

        return Inertia::render('Quotations/Form', [
            'mode' => 'edit',
            'quotation' => $this->detail($quotation),
            'lead' => $quotation->lead ? ['id' => $quotation->lead->id, 'name' => $quotation->lead->name, 'status' => $quotation->lead->status->value] : null,
            'agencies' => [['value' => $agency->id, 'label' => $agency->name]],
            'packages' => $options,
            'packageHint' => null,
            ...$this->formOptions(),
        ]);
    }

    public function update(SaveQuotationRequest $request, Quotation $quotation, SaveQuotation $save): RedirectResponse
    {
        try {
            $save->update($quotation, $request->payload());
        } catch (QuotationLocked $e) {
            return redirect()->route('admin.quotations.show', $quotation)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.quotations.show', $quotation)->with('success', "Quotation {$quotation->reference()} saved.");
    }

    /** Only drafts can be deleted (soft delete). Deleting a draft revision re-opens the version it replaced. */
    public function destroy(Quotation $quotation, AuditLogger $audit): RedirectResponse
    {
        $agency = $this->authorizeRecord($quotation, self::PERMISSION);

        if (! $quotation->isEditable()) {
            return back()->with('error', 'Only draft quotations can be deleted.');
        }

        $audit->withoutLogging(function () use ($quotation): void {
            $previous = $quotation->revision_of_id ? Quotation::query()->find($quotation->revision_of_id) : null;

            if ($previous && $previous->status === QuotationStatus::Revised) {
                $restore = QuotationStatus::tryFrom((string) data_get($quotation->snapshot, 'revision.previous_status')) ?? QuotationStatus::Sent;
                $previous->forceFill(['status' => $restore])->save();
            }

            $quotation->delete();
        });

        $audit->record('quotation.deleted', "Draft quotation {$quotation->reference()} deleted", $quotation, $agency);

        return redirect()->route('admin.quotations.index')->with('success', "Draft {$quotation->reference()} deleted.");
    }

    public function markSent(Request $request, Quotation $quotation, MarkQuotationSent $markSent): RedirectResponse
    {
        $this->authorizeRecord($quotation, self::PERMISSION);

        try {
            $markSent->handle($quotation, $request->user());
        } catch (QuotationLocked $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Quotation {$quotation->reference()} marked as sent.");
    }

    public function revise(Request $request, Quotation $quotation, ReviseQuotation $revise): RedirectResponse
    {
        $agency = $this->authorizeRecord($quotation, self::PERMISSION);
        abort_if($agency->trashed(), 404);

        try {
            $revision = $revise->handle($quotation, $request->user());
        } catch (QuotationLocked $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.quotations.edit', $revision)
            ->with('success', "Revision {$revision->reference()} created as a draft. {$quotation->reference()} is now marked as revised.");
    }

    /** Mark a quotation as accepted by the customer, or as expired. */
    public function status(Request $request, Quotation $quotation, ChangeQuotationStatus $change): RedirectResponse
    {
        $this->authorizeRecord($quotation, self::PERMISSION);

        $data = $request->validate(['status' => ['required', Rule::in(array_keys(ChangeQuotationStatus::TRANSITIONS))]]);

        try {
            $change->handle($quotation, QuotationStatus::from($data['status']), $request->user());
        } catch (QuotationLocked $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Quotation {$quotation->reference()} marked as {$quotation->status->label()}.");
    }

    /** Packages one agency sells (JSON, for the form's package picker). */
    public function packages(Request $request, AgencyPackageOptions $packages): JsonResponse
    {
        $agency = Agency::query()->findOrFail($request->integer('agency'));
        $this->authorizeAgency($agency, self::PERMISSION);

        return response()->json(['packages' => $packages->list($agency)]);
    }

    /** Form defaults taken from one of the agency's packages (JSON). */
    public function prefill(Request $request, AgencyPackageOptions $packages): JsonResponse
    {
        $agency = Agency::query()->findOrFail($request->integer('agency'));
        $this->authorizeAgency($agency, self::PERMISSION);

        $prefill = $packages->prefill($agency, $request->integer('package'));
        abort_if($prefill === null, 404, 'This package is not available for the selected agency.');

        return response()->json(['package' => $prefill]);
    }

    /** @return array<string, mixed> the editable fields of a quotation (form + detail page) */
    private function detail(Quotation $quotation): array
    {
        return [
            'id' => $quotation->id,
            'reference' => $quotation->reference(),
            'number' => $quotation->number,
            'version' => $quotation->version,
            'agency_id' => $quotation->agency_id,
            'lead_id' => $quotation->lead_id,
            'travel_package_id' => $quotation->travel_package_id,
            'customer_name' => $quotation->customer_name,
            'customer_email' => $quotation->customer_email,
            'customer_phone' => $quotation->customer_phone,
            'destination' => $quotation->destination,
            'package_title' => $quotation->package_title,
            'travel_start' => $quotation->travel_start?->toDateString(),
            'travel_end' => $quotation->travel_end?->toDateString(),
            'adults' => $quotation->adults,
            'children' => $quotation->children,
            'adult_price' => (float) $quotation->adult_price,
            'child_price' => (float) $quotation->child_price,
            'currency' => $quotation->currency,
            'hotels' => $quotation->hotels ?? [],
            'activities' => $quotation->activities ?? [],
            'transfers' => $quotation->transfers ?? [],
            'items' => $quotation->items->map(fn ($item) => [
                'description' => $item->description,
                'quantity' => (float) $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'total' => (float) $item->total,
            ])->all(),
            'tax_rate' => (float) $quotation->tax_rate,
            'discount_type' => $quotation->discount_type->value,
            'discount_value' => (float) $quotation->discount_value,
            'valid_until' => $quotation->valid_until?->toDateString(),
            'terms' => $quotation->terms,
            'notes' => $quotation->notes,
        ];
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'currencies' => Money::CURRENCIES,
            'discountTypes' => DiscountType::options(),
        ];
    }
}
