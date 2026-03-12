<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage users',
            'manage roles',
            'manage products',
            'view orders',
            'manage settings',
            'create product',
            'edit own product',
            'delete own product',
            'view own orders',
            'browse products',
            'place order',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }

        $superAdmin = Role::firstOrCreate([
            'name' => User::ROLE_SUPER_ADMIN,
            'guard_name' => 'api',
        ]);

        $admin = Role::firstOrCreate([
            'name' => User::ROLE_ADMIN,
            'guard_name' => 'api',
        ]);

        $reseller = Role::firstOrCreate([
            'name' => User::ROLE_RESELLER,
            'guard_name' => 'api',
        ]);

        $superAdmin->givePermissionTo([
            'manage users',
            'manage roles',
            'manage products',
            'view orders',
            'manage settings',
            'create product',
            'edit own product',
            'delete own product',
            'view own orders',
            'browse products',
            'place order',
        ]);

        $admin->givePermissionTo([
            'create product',
            'edit own product',
            'delete own product',
            'view own orders',
        ]);

        $reseller->givePermissionTo([
            'browse products',
            'place order',
            'view own orders',
        ]);
    }
}