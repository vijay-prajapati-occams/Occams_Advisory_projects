<?php

namespace App\Actions\Quotations;

use App\Enums\QuotationStatus;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuditLogger;

/** Closes the loop on a sent quotation: the customer accepted it, or it expired. */
class ChangeQuotationStatus
{
    /** Allowed outcome => statuses it may be reached from. */
    public const array TRANSITIONS = [
        'accepted' => ['sent', 'expired'],
        'expired' => ['draft', 'sent'],
    ];

    public function __construct(private readonly AuditLogger $audit) {}

    /** @throws QuotationLocked when the transition is not allowed */
    public function handle(Quotation $quotation, QuotationStatus $status, ?User $by = null): Quotation
    {
        $from = $quotation->status;

        if (! in_array($from->value, self::TRANSITIONS[$status->value] ?? [], true)) {
            throw new QuotationLocked($quotation, "A {$from->label()} quotation cannot be marked as {$status->label()}.");
        }

        $this->audit->withoutLogging(fn () => $quotation->forceFill(['status' => $status])->save());

        $this->audit->record(
            'quotation.'.$status->value,
            "Quotation {$quotation->reference()} marked as {$status->label()}",
            $quotation,
            $quotation->agency_id,
            ['status' => ['from' => $from->value, 'to' => $status->value]],
        );

        if ($quotation->lead_id && ($lead = Lead::query()->find($quotation->lead_id))) {
            $lead->recordActivity(
                'quotation_'.$status->value,
                "Quotation {$quotation->reference()} marked as {$status->label()}",
                ['quotation_id' => $quotation->id, 'reference' => $quotation->reference()],
                $by,
            );
        }

        return $quotation;
    }
}
