<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'manage cash accounts',
            'manage categories',
            'view transactions',
            'create transactions',
            'edit transactions',
            'approve transactions',
            'void transactions',
            'view reports',
            'export reports',
            'manage public settings',
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $bendahara = Role::firstOrCreate(['name' => 'bendahara']);
        $ketua = Role::firstOrCreate(['name' => 'ketua']);
        $petugas = Role::firstOrCreate(['name' => 'petugas']);

        $superAdmin->syncPermissions($permissions);

        $bendahara->syncPermissions([
            'view dashboard',
            'manage cash accounts',
            'manage categories',
            'view transactions',
            'create transactions',
            'edit transactions',
            'void transactions',
            'view reports',
            'export reports',
        ]);

        $ketua->syncPermissions([
            'view dashboard',
            'view transactions',
            'approve transactions',
            'void transactions',
            'view reports',
            'export reports',
            'manage public settings',
            'view audit logs',
        ]);

        $petugas->syncPermissions([
            'view dashboard',
            'view transactions',
            'create transactions',
        ]);
    }
}
