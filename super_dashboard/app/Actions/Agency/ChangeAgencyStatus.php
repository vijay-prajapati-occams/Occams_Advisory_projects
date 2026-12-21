<?php

namespace App\Actions\Agency;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Services\AuditLogger;

/**
 * Website status control: Draft · Preview · Published · Suspended · Archived.
 */
class ChangeAgencyStatus
{
    public function __construct(
        private readonly PublishAgency $publish,
        private readonly AuditLogger $audit,
    ) {}

    public function handle(Agency $agency, AgencyStatus $status): Agency
    {
        $from = $agency->status;

        if ($from === $status) {
            return $agency;
        }

        $this->audit->withoutLogging(function () use ($agency, $status): void {
            if ($status === AgencyStatus::Published) {
                $this->publish->handle($agency); // validates routing before going live

                return;
            }

            $agency->forceFill([
                'status' => $status,
                'suspended_at' => $status === AgencyStatus::Suspended ? now() : null,
            ])->save();

            $agency->touchContent();
        });

        $this->audit->record(
            'agency.status_changed',
            "Website \"{$agency->name}\" changed from {$from->label()} to {$status->label()}",
            $agency,
            $agency,
            ['status' => ['from' => $from->value, 'to' => $status->value]],
        );

        return $agency;
    }
}
