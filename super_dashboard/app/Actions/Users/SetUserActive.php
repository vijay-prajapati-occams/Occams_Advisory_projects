<?php

namespace App\Actions\Users;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Str;

/** Deactivates (the user is signed out on their next request and cannot sign in) or reactivates an account. */
class SetUserActive
{
    public function __construct(private readonly UserGuard $guard, private readonly AuditLogger $audit) {}

    public function handle(User $actor, User $target, bool $active): User
    {
        $this->guard->assertCanChange($actor, $target, $target->roleSlug(), $active);

        if ((bool) $target->is_active === $active) {
            return $target;
        }

        $target->forceFill(['is_active' => $active]);

        if (! $active) {
            $target->setRememberToken(Str::random(60));
        }

        $target->save();

        $this->audit->record($active ? 'user.reactivated' : 'user.deactivated', "User \"{$target->name}\" ".($active ? 'reactivated' : 'deactivated'), $target, null,
            ['is_active' => ['from' => ! $active, 'to' => $active]]);

        return $target;
    }
}
