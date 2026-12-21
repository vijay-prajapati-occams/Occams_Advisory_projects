<?php

use App\Actions\Users\UserGuard;
use App\Actions\Users\UserRuleException;
use App\Enums\RoleSlug;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function userPayload(array $overrides = []): array
{
    return [
        'name' => 'Nadia Rahman', 'email' => 'nadia@example.com', 'job_title' => 'Content editor', 'role' => 'admin',
        'is_active' => true, 'password' => 'correct-horse-battery', 'agency_ids' => [], 'permissions' => [], ...$overrides,
    ];
}

it('creates an admin with assigned agencies and extra permissions', function () {
    $owner = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);

    $this->actingAs($owner)->get(adminUrl('users/create'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Users/Form')->where('user', null)->has('roles', 2)->has('agencies', 2)->has('permissionGroups', 5)
            ->where('inherited', fn ($inherited) => collect($inherited)->contains('media.manage') && ! collect($inherited)->contains('users.manage')));

    $this->actingAs($owner)->post(adminUrl('users'), userPayload([
        'email' => '  Nadia@Example.com ', 'agency_ids' => [$royal->id],
        // media.manage is a role default (stored nowhere), domains.manage is a genuine extra grant.
        'permissions' => ['domains.manage', 'media.manage'],
    ]))->assertRedirect(adminUrl('users'))->assertSessionHas('success');

    $user = User::where('email', 'nadia@example.com')->sole();

    expect($user->roleSlug())->toBe(RoleSlug::Admin)
        ->and($user->is_active)->toBeTrue()
        ->and(Hash::check('correct-horse-battery', $user->password))->toBeTrue()
        ->and($user->accessibleAgencyIds())->toBe([$royal->id])
        ->and($user->directPermissionSlugs())->toBe(['domains.manage'])
        ->and($user->hasPermission('domains.manage'))->toBeTrue()
        ->and($user->hasPermission('media.manage'))->toBeTrue()       // inherited from the Admin role
        ->and($user->hasPermission('users.manage'))->toBeFalse()
        ->and($user->canAccessAgency($blue))->toBeFalse()
        ->and(AuditLog::where('action', 'user.created')->where('subject_id', $user->id)->exists())->toBeTrue();

    // The grant is real: the new admin reaches their agency's domains, not the other agency's.
    $this->actingAs($user)->get(adminUrl("agencies/{$royal->id}/domains"))->assertOk();
    $this->actingAs($user)->get(adminUrl("agencies/{$blue->id}/domains"))->assertForbidden();

    $this->actingAs($owner)->get(adminUrl('users?search=nadia&role=admin&status=active'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Users/Index')->where('users.total', 1)
            ->where('users.data.0.email', 'nadia@example.com')->where('users.data.0.agencies_count', 1)->where('users.data.0.extra_permissions', 1));
});

it('updates role, agencies, permissions and password', function () {
    $owner = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $user = restrictedAdmin([$royal]);
    $oldHash = $user->password;

    $this->actingAs($owner)->get(adminUrl("users/{$user->id}/edit"))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Users/Form')->where('user.id', $user->id)->where('user.agency_ids', [$royal->id])->where('user.role', 'admin'));

    // No password given → the current one is kept.
    $this->actingAs($owner)->put(adminUrl("users/{$user->id}"), userPayload([
        'name' => $user->name, 'email' => $user->email, 'password' => '', 'agency_ids' => [$blue->id, $royal->id], 'permissions' => ['audit.view'],
    ]))->assertRedirect(adminUrl('users'));

    $user = User::find($user->id);
    expect($user->accessibleAgencyIds())->toEqualCanonicalizing([$royal->id, $blue->id])
        ->and($user->directPermissionSlugs())->toBe(['audit.view'])
        ->and($user->password)->toBe($oldHash);

    // Promote to Super Admin and reset the password: individual grants are cleared, everything is allowed.
    $this->actingAs($owner)->put(adminUrl("users/{$user->id}"), userPayload([
        'name' => $user->name, 'email' => $user->email, 'role' => 'super_admin', 'password' => 'a-brand-new-password', 'agency_ids' => [$blue->id], 'permissions' => ['audit.view'],
    ]))->assertRedirect();

    $user = User::find($user->id);
    expect($user->isSuperAdmin())->toBeTrue()
        ->and($user->agencies()->count())->toBe(0)
        ->and($user->permissions()->count())->toBe(0)
        ->and(Hash::check('a-brand-new-password', $user->password))->toBeTrue()
        ->and($user->hasPermission('settings.manage'))->toBeTrue();

    $log = AuditLog::where('action', 'user.updated')->where('subject_id', $user->id)->latest('id')->first();
    expect($log->changes['role'])->toEqual(['from' => 'admin', 'to' => 'super_admin'])
        ->and($log->changes['password'])->toEqual(['from' => '[redacted]', 'to' => '[redacted]']);
});

it('validates user input', function () {
    $owner = superAdmin();
    $existing = restrictedAdmin();

    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['email' => strtoupper($existing->email)]))->assertSessionHasErrors('email');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['password' => 'short']))->assertSessionHasErrors('password');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['password' => '']))->assertSessionHasErrors('password');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['role' => 'owner']))->assertSessionHasErrors('role');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['agency_ids' => [999999]]))->assertSessionHasErrors('agency_ids.0');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['permissions' => ['root.everything']]))->assertSessionHasErrors('permissions.0');
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['name' => '', 'email' => 'not-an-email']))->assertSessionHasErrors(['name', 'email']);

    expect(User::where('email', 'nadia@example.com')->exists())->toBeFalse();
});

