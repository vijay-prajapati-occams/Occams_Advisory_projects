<?php

namespace App\Actions\Users;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Soft-deletes a dashboard user. The record stays (audit entries keep their author) but can no longer
 * sign in, loses its agency assignments, and its e-mail address is released so it can be used again.
 */
class DeleteAdminUser
{
    public function __construct(private readonly UserGuard $guard, private readonly AuditLogger $audit) {}

    public function handle(User $actor, User $target): void
    {
        $this->guard->assertCanDelete($actor, $target);

        $email = $target->email;

        DB::transaction(function () use ($target, $email): void {
            $target->agencies()->sync([]);
            $target->permissions()->sync([]);

            [$local, $domain] = array_pad(explode('@', $email, 2), 2, 'deleted.invalid');

            $target->forceFill([
                'email' => Str::limit($local, 150, '').'+deleted'.$target->getKey().'@'.$domain,
                'is_active' => false,
                'remember_token' => null,
            ])->save();

            $target->delete();
            $target->flushAccessCache();
        });

        $this->audit->record('user.deleted', "User \"{$target->name}\" ($email) deleted", $target);
    }
}
