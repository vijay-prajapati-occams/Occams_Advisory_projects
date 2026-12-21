<?php

namespace App\Actions\Leads;

use App\Models\Lead;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Validation\ValidationException;

/** Assigns a lead to an admin (or clears the assignment) and records it in the lead history. */
class AssignLead
{
    public function __construct(private readonly AssignableUsers $assignable, private readonly AuditLogger $audit) {}

    /**
     * @return bool false when nothing changed
     *
     * @throws ValidationException when the user may not work on this lead's agency
     */
    public function handle(Lead $lead, ?User $assignee, ?User $by = null): bool
    {
        if ($assignee !== null && ! $this->assignable->canBeAssigned($assignee, $lead->agency_id)) {
            throw ValidationException::withMessages([
                'assigned_to' => 'This user cannot be assigned: they need access to the agency and permission to manage leads.',
            ]);
        }

        $previousId = $lead->assigned_to;

        if ($previousId === $assignee?->getKey()) {
            return false;
        }

        $previous = $previousId ? User::query()->withTrashed()->find($previousId) : null;

        $lead->forceFill(['assigned_to' => $assignee?->getKey()])->save();
        $lead->setRelation('assignee', $assignee);

        $lead->recordActivity(
            'assigned',
            $assignee ? "Assigned to {$assignee->name}" : 'Assignment removed'.($previous ? " (was {$previous->name})" : ''),
            ['from' => $previousId, 'to' => $assignee?->getKey(), 'to_name' => $assignee?->name],
            $by,
        );

        $this->audit->record(
            'lead.assigned',
            $assignee ? "Lead \"{$lead->name}\" assigned to {$assignee->name}" : "Lead \"{$lead->name}\" unassigned",
            $lead,
            $lead->agency_id,
            ['assigned_to' => ['from' => $previousId, 'to' => $assignee?->getKey()]],
        );

        return true;
    }
}
