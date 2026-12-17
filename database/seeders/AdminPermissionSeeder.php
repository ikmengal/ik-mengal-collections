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
            'customers' => ['view', 'edit', 'delete'],
            'reports' => ['view'],
            'settings' => ['view', 'manage'],
            'users' => ['view', 'create', 'edit', 'delete', 'manage'],
            'roles' => ['view', 'create', 'edit', 'delete', 'manage'],
            'permissions' => ['view', 'create', 'edit', 'delete'],
            'testimonials' => ['view', 'create', 'edit', 'delete'],
            'faqs' => ['view', 'create', 'edit', 'delete'],
            'banners' => ['view', 'create', 'edit', 'delete'],
            'pages' => ['view', 'create', 'edit', 'delete'],
            'contact_messages' => ['view', 'edit', 'delete'],
            'newsletter_subscribers' => ['view', 'edit', 'delete'],
            'coupons' => ['view', 'create', 'edit', 'delete'],
            'inventory' => ['view'],
            'reviews' => ['view', 'edit', 'delete'],
            'shipping_methods' => ['view', 'create', 'edit', 'delete'],
            'payments' => ['view', 'edit'],
            'activity_logs' => ['view'],
            'notifications' => ['view', 'delete'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => $module . '.' . $action, 'guard_name' => 'web']);
            }
        }

        $allPermissions = Permission::all();
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($allPermissions);
        $adminRole->syncPermissions($allPermissions);

        User::query()->where('is_admin', true)->get()->each(function (User $user) use ($superAdmin, $allPermissions) {
            if (! $user->hasRole($superAdmin->name)) {
                $user->assignRole($superAdmin);
            }
            $user->syncPermissions($allPermissions);
        });
    }
}
