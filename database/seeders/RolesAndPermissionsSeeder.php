<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'products.viewAny', 'products.view', 'products.create', 'products.update', 'products.delete',
            'categories.viewAny', 'categories.view', 'categories.create', 'categories.update', 'categories.delete',
            'suppliers.viewAny', 'suppliers.view', 'suppliers.create', 'suppliers.update', 'suppliers.delete',
            'inventory.adjust',
            'purchase-orders.viewAny', 'purchase-orders.view', 'purchase-orders.create', 'purchase-orders.update', 'purchase-orders.receive', 'purchase-orders.delete',
            'sales.viewAny', 'sales.view', 'sales.create', 'sales.refund', 'sales.cancel',
            'reports.view',
            'users.viewAny', 'users.update-roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $cashier = Role::firstOrCreate(['name' => 'cashier', 'guard_name' => 'web']);
        $auditor = Role::firstOrCreate(['name' => 'auditor', 'guard_name' => 'web']);

        $superAdmin->syncPermissions(Permission::all());
        $admin->syncPermissions(Permission::all());

        $manager->syncPermissions([
            'products.viewAny', 'products.view', 'products.create', 'products.update', 'products.delete',
            'categories.viewAny', 'categories.view', 'categories.create', 'categories.update', 'categories.delete',
            'suppliers.viewAny', 'suppliers.view', 'suppliers.create', 'suppliers.update', 'suppliers.delete',
            'inventory.adjust',
            'purchase-orders.viewAny', 'purchase-orders.view', 'purchase-orders.create', 'purchase-orders.update', 'purchase-orders.receive',
            'sales.viewAny', 'sales.view', 'sales.create', 'sales.refund', 'sales.cancel',
            'reports.view',
        ]);

        $cashier->syncPermissions([
            'products.viewAny', 'products.view',
            'sales.viewAny', 'sales.view', 'sales.create',
        ]);

        $auditor->syncPermissions([
            'products.viewAny', 'products.view',
            'sales.viewAny', 'sales.view',
            'reports.view',
        ]);
    }
}
