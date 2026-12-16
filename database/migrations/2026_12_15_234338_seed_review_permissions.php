<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

return new class extends Migration
{
    public function up(): void
    {
        $perms = [
            'reviews.view',
            'reviews.edit',
            'reviews.delete',
        ];

        foreach ($perms as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        foreach (['Super Admin', 'super-admin', 'Admin'] as $roleName) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if ($role) $role->givePermissionTo($perms);
        }

        // Ensure all admin users have these permissions too
        User::query()->where('is_admin', true)->get()->each(function (User $user) use ($perms) {
            $user->givePermissionTo($perms);
        });
    }

    public function down(): void
    {
        // keep permissions; non-destructive
    }
};
