<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // New permission for the dashboard
        Permission::findOrCreate('dashboard.view', 'web');
        foreach (['admin', 'manager'] as $name) {
            Role::findOrCreate($name, 'web')->givePermissionTo('dashboard.view');
        }

        // Super admin role: every permission (Gate::before below also covers any added later)
        Role::findOrCreate('super-admin', 'web')->syncPermissions(Permission::all());

        // The one and only super admin account. Change this password after the first login.
        $user = User::firstOrCreate(
            ['email' => 'superadmin@test.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );
        $user->syncRoles('super-admin');
    }
}