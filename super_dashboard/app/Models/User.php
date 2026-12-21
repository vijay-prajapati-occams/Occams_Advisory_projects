<?php

namespace App\Models;

use App\Enums\RoleSlug;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'password', 'job_title', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    /** @var list<string>|null */
    private ?array $permissionCache = null;

    /** @var list<int>|null */
    private ?array $agencyIdCache = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    /** Agencies a restricted admin has been assigned to. */
    public function agencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class);
    }

    /** The user's dashboard role. Anyone who is not a Super Admin is treated as a restricted Admin. */
    public function roleSlug(): RoleSlug
    {
        return $this->isSuperAdmin() ? RoleSlug::SuperAdmin : RoleSlug::Admin;
    }

    /** Permissions granted to this user individually (on top of the role defaults). @return list<string> */
    public function directPermissionSlugs(): array
    {
        return $this->permissions()->pluck('slug')->values()->all();
    }

    public function scopeSuperAdmins(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->whereHas('roles', fn ($q) => $q->where('slug', RoleSlug::SuperAdmin->value));
    }

    public function scopeActive(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->where('users.is_active', true);
    }

    /** Case-insensitive match on name, e-mail or job title. */
    public function scopeSearch(\Illuminate\Database\Eloquent\Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = \App\Support\Admin\TableQuery::like($term);

        $query->where(function ($q) use ($like): void {
            $q->whereRaw('lower(users.name) like ?', [$like])
                ->orWhereRaw('lower(users.email) like ?', [$like])
                ->orWhereRaw("lower(coalesce(users.job_title, '')) like ?", [$like]);
        });
    }

    public function hasRole(RoleSlug $role): bool
    {
        return $this->roles->contains('slug', $role->value);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(RoleSlug::SuperAdmin);
    }

    /** @return list<string> */
    public function permissionSlugs(): array
    {
        if ($this->permissionCache !== null) {
            return $this->permissionCache;
        }

        $viaRoles = $this->roles()->with('permissions:id,slug')->get()
            ->flatMap(fn (Role $role) => $role->permissions->pluck('slug'));

        return $this->permissionCache = $viaRoles
            ->merge($this->permissions()->pluck('slug'))
            ->unique()->values()->all();
    }

    public function hasPermission(string $slug): bool
    {
        return $this->isSuperAdmin() || in_array($slug, $this->permissionSlugs(), true);
    }

    /** @return list<int> */
    public function accessibleAgencyIds(): array
    {
        return $this->agencyIdCache ??= $this->agencies()->pluck('agencies.id')->map(fn ($id) => (int) $id)->all();
    }

    public function canAccessAgency(Agency|int $agency): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($agency instanceof Agency ? $agency->getKey() : $agency, $this->accessibleAgencyIds(), true);
    }

    public function flushAccessCache(): void
    {
        $this->permissionCache = null;
        $this->agencyIdCache = null;
        $this->unsetRelation('roles');
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
    }
}
