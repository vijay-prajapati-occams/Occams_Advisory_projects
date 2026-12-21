<?php

namespace App\Actions\Leads;

use App\Enums\RoleSlug;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Who a lead may be assigned to: active Super Admins, plus active admins who are assigned to the
 * lead's agency AND hold "leads.manage" (directly or through a role). Nobody else is ever offered
 * in a picker or accepted by the server.
 */
final class AssignableUsers
{
    public const string PERMISSION = 'leads.manage';

    /** @return Collection<int, User> */
    public function forAgency(Agency|int $agency): Collection
    {
        return $this->query([$agency instanceof Agency ? $agency->getKey() : $agency])->orderBy('name')->get();
    }

    public function canBeAssigned(User $user, Agency|int $agency): bool
    {
        return $this->query([$agency instanceof Agency ? $agency->getKey() : $agency])->whereKey($user->getKey())->exists();
    }

    /**
     * Everyone who could be assigned to a lead of at least one agency the viewer can see
     * (assignee filter + bulk-assign picker on the lead list).
     *
     * @return Collection<int, User>
     */
    public function visibleTo(User $viewer): Collection
    {
        return $this->query($viewer->isSuperAdmin() ? null : $viewer->accessibleAgencyIds())->orderBy('name')->get();
    }

    /**
     * @param  list<int>|null  $agencyIds  null = any agency
     * @return Builder<User>
     */
    private function query(?array $agencyIds): Builder
    {
        return User::query()
            ->where('is_active', true)
            ->where(function (Builder $q) use ($agencyIds): void {
                $q->whereHas('roles', fn (Builder $r) => $r->where('slug', RoleSlug::SuperAdmin->value))
                    ->orWhere(function (Builder $restricted) use ($agencyIds): void {
                        $restricted
                            ->where(function (Builder $p): void {
                                $p->whereHas('permissions', fn (Builder $x) => $x->where('slug', self::PERMISSION))
                                    ->orWhereHas('roles.permissions', fn (Builder $x) => $x->where('slug', self::PERMISSION));
                            })
                            ->whereHas('agencies', function (Builder $a) use ($agencyIds): void {
                                if ($agencyIds !== null) {
                                    $a->whereIn('agencies.id', $agencyIds);
                                }
                            });
                    });
            });
    }
}