it('never lets anyone deactivate, demote or delete themselves', function () {
    $owner = superAdmin();
    superAdmin(); // a second Super Admin, so only the "self" rule is in play

    $this->actingAs($owner)->from(adminUrl('users'))->patch(adminUrl("users/{$owner->id}/status"), ['is_active' => false])->assertSessionHas('error');
    $this->actingAs($owner)->from(adminUrl('users'))->delete(adminUrl("users/{$owner->id}"))->assertSessionHas('error');
    $this->actingAs($owner)->from(adminUrl('users'))->put(adminUrl("users/{$owner->id}"), userPayload(['name' => $owner->name, 'email' => $owner->email, 'role' => 'admin', 'password' => '']))->assertSessionHas('error');
    $this->actingAs($owner)->from(adminUrl('users'))->put(adminUrl("users/{$owner->id}"), userPayload(['name' => $owner->name, 'email' => $owner->email, 'role' => 'super_admin', 'is_active' => false, 'password' => '']))->assertSessionHas('error');

    $owner = User::find($owner->id);
    expect($owner)->not->toBeNull()
        ->and($owner->is_active)->toBeTrue()
        ->and($owner->isSuperAdmin())->toBeTrue();

    // Editing your own name through the same form is fine.
    $this->actingAs($owner)->put(adminUrl("users/{$owner->id}"), userPayload(['name' => 'Renamed Owner', 'email' => $owner->email, 'role' => 'super_admin', 'password' => '']))->assertSessionHas('success');
    expect($owner->fresh()->name)->toBe('Renamed Owner');
});

it('never lets the last active Super Admin be demoted, deactivated or deleted', function () {
    $owner = superAdmin();
    $second = superAdmin();
    $guard = app(UserGuard::class);

    // The access seeder ships its own Super Admin; take it out of the picture for this scenario.
    User::query()->superAdmins()->whereNotIn('id', [$owner->id, $second->id])->update(['is_active' => false]);

    // With two active Super Admins, one may deactivate the other…
    $this->actingAs($owner)->from(adminUrl('users'))->patch(adminUrl("users/{$second->id}/status"), ['is_active' => false])->assertSessionHas('success');
    expect($second->fresh()->is_active)->toBeFalse()
        ->and($guard->isLastActiveSuperAdmin($owner->fresh()))->toBeTrue()
        ->and($guard->isLastActiveSuperAdmin($second->fresh()))->toBeFalse();

    // …but then the remaining one is protected, whoever asks (here: the rule itself, independent of the "self" rule).
    $second = $second->fresh();
    $owner = $owner->fresh();

    expect(fn () => $guard->assertCanDelete($second, $owner))->toThrow(UserRuleException::class, 'last active Super Admin')
        ->and(fn () => $guard->assertCanChange($second, $owner, RoleSlug::Admin, true))->toThrow(UserRuleException::class, 'last active Super Admin')
        ->and(fn () => $guard->assertCanChange($second, $owner, RoleSlug::SuperAdmin, false))->toThrow(UserRuleException::class, 'last active Super Admin');

    $this->actingAs($owner)->from(adminUrl('users'))->patch(adminUrl("users/{$owner->id}/status"), ['is_active' => false])->assertSessionHas('error');
    $this->actingAs($owner)->from(adminUrl('users'))->delete(adminUrl("users/{$owner->id}"))->assertSessionHas('error');

    expect(User::query()->superAdmins()->active()->count())->toBe(1);

    // An inactive Super Admin is not "the last active one" and can be removed.
    $this->actingAs($owner)->from(adminUrl('users'))->delete(adminUrl("users/{$second->id}"))->assertSessionHas('success');
    expect(User::find($second->id))->toBeNull()->and(User::withTrashed()->find($second->id))->not->toBeNull();
});

it('only lets Super Admins grant the Super Admin role or touch Super Admin accounts', function () {
    $owner = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $manager = restrictedAdmin([$royal], ['users.manage', 'media.manage']);

    // The role is not even offered, and posting it anyway is refused.
    $this->actingAs($manager)->get(adminUrl('users/create'))->assertOk()
        ->assertInertia(fn ($page) => $page->has('roles', 1)->where('roles.0.value', 'admin')->has('agencies', 1));

    $this->actingAs($manager)->from(adminUrl('users/create'))->post(adminUrl('users'), userPayload(['role' => 'super_admin']))->assertSessionHas('error');
    expect(User::where('email', 'nadia@example.com')->exists())->toBeFalse();

    // Super Admin accounts are off limits: no edit form, no update, no password reset, no deactivation, no delete.
    $this->actingAs($manager)->get(adminUrl("users/{$owner->id}/edit"))->assertForbidden();
    $this->actingAs($manager)->from(adminUrl('users'))->put(adminUrl("users/{$owner->id}"), userPayload(['name' => 'Hacked', 'email' => $owner->email, 'role' => 'super_admin', 'password' => 'takeover-password']))->assertSessionHas('error');
    $this->actingAs($manager)->from(adminUrl('users'))->patch(adminUrl("users/{$owner->id}/status"), ['is_active' => false])->assertSessionHas('error');
    $this->actingAs($manager)->from(adminUrl('users'))->delete(adminUrl("users/{$owner->id}"))->assertSessionHas('error');

    $owner = User::find($owner->id);
    expect($owner->name)->not->toBe('Hacked')->and($owner->is_active)->toBeTrue()->and(Hash::check('takeover-password', $owner->password))->toBeFalse();

    // They cannot hand out permissions or agencies they do not have themselves…
    $this->actingAs($manager)->from(adminUrl('users/create'))->post(adminUrl('users'), userPayload(['permissions' => ['settings.manage']]))->assertSessionHas('error');
    $this->actingAs($manager)->from(adminUrl('users/create'))->post(adminUrl('users'), userPayload(['agency_ids' => [$blue->id]]))->assertSessionHas('error');
    expect(User::where('email', 'nadia@example.com')->exists())->toBeFalse();

    // …but can create a colleague within their own reach.
    $this->actingAs($manager)->post(adminUrl('users'), userPayload(['agency_ids' => [$royal->id]]))->assertSessionHas('success');
    $colleague = User::where('email', 'nadia@example.com')->sole();
    expect($colleague->accessibleAgencyIds())->toBe([$royal->id])->and($colleague->isSuperAdmin())->toBeFalse();

    // Editing someone with access beyond the manager's reach keeps that access untouched.
    $wide = restrictedAdmin([$royal, $blue]);
    $wide->permissions()->sync(\App\Models\Permission::whereIn('slug', ['settings.manage'])->pluck('id'));

    $this->actingAs($manager)->put(adminUrl("users/{$wide->id}"), userPayload(['name' => 'Wide Access', 'email' => $wide->email, 'password' => '', 'agency_ids' => [], 'permissions' => []]))->assertSessionHas('success');

    $wide = User::find($wide->id);
    expect($wide->name)->toBe('Wide Access')
        ->and($wide->accessibleAgencyIds())->toBe([$blue->id])                 // Royal removed (within reach), Bluewave preserved
        ->and($wide->directPermissionSlugs())->toBe(['settings.manage']);

    // And they can never widen their own access.
    $this->actingAs($manager)->put(adminUrl("users/{$manager->id}"), userPayload(['name' => $manager->name, 'email' => $manager->email, 'password' => '', 'agency_ids' => [$royal->id], 'permissions' => ['users.manage', 'media.manage']]));
    expect(User::find($manager->id)->permissionSlugs())->toEqualCanonicalizing(['users.manage', 'media.manage']);
});

it('deactivates, reactivates and soft-deletes users', function () {
    $owner = superAdmin();
    $royal = makeAgency();
    $user = restrictedAdmin([$royal]);
    $email = $user->email;

    $this->actingAs($owner)->from(adminUrl('users'))->patch(adminUrl("users/{$user->id}/status"), ['is_active' => false])->assertSessionHas('success');
    expect($user->fresh()->is_active)->toBeFalse();

    // A deactivated user is signed out on their next request and cannot sign in again.
    $this->actingAs($user->fresh())->get(adminUrl('media'))->assertRedirect(route('login', [], false) ? 'http://localhost/login' : null);
    auth()->logout();
    $this->post('http://localhost/login', ['email' => $email, 'password' => 'password'])->assertSessionHasErrors('email');

    $this->actingAs($owner)->from(adminUrl('users'))->patch(adminUrl("users/{$user->id}/status"), ['is_active' => true])->assertSessionHas('success');
    expect($user->fresh()->is_active)->toBeTrue();

    $this->actingAs($owner)->from(adminUrl('users'))->delete(adminUrl("users/{$user->id}"))->assertRedirect(adminUrl('users'))->assertSessionHas('success');

    $deleted = User::withTrashed()->find($user->id);
    expect(User::find($user->id))->toBeNull()
        ->and($deleted->trashed())->toBeTrue()
        ->and($deleted->email)->not->toBe($email)
        ->and($deleted->agencies()->count())->toBe(0)
        ->and(AuditLog::where('action', 'user.deleted')->where('subject_id', $user->id)->exists())->toBeTrue();

    // The address is free again.
    $this->actingAs($owner)->post(adminUrl('users'), userPayload(['email' => $email]))->assertSessionHasNoErrors()->assertSessionHas('success');
});

it('lets every signed-in user manage their own profile and password', function () {
    $royal = makeAgency();
    $user = restrictedAdmin([$royal], ['agencies.view']);   // no Platform permissions at all
    $other = restrictedAdmin();

    $this->actingAs($user)->get(adminUrl('profile'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Profile/Edit')->where('profile.email', $user->email)->where('profile.is_super_admin', false)->has('profile.agencies', 1));

    $this->actingAs($user)->from(adminUrl('profile'))->put(adminUrl('profile'), ['name' => 'New Name', 'email' => 'New.Mail@Example.com', 'job_title' => 'Sales lead'])
        ->assertRedirect(adminUrl('profile'))->assertSessionHas('success');

    $user->refresh();
    expect($user->name)->toBe('New Name')->and($user->email)->toBe('new.mail@example.com')->and($user->job_title)->toBe('Sales lead');

    $this->actingAs($user)->put(adminUrl('profile'), ['name' => 'New Name', 'email' => $other->email])->assertSessionHasErrors('email');

    // Password: the current one must be right, the new one confirmed and strong enough.
    $this->actingAs($user)->put(adminUrl('profile/password'), ['current_password' => 'wrong', 'password' => 'a-new-long-password', 'password_confirmation' => 'a-new-long-password'])->assertSessionHasErrors('current_password');
    $this->actingAs($user)->put(adminUrl('profile/password'), ['current_password' => 'password', 'password' => 'a-new-long-password', 'password_confirmation' => 'different'])->assertSessionHasErrors('password');
    $this->actingAs($user)->put(adminUrl('profile/password'), ['current_password' => 'password', 'password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();

    $this->actingAs($user)->from(adminUrl('profile'))->put(adminUrl('profile/password'), ['current_password' => 'password', 'password' => 'a-new-long-password', 'password_confirmation' => 'a-new-long-password'])
        ->assertRedirect(adminUrl('profile'))->assertSessionHas('success');
    expect(Hash::check('a-new-long-password', $user->fresh()->password))->toBeTrue();

    // The profile form can never change role, status or access.
    $this->actingAs($user)->put(adminUrl('profile'), ['name' => 'New Name', 'email' => $user->email, 'role' => 'super_admin', 'is_active' => false, 'permissions' => ['users.manage']]);
    expect($user->fresh()->isSuperAdmin())->toBeFalse()->and($user->fresh()->is_active)->toBeTrue()->and($user->fresh()->hasPermission('users.manage'))->toBeFalse();
});
