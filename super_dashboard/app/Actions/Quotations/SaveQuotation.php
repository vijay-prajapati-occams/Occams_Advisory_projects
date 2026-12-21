<?php

namespace App\Actions\Quotations;

use App\Enums\QuotationStatus;
use App\Models\Agency;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Quotations\QuotationCalculator;
use App\Services\Quotations\QuotationNumberGenerator;
use App\Services\Quotations\QuotationSnapshot;
use App\Services\Quotations\QuotationTotals;
use Illuminate\Support\Facades\DB;

/**
 * Creates or updates a DRAFT quotation.
 *
 * The totals sent by the browser are ignored: prices are recalculated here by QuotationCalculator,
 * stored on the row, and frozen – together with the agency's branding and the package as sold –
 * in the snapshot that every later document is rendered from.
 */
class SaveQuotation
{
    public function __construct(
        private readonly QuotationCalculator $calculator,
        private readonly QuotationNumberGenerator $numbers,
        private readonly QuotationSnapshot $snapshots,
        private readonly AuditLogger $audit,
    ) {}

    /** @param array<string, mixed> $data validated form data (see SaveQuotationRequest::payload) */
    public function create(Agency $agency, array $data, ?User $by = null, ?Lead $lead = null): Quotation
    {
        if ($lead !== null && (int) $lead->agency_id !== (int) $agency->getKey()) {
            throw new \InvalidArgumentException('A quotation can only be linked to a lead of the same agency.');
        }

        $quotation = DB::transaction(fn () => $this->audit->withoutLogging(function () use ($agency, $data, $by, $lead): Quotation {
            $quotation = new Quotation([
                'lead_id' => $lead?->getKey(),
                'number' => $this->numbers->next($agency),
                'version' => 1,
                'status' => QuotationStatus::Draft,
                'created_by' => $by?->getKey(),
            ]);
            $quotation->agency_id = $agency->getKey();

            return $this->fill($quotation, $agency, $data);
        }));

        $this->audit->record(
            'quotation.created',
            "Quotation {$quotation->reference()} created for {$quotation->customer_name}",
            $quotation,
            $agency,
            ['total' => (float) $quotation->total, 'currency' => $quotation->currency],
        );

        $lead?->recordActivity(
            'quotation_created',
            "Quotation {$quotation->reference()} drafted",
            ['quotation_id' => $quotation->id, 'reference' => $quotation->reference(), 'total' => (float) $quotation->total, 'currency' => $quotation->currency],
            $by,
        );

        return $quotation;
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws QuotationLocked when the quotation is no longer a draft
     */
    public function update(Quotation $quotation, array $data): Quotation
    {
        if (! $quotation->isEditable()) {
            throw new QuotationLocked($quotation);
        }

        $agency = Agency::query()->withTrashed()->findOrFail($quotation->agency_id);
        $before = (float) $quotation->total;

        DB::transaction(fn () => $this->audit->withoutLogging(fn () => $this->fill($quotation, $agency, $data)));

        $this->audit->record(
            'quotation.updated',
            "Quotation {$quotation->reference()} updated",
            $quotation,
            $agency,
            ['total' => ['from' => $before, 'to' => (float) $quotation->total]],
        );

        return $quotation;
    }

    /** @param array<string, mixed> $data */
    public function fill(Quotation $quotation, Agency $agency, array $data): Quotation
    {
        $totals = $this->calculator->calculate($data);
        $currency = strtoupper((string) ($data['currency'] ?? $quotation->currency ?? 'USD'));
        $packageId = isset($data['travel_package_id']) ? (int) $data['travel_package_id'] : null;

        $quotation->fill([
            'travel_package_id' => $packageId,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'destination' => $data['destination'] ?? null,
            'package_title' => $data['package_title'] ?? null,
            'travel_start' => $data['travel_start'] ?? null,
            'travel_end' => $data['travel_end'] ?? null,
            'currency' => $currency,
            'hotels' => $data['hotels'] ?? [],
            'activities' => $data['activities'] ?? [],
            'transfers' => $data['transfers'] ?? [],
            'valid_until' => $data['valid_until'] ?? null,
            'terms' => $data['terms'] ?? null,
            'notes' => $data['notes'] ?? null,
            ...self::priceColumns($totals),
            'snapshot' => [
                ...$this->snapshots->build($agency, $packageId, $totals, $currency),
                ...array_filter(['revision' => data_get($quotation->snapshot, 'revision')]),
            ],
        ])->save();

        $quotation->items()->delete();
        $quotation->items()->createMany(array_map(fn (array $item, int $index) => [
            'type' => 'extra',
            'description' => $item['description'],
            'quantity' => $item['quantity'],
            'unit_price' => $item['unit_price'],
            'total' => $item['total'],
            'sort_order' => $index,
        ], $totals->items, array_keys($totals->items)));

        return $quotation->unsetRelation('items');
    }

    /**
     * The calculator's result mapped onto the quotation's stored columns.
     *
     * @return array<string, mixed>
     */
    public static function priceColumns(QuotationTotals $totals): array
    {
        return [
            'adults' => $totals->adults,
            'children' => $totals->children,
            'adult_price' => $totals->adultPrice,
            'child_price' => $totals->childPrice,
            'tax_rate' => $totals->taxRate,
            'discount_type' => $totals->discountType,
            'discount_value' => $totals->discountValue,
            'subtotal' => $totals->subtotal,
            'discount_amount' => $totals->discountAmount,
            'tax_amount' => $totals->taxAmount,
            'total' => $totals->total,
        ];
    }
}
