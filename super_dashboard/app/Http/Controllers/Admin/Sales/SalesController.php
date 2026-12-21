<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Shared plumbing for the sales modules (inquiries, leads, quotations).
 *
 * Tenant rule: lists are restricted with ->visibleTo($user); every action on ONE record goes
 * through authorizeRecord(), which checks the module permission against that record's agency.
 */
abstract class SalesController extends AdminController
{
    /**
     * Authorise an action on a tenant-owned record via its agency. Returns the agency.
     * Records of a deleted agency stay reachable for the people who had access to it.
     */
    protected function authorizeRecord(Model $record, string $permission): Agency
    {
        $agency = Agency::query()->withTrashed()->find($record->getAttribute('agency_id'));

        abort_if($agency === null, 404);

        $this->authorizeAgency($agency, $permission);

        return $agency;
    }

    /**
     * Agencies the user may filter by / create records for.
     *
     * @return Collection<int, array{value: int, label: string}>
     */
    protected function agencyOptions(User $user): Collection
    {
        return Agency::query()->accessibleBy($user)->orderBy('name')->get(['id', 'name'])
            ->map(fn (Agency $agency) => ['value' => $agency->id, 'label' => $agency->name]);
    }
}
