<?php

namespace App\Actions\Users;

use App\Enums\RoleSlug;
use App\Models\User;

/**
 * The safety rules of the Admin Users module, enforced on the server for every change:
 *
 *  - nobody can deactivate, demote or delete their own account
 *  - the last active Super Admin can never be demoted, deactivated or deleted
 *  - only Super Admins may grant the Super Admin role, or change a Super Admin's account at all
 */
class UserGuard
{
    /** May $actor change $target's account in any way? */
    public function assertCanManage(User $actor, User $target): void
    {
        if ($target->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            throw new UserRuleException('Only Super Admins can change a Super Admin account.');
        }
    }

    public function assertCanAssignRole(User $actor, RoleSlug $role): void
    {
        if ($role === RoleSlug::SuperAdmin && ! $actor->isSuperAdmin()) {
            throw new UserRuleException('Only Super Admins can grant the Super Admin role.');
        }
    }

    /** Checks a role / active-state change before it is saved. */
    public function assertCanChange(User $actor, User $target, RoleSlug $role, bool $active): void
    {
        $this->assertCanManage($actor, $target);
        $this->assertCanAssignRole($actor, $role);

        $demoting = $target->isSuperAdmin() && $role !== RoleSlug::SuperAdmin;
        $deactivating = $target->is_active && ! $active;

        if ($actor->is($target)) {
            if ($demoting || ($role !== $target->roleSlug())) {
                throw new UserRuleException('You cannot change your own role.');
            }

            if ($deactivating) {
                throw new UserRuleException('You cannot deactivate your own account.');
            }
        }

        if (($demoting || $deactivating) && $this->isLastActiveSuperAdmin($target)) {
            throw new UserRuleException($demoting
                ? 'This is the last active Super Admin. Promote another user before changing this role.'
                : 'This is the last active Super Admin and cannot be deactivated.');
        }
    }

    public function assertCanDelete(User $actor, User $target): void
    {
        $this->assertCanManage($actor, $target);

        if ($actor->is($target)) {
            throw new UserRuleException('You cannot delete your own account.');
        }

        if ($this->isLastActiveSuperAdmin($target)) {
            throw new UserRuleException('This is the last active Super Admin and cannot be deleted.');
        }
    }

    /** True when $user is an active Super Admin and no other active Super Admin exists. */
    public function isLastActiveSuperAdmin(User $user): bool
    {
        if (! $user->isSuperAdmin() || ! $user->is_active) {
            return false;
        }

        return ! User::query()->superAdmins()->active()->whereKeyNot($user->getKey())->exists();
    }
}
