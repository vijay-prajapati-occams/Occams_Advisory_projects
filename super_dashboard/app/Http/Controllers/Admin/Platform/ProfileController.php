<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Http\Controllers\Admin\AdminController;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/** The signed-in user's own profile and password. Available to every dashboard user; never touches roles or access. */
class ProfileController extends AdminController
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Profile/Edit', [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'job_title' => $user->job_title,
                'role_label' => $user->roleSlug()->label(),
                'is_super_admin' => $user->isSuperAdmin(),
                'agencies' => $user->isSuperAdmin() ? [] : $user->agencies()->orderBy('name')->pluck('name'),
                'last_login_at' => $user->last_login_at?->toIso8601String(),
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            'passwordHint' => app()->isProduction()
                ? 'At least 10 characters with upper- and lower-case letters and a number.'
                : 'At least 8 characters.',
        ]);
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'job_title' => ['nullable', 'string', 'max:120'],
        ], ['email.unique' => 'Another user already has this e-mail address.']);

        $user->fill([
            'name' => trim(strip_tags($data['name'])),
            'email' => $data['email'],
            'job_title' => filled($data['job_title'] ?? null) ? trim(strip_tags($data['job_title'])) : null,
        ]);

        $changes = collect($user->getDirty())->map(fn ($to, $key) => ['from' => $user->getOriginal($key), 'to' => $to])->all();

        if ($changes !== []) {
            $user->save();
            $audit->record('user.profile_updated', "{$user->name} updated their profile", $user, null, $changes);
        }

        return back()->with('success', 'Your profile was saved.');
    }

    public function password(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'max:200', 'confirmed', 'different:current_password', Password::defaults()],
        ], [
            'current_password.current_password' => 'The current password is not correct.',
            'password.different' => 'Choose a password that is different from the current one.',
        ]);

        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        // "Remember me" cookies on other devices stop working (new token); this session gets a fresh id.
        $request->session()->regenerate();

        $audit->record('user.password_changed', "{$user->name} changed their password", $user, null, ['password' => ['from' => '[redacted]', 'to' => '[redacted]']]);

        return back()->with('success', 'Your password was changed.');
    }
}
