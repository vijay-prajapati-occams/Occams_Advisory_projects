<?php

namespace App\Actions\Quotations;

use App\Enums\QuotationStatus;
use App\Models\Agency;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Quotations\QuotationCalculator;
use App\Services\Quotations\QuotationNumberGenerator;
use App\Services\Quotations\QuotationSnapshot;
use Illuminate\Support\Facades\DB;

/**
 * Creates the next version of a quotation as a new DRAFT (same number, version + 1, linked through
 * revision_of_id) and marks the original as Revised. The original row – including its snapshot – is
 * left untouched, so the document the customer already received can always be reproduced.
 */
class ReviseQuotation
{
    public function __construct(
        private readonly QuotationNumberGenerator $numbers,
        private readonly QuotationCalculator $calculator,
        private readonly QuotationSnapshot $snapshots,
        private readonly AuditLogger $audit,
    ) {}

    /** @throws QuotationLocked when the quotation is still a draft or already has a newer version */
    public function handle(Quotation $quotation, ?User $by = null): Quotation
    {
        if ($quotation->status === QuotationStatus::Draft) {
            throw new QuotationLocked($quotation, 'This quotation is still a draft – edit it directly instead of revising it.');
        }

        if ($quotation->status === QuotationStatus::Revised) {
            throw new QuotationLocked($quotation, "Quotation {$quotation->reference()} already has a newer version.");
        }

        $agency = Agency::query()->withTrashed()->findOrFail($quotation->agency_id);
        $quotation->loadMissing('items');

        $revision = DB::transaction(fn () => $this->audit->withoutLogging(function () use ($quotation, $agency, $by): Quotation {
            $version = $this->numbers->nextVersion($agency, $quotation->number);

            $totals = $this->calculator->calculate([
                'adults' => $quotation->adults,
                'children' => $quotation->children,
                'adult_price' => $quotation->adult_price,
                'child_price' => $quotation->child_price,
                'items' => $quotation->items->map->only(['description', 'quantity', 'unit_price'])->all(),
                'tax_rate' => $quotation->tax_rate,
                'discount_type' => $quotation->discount_type,
                'discount_value' => $quotation->discount_value,
            ]);

            // Prices are carried over from the quotation itself (not re-read from the package);
            // branding and contact details are captured again because this is a new document.
            $revision = $quotation->replicate(['pdf_path', 'sent_at', 'snapshot', 'status', 'version', 'revision_of_id', 'created_by']);
            $revision->forceFill([
                'version' => $version,
                'status' => QuotationStatus::Draft,
                'revision_of_id' => $quotation->getKey(),
                'created_by' => $by?->getKey(),
                ...SaveQuotation::priceColumns($totals),
                'snapshot' => [
                    ...$this->snapshots->build($agency, $quotation->travel_package_id, $totals, $quotation->currency),
                    // Lets a discarded draft revision put the original back exactly as it was.
                    'revision' => ['of_id' => $quotation->getKey(), 'of_reference' => $quotation->reference(), 'previous_status' => $quotation->status->value],
                ],
            ])->save();

            $revision->items()->createMany($quotation->items->map(fn ($item) => $item->only(['type', 'description', 'quantity', 'unit_price', 'total', 'sort_order']))->all());

            $quotation->forceFill(['status' => QuotationStatus::Revised])->save();

            return $revision;
        }));

        $this->audit->record(
            'quotation.revised',
            "Quotation {$quotation->reference()} revised as {$revision->reference()}",
            $revision,
            $agency,
            ['revision_of_id' => $quotation->getKey(), 'version' => $revision->version],
        );

        return $revision;
    }
}
