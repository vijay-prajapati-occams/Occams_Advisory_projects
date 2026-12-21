<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Actions\Users\DeleteAdminUser;
use App\Actions\Users\SaveAdminUser;
use App\Actions\Users\SetUserActive;
use App\Actions\Users\UserGuard;
use App\Actions\Users\UserRuleException;
use App\Enums\RoleSlug;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Platform\SaveUserRequest;
use App\Models\Agency;
use App\Models\User;
use App\Support\Admin\TableQuery;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Admin Users: who can sign in, with which role, for which agencies and with which extra permissions. */
class UserController extends AdminController
{
    public function index(Request $request, UserGuard $guard): Response
    {
        $this->authorizePermission('users.manage');

        $actor = $request->user();
        $role = $request->query('role');
        $status = $request->query('status');

        $query = User::query()
            ->with(['roles:id,slug,name', 'agencies:id,name'])
            ->withCount(['agencies', 'permissions'])
            ->search($request->query('search'))
            ->when($role === RoleSlug::SuperAdmin->value, fn ($q) => $q->superAdmins())
            ->when($role === RoleSlug::Admin->value, fn ($q) => $q->whereDoesntHave('roles', fn ($r) => $r->where('slug', RoleSlug::SuperAdmin->value)))
            ->when($status === 'active', fn ($q) => $q->where('users.is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('users.is_active', false));

        $users = TableQuery::for($query, $request)
            ->sortable(['name', 'email', 'is_active', 'last_login_at', 'created_at', 'agencies_count'], default: 'name')
            ->paginate()
            ->through(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'job_title' => $user->job_title,
                'role' => $user->roleSlug()->value,
                'role_label' => $user->roleSlug()->label(),
                'is_active' => (bool) $user->is_active,
                'is_self' => $user->is($actor),
                'agencies' => $user->agencies->pluck('name')->take(3)->values(),
                'agencies_count' => (int) $user->agencies_count,
                'extra_permissions' => (int) $user->permissions_count,
                'last_login_at' => $user->last_login_at?->toIso8601String(),
                'created_at' => $user->created_at?->toIso8601String(),
                // Cosmetic only – the same rules are enforced again by UserGuard on every request.
                'can_manage' => $actor->isSuperAdmin() || ! $user->isSuperAdmin(),
                'is_last_super_admin' => $guard->isLastActiveSuperAdmin($user),
            ]);

        return Inertia::render('Users/Index', [
            'users' => $users,
            'filters' => TableQuery::filters($request, ['search', 'role', 'status']),
            'roles' => RoleSlug::options(),
            'counts' => [
                'total' => User::query()->count(),
                'active' => User::query()->active()->count(),
                'super_admins' => User::query()->superAdmins()->count(),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorizePermission('users.manage');

        return Inertia::render('Users/Form', [
            'user' => null,
            ...$this->formOptions($request->user()),
        ]);
    }

    public function store(SaveUserRequest $request, SaveAdminUser $save): RedirectResponse
    {
        try {
            $user = $save->handle($request->user(), null, $request->validated());
        } catch (UserRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', "{$user->name} can now sign in as {$user->roleSlug()->label()}.");
    }

    public function edit(Request $request, User $user, UserGuard $guard): Response
    {
        $this->authorizePermission('users.manage');

        $actor = $request->user();

        try {
            $guard->assertCanManage($actor, $user);
        } catch (UserRuleException $e) {
            abort(403, $e->getMessage());
        }

        return Inertia::render('Users/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'job_title' => $user->job_title,
                'role' => $user->roleSlug()->value,
                'is_active' => (bool) $user->is_active,
                'agency_ids' => $user->agencies()->pluck('agencies.id')->map(fn ($id) => (int) $id)->values(),
                'permissions' => $user->directPermissionSlugs(),
                'is_self' => $user->is($actor),
                'is_last_super_admin' => $guard->isLastActiveSuperAdmin($user),
                'last_login_at' => $user->last_login_at?->toIso8601String(),
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            ...$this->formOptions($actor),
        ]);
    }

    public function update(SaveUserRequest $request, User $user, SaveAdminUser $save): RedirectResponse
    {
        try {
            $save->handle($request->user(), $user, $request->validated());
        } catch (UserRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', "{$user->name} was updated.");
    }

    /** Deactivate / reactivate. */
    public function status(Request $request, User $user, SetUserActive $setActive): RedirectResponse
    {
        $this->authorizePermission('users.manage');

        $data = $request->validate(['is_active' => ['required', 'boolean']]);

        try {
            $setActive->handle($request->user(), $user, (bool) $data['is_active']);
        } catch (UserRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $data['is_active']
            ? "{$user->name} can sign in again."
            : "{$user->name} was deactivated and can no longer sign in.");
    }

    public function destroy(Request $request, User $user, DeleteAdminUser $delete): RedirectResponse
    {
        $this->authorizePermission('users.manage');

        try {
            $delete->handle($request->user(), $user);
        } catch (UserRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', "{$user->name} was deleted.");
    }

    /**
     * Options for the create / edit form. A restricted admin is only offered what they may hand out.
     *
     * @return array<string, mixed>
     */
    private function formOptions(User $actor): array
    {
        $grantable = $actor->isSuperAdmin() ? Permissions::slugs() : $actor->permissionSlugs();

        return [
            'roles' => collect(RoleSlug::cases())
                ->filter(fn (RoleSlug $role) => $role !== RoleSlug::SuperAdmin || $actor->isSuperAdmin())
                ->map(fn (RoleSlug $role) => [
                    'value' => $role->value,
                    'label' => $role->label(),
                    'description' => $role === RoleSlug::SuperAdmin
                        ? 'Complete access to every agency, the master catalogue and all platform settings.'
                        : 'Works only on assigned agencies, with the role defaults plus any extra permissions you grant.',
                ])->values(),
            'agencies' => Agency::query()->accessibleBy($actor)->orderBy('name')->get(['id', 'name', 'status'])
                ->map(fn (Agency $agency) => ['id' => $agency->id, 'name' => $agency->name, 'status' => $agency->status->value]),
            'permissionGroups' => collect(Permissions::MAP)->map(fn (array $permissions, string $group) => [
                'group' => $group,
                'permissions' => collect($permissions)->map(fn (string $label, string $slug) => [
                    'slug' => $slug,
                    'label' => $label,
                    'grantable' => in_array($slug, $grantable, true),
                ])->values(),
            ])->values(),
            'inherited' => SaveAdminUser::adminDefaults(),
            'passwordHint' => app()->isProduction()
                ? 'At least 10 characters with upper- and lower-case letters and a number.'
                : 'At least 8 characters.',
        ];
    }
}
