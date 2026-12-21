<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminActivityLog;
use App\Models\Author;
use App\Models\Event;
use App\Models\Insight;
use App\Models\Lead;
use App\Models\Podcast;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    // Display the login form for admin users
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Handle the login request for admin users
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $admin = Auth::guard('admin')->user();

            // Authentication successful for admin user
            AdminActivityLogger::log(
                'auth.login',
                $admin,
                ($admin?->name ?? 'Admin') . ' signed in',
                'Admin logged into the CMS successfully.'
            );
            return redirect()->intended('/admin/dashboard'); // Redirect to the admin dashboard or any other admin area.
        }

        // Authentication failed for admin user
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'admin_users' => Admin::count(),
                'users' => User::count(),
                'leads' => class_exists(Lead::class) ? Lead::count() : 0,
                'podcasts' => Podcast::count(),
                'insights' => Insight::count(),
                'events' => Event::count(),
                'authors' => Author::count(),
            ],
            'recentActivity' => AdminActivityLog::query()
                ->with('admin')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function logout()
    {
        AdminActivityLogger::log(
            'auth.logout',
            Auth::guard('admin')->user(),
            'Admin signed out',
            'Admin logged out of the CMS.'
        );
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login'); // Redirect to the admin login page after logout.
    }

    public function createRoles()
    {
        // $superAdmin = Role::create(['name' => 'Super Admin']);
        // $role1 = Role::create(['name' => 'Full Access']);
        // $role2 = Role::create(['name' => 'Partial Access']);
        // $role3 = Role::create(['name' => 'Read']);

        // Permission::create(['name' => 'create']);
        // Permission::create(['name' => 'edit']);
        // Permission::create(['name' => 'publish']);
        // Permission::create(['name' => 'read']);

        /*$role1->syncPermissions(['create','edit','publish','read']);
        $role2->syncPermissions(['create','edit','read']);
        $role3->syncPermissions(['read']);*/

        $admin = Admin::where('email', 'admin@occams.com')->first();
        $admin->assignRole('Super Admin');
    }
}
