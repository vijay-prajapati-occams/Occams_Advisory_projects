<?php

namespace App\Http\Middleware;

use App\Models\Agency;
use App\Models\Inquiry;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'admin';

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'app' => [
                'name' => config('app.name'),
                'base_domain' => config('tenancy.base_domain'),
            ],
            'auth' => fn () => $user ? [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'initials' => $user->initials(),
                    'job_title' => $user->job_title,
                    'is_super_admin' => $user->isSuperAdmin(),
                ],
                // Used only to hide navigation the user cannot use – every action is re-checked server-side.
                'permissions' => $user->isSuperAdmin() ? Permissions::slugs() : $user->permissionSlugs(),
            ] : null,
            'flash' => fn () => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
                'payload' => $request->session()->get('payload'),
            ],
            'nav' => fn () => $user ? [
                'unread_inquiries' => $user->hasPermission('leads.view')
                    ? Inquiry::query()->visibleTo($user)->whereNull('read_at')->count()
                    : 0,
                'recent_agencies' => $user->hasPermission('agencies.view')
                    ? Agency::query()->accessibleBy($user)->latest('updated_at')->limit(6)->get(['id', 'name', 'slug', 'status'])
                        ->map(fn (Agency $a) => ['id' => $a->id, 'name' => $a->name, 'slug' => $a->slug, 'status' => $a->status->value])
                    : [],
            ] : null,
        ];
    }
}
