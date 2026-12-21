<?php

namespace App\Actions\Leads;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use App\Services\AuditLogger;

/** Moves a lead through the pipeline and writes the change to its history + the audit log. */
class ChangeLeadStatus
{
    public function __construct(private readonly AuditLogger $audit) {}

    /** @return bool false when the lead already had that status (nothing recorded) */
    public function handle(Lead $lead, LeadStatus $status, ?User $by = null, ?string $reason = null): bool
    {
        $from = $lead->status;

        if ($from === $status) {
            return false;
        }

        $lead->forceFill(['status' => $status])->save();

        $lead->recordActivity(
            'status_changed',
            "Status changed from {$from->label()} to {$status->label()}".($reason ? " ($reason)" : ''),
            ['from' => $from->value, 'to' => $status->value],
            $by,
        );

        $this->audit->record(
            'lead.status_changed',
            "Lead \"{$lead->name}\" moved from {$from->label()} to {$status->label()}",
            $lead,
            $lead->agency_id,
            ['status' => ['from' => $from->value, 'to' => $status->value]],
        );

        return true;
    }
}
