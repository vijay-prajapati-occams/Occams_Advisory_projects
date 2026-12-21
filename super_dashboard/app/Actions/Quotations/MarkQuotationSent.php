<?php

namespace App\Actions\Quotations;

use App\Actions\Leads\ChangeLeadStatus;
use App\Enums\LeadStatus;
use App\Enums\QuotationStatus;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

/**
 * Marks a quotation as sent to the customer (manually, or as part of e-mailing it): stamps sent_at,
 * moves the linked lead to "Quotation sent" and records the event in the lead's history.
 */
class MarkQuotationSent
{
    public function __construct(private readonly ChangeLeadStatus $changeLeadStatus, private readonly AuditLogger $audit) {}

    /**
     * @param  string  $channel  "manual" or "email"
     *
     * @throws QuotationLocked when the quotation was superseded or has expired
     */
    public function handle(Quotation $quotation, ?User $by = null, string $channel = 'manual'): Quotation
    {
        if (in_array($quotation->status, [QuotationStatus::Revised, QuotationStatus::Expired], true)) {
            throw new QuotationLocked($quotation, "Quotation {$quotation->reference()} is {$quotation->status->label()} and cannot be sent. Create a revision instead.");
        }

        $first = $quotation->status === QuotationStatus::Draft;

        if (! $first && $channel === 'manual') {
            return $quotation; // already sent – nothing to record
        }

        DB::transaction(function () use ($quotation, $by, $channel, $first): void {
            if ($first) {
                $this->audit->withoutLogging(fn () => $quotation->forceFill([
                    'status' => QuotationStatus::Sent,
                    'sent_at' => now(),
                ])->save());
            }

            $this->audit->record(
                $channel === 'email' ? 'quotation.emailed' : 'quotation.sent',
                $channel === 'email'
                    ? "Quotation {$quotation->reference()} e-mailed to {$quotation->customer_email}"
                    : "Quotation {$quotation->reference()} marked as sent",
                $quotation,
                $quotation->agency_id,
            );

            $lead = $quotation->lead_id ? Lead::query()->find($quotation->lead_id) : null;

            if ($lead === null) {
                return;
            }

            $lead->recordActivity(
                'quotation_sent',
                $channel === 'email'
                    ? "Quotation {$quotation->reference()} e-mailed to {$quotation->customer_email}"
                    : "Quotation {$quotation->reference()} marked as sent",
                [
                    'quotation_id' => $quotation->id, 'reference' => $quotation->reference(), 'channel' => $channel,
                    'total' => (float) $quotation->total, 'currency' => $quotation->currency,
                ],
                $by,
            );

            // Only the first send moves the pipeline, and a won or closed lead is never pulled back into it.
            if ($first && ! in_array($lead->status, [LeadStatus::Converted, LeadStatus::Closed], true)) {
                $this->changeLeadStatus->handle($lead, LeadStatus::QuotationSent, $by);
            }
        });

        return $quotation;
    }
}
