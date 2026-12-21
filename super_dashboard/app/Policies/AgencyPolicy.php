<?php

namespace App\Policies;

use App\Models\Agency;
use App\Models\User;

/**
 * Model policy for agencies (auto-discovered). Each ability requires BOTH the module permission
 * and access to that specific agency; Super Admins pass through Gate::before.
 * Controllers usually call AdminController::authorizeAgency(), which applies the same rule
 * for any permission slug.
 */
class AgencyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('agencies.view');
    }

    public function view(User $user, Agency $agency): bool
    {
        return $user->hasPermission('agencies.view') && $user->canAccessAgency($agency);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('agencies.create');
    }

    public function update(User $user, Agency $agency): bool
    {
        return $user->hasPermission('agencies.update') && $user->canAccessAgency($agency);
    }

    public function publish(User $user, Agency $agency): bool
    {
        return $user->hasPermission('agencies.publish') && $user->canAccessAgency($agency);
    }

    public function delete(User $user, Agency $agency): bool
    {
        return $user->hasPermission('agencies.delete') && $user->canAccessAgency($agency);
    }

    public function manageContent(User $user, Agency $agency): bool
    {
        return $user->hasPermission('content.manage') && $user->canAccessAgency($agency);
    }
}
