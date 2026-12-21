<?php

namespace App\Actions\Users;

use App\Enums\RoleSlug;
use App\Models\Agency;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use App\Support\Permissions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Creates or updates a dashboard user: profile, role, assigned agencies, extra permissions,
 * active state and (optionally) a new password.
 */
class SaveAdminUser
{
    public function __construct(private readonly UserGuard $guard, private readonly AuditLogger $audit) {}

    /**
     * @param  array{name: string, email: string, job_title?: ?string, role: string, is_active?: bool, password?: ?string,
     *               agency_ids?: list<int>, permissions?: list<string>}  $data
     */
    public function handle(User $actor, ?User $target, array $data): User
    {
        $creating = $target === null;
        $target ??= new User;

        $role = RoleSlug::from($data['role']);
        $active = (bool) ($data['is_active'] ?? true);

        $creating
            ? $this->guard->assertCanAssignRole($actor, $role)
            : $this->guard->assertCanChange($actor, $target, $role, $active);

        $before = $creating ? [] : $this->snapshot($target);

        DB::transaction(function () use ($actor, $target, $data, $role, $active, $creating): void {
            $target->fill([
                'name' => trim(strip_tags($data['name'])),
                'email' => mb_strtolower(trim($data['email'])),
                'job_title' => filled($data['job_title'] ?? null) ? trim(strip_tags((string) $data['job_title'])) : null,
                'is_active' => $active,
            ]);

            if (filled($data['password'] ?? null)) {
                $target->password = $data['password'];           // hashed by the model cast
                $target->setRememberToken(Str::random(60));       // signs out "remember me" sessions
            }

            if ($creating) {
                $target->email_verified_at = now();
            }

            $target->save();

            // Nobody changes their own role (the guard rejects it), so their role rows are left untouched.
            if (! $actor->is($target)) {
                $target->roles()->sync([Role::query()->where('slug', $role->value)->valueOrFail('id')]);
            }

            if ($role === RoleSlug::SuperAdmin) {
                // Super Admins already have everything; individual grants would only be misleading.
                $target->agencies()->sync([]);
                $target->permissions()->sync([]);
            } elseif (! ($actor->is($target) && ! $actor->isSuperAdmin())) {
                // A restricted admin can never widen their own access through this screen.
                $target->agencies()->sync($this->agencyIds($actor, $target, $data['agency_ids'] ?? []));
                $target->permissions()->sync($this->permissionIds($actor, $target, $data['permissions'] ?? []));
            }

            $target->flushAccessCache();
        });

        $target->refresh();
        $after = $this->snapshot($target);

        if ($creating) {
            $this->audit->record('user.created', "User \"{$target->name}\" ({$target->email}) created as {$role->label()}", $target, null, [
                'role' => ['from' => null, 'to' => $role->value],
            ]);
        } else {
            $changes = $this->diff($before, $after);

            if (filled($data['password'] ?? null)) {
                $changes['password'] = ['from' => '[redacted]', 'to' => '[redacted]'];
            }

            if ($changes !== []) {
                $this->audit->record('user.updated', "User \"{$target->name}\" updated", $target, null, $changes);
            }
        }

        return $target;
    }

    /**
     * Agencies to assign. A restricted admin can only hand out agencies they can access themselves;
     * assignments outside their reach are left exactly as they were.
     *
     * @param  list<int>  $requested
     * @return list<int>
     */
    private function agencyIds(User $actor, User $target, array $requested): array
    {
        $requested = array_values(array_unique(array_map('intval', $requested)));
        $valid = Agency::query()->whereIn('id', $requested)->pluck('id')->map(fn ($id) => (int) $id)->all();

        if ($actor->isSuperAdmin()) {
            return $valid;
        }

        $reach = $actor->accessibleAgencyIds();
        $existing = $target->exists ? $target->agencies()->pluck('agencies.id')->map(fn ($id) => (int) $id)->all() : [];

        if (array_diff($valid, $reach) !== []) {
            throw new UserRuleException('You can only assign agencies you have access to yourself.');
        }

        return array_values(array_unique([...$valid, ...array_diff($existing, $reach)]));
    }

    /**
     * Extra permissions to grant directly. Role defaults are inherited and never stored per user.
     *
     * @param  list<string>  $requested
     * @return list<int>
     */
    private function permissionIds(User $actor, User $target, array $requested): array
    {
        $inherited = self::adminDefaults();
        $requested = array_values(array_diff(array_unique(array_filter($requested, Permissions::exists(...))), $inherited));

        if (! $actor->isSuperAdmin()) {
            $reach = $actor->permissionSlugs();

            if (array_diff($requested, $reach) !== []) {
                throw new UserRuleException('You can only grant permissions you hold yourself.');
            }

            $existing = $target->exists ? $target->directPermissionSlugs() : [];
            $requested = array_values(array_unique([...$requested, ...array_diff($existing, $reach)]));
        }

        return Permission::query()->whereIn('slug', $requested)->pluck('id')->all();
    }

    /** Permissions every Admin inherits from the role. @return list<string> */
    public static function adminDefaults(): array
    {
        $role = Role::query()->where('slug', RoleSlug::Admin->value)->with('permissions:id,slug')->first();

        return $role ? $role->permissions->pluck('slug')->values()->all() : Permissions::ADMIN_DEFAULTS;
    }

    /** @return array<string, mixed> */
    private function snapshot(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'job_title' => $user->job_title,
            'is_active' => (bool) $user->is_active,
            'role' => $user->roleSlug()->value,
            'agencies' => $user->agencies()->orderBy('name')->pluck('name')->implode(', ') ?: null,
            'permissions' => collect($user->directPermissionSlugs())->sort()->implode(', ') ?: null,
        ];
    }

    /** @return array<string, array{from: mixed, to: mixed}> */
    private function diff(array $before, array $after): array
    {
        $changes = [];

        foreach ($after as $key => $value) {
            if (($before[$key] ?? null) !== $value) {
                $changes[$key] = ['from' => $before[$key] ?? null, 'to' => $value];
            }
        }

        return $changes;
    }
}
