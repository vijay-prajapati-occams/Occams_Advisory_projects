<?php

namespace Database\Seeders;

use App\Enums\RoleSlug;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;

class AccessSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Permissions::MAP as $group => $permissions) {
            foreach ($permissions as $slug => $name) {
                Permission::updateOrCreate(['slug' => $slug], ['name' => $name, 'group' => $group]);
            }
        }

        $superAdmin = Role::updateOrCreate(['slug' => RoleSlug::SuperAdmin->value], [
            'name' => 'Super Admin',
            'description' => 'Complete access to all agencies and global settings.',
            'is_system' => true,
        ]);

        $admin = Role::updateOrCreate(['slug' => RoleSlug::Admin->value], [
            'name' => 'Admin',
            'description' => 'Restricted access to assigned agencies and permitted modules.',
            'is_system' => true,
        ]);

        $admin->permissions()->sync(Permission::whereIn('slug', Permissions::ADMIN_DEFAULTS)->pluck('id'));

        $owner = User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@example.com')], [
            'name' => 'Platform Owner',
            'password' => env('ADMIN_PASSWORD', 'password'),
            'job_title' => 'Super Admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $owner->roles()->sync([$superAdmin->id]);
    }
}
