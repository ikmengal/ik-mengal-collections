<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'products' => ['view', 'create', 'edit', 'delete'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'orders' => ['view', 'create', 'edit', 'delete'],
            'customers' => ['view', 'edit'],
            'reports' => ['view'],
            'settings' => ['manage'],
            'users' => ['manage'],
            'roles' => ['manage'],
            'testimonials' => ['view', 'create', 'edit', 'delete'],
            'faqs' => ['view', 'create', 'edit', 'delete'],
            'activity_logs' => ['view'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => $module . '.' . $action, 'guard_name' => 'web']);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = User::where('email', 'admin@ikmengal.com')->first();
        if ($admin) {
            $admin->is_admin = true;
            $admin->save();
            $admin->syncRoles(['Super Admin']);
        }
    }
}
