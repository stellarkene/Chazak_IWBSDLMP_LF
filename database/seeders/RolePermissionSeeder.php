<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Role, Permission};
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $this->call(SuperAdminSeeder::class);
       
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    $all = [
        'orders.view', 'orders.create', 'orders.update', 'orders.delete', 'orders.assign', 'orders.qr',
        'deliveries.view', 'deliveries.scan', 'deliveries.sign',
        'users.manage', 'roles.manage', 'reports.view',
    ];
    foreach ($all as $p) Permission::findOrCreate($p);

    Role::findOrCreate('admin')->syncPermissions(Permission::all());

    Role::findOrCreate('manager')->syncPermissions([
        'orders.view', 'orders.create', 'orders.update', 'orders.delete', 'orders.assign', 'orders.qr',
        'deliveries.view', 'reports.view',
    ]);

    Role::findOrCreate('rider')->syncPermissions([
        'deliveries.scan', 'deliveries.sign',
    ]);
    }
}
