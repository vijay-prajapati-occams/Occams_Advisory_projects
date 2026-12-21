<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Support\Facades\Gate;

/**
 * Base class for dashboard controllers.
 *
 * Authorisation is always enforced here on the server; hidden buttons in the UI are a convenience only.
 */
abstract class AdminController extends Controller
{
    /** Global (non-tenant) permission check, e.g. $this->authorizePermission('catalog.manage'). */
    protected function authorizePermission(string $permission): void
    {
        Gate::authorize($permission);
    }

    /**
     * Tenant-level check: the user needs the module permission AND access to this agency.
     * Use for every action that reads or changes one agency's data.
     */
    protected function authorizeAgency(Agency $agency, string $permission): void
    {
        Gate::authorize('agency', [$agency, $permission]);
    }
}
