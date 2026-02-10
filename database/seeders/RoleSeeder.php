<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage users', 'manage species', 'manage breeds', 
            'manage pets', 'manage adoption', 'view donations'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        Role::create(['name' => 'superadmin'])->givePermissionTo(Permission::all());

        Role::create(['name' => 'manager'])->givePermissionTo([
            'manage species', 'manage breeds', 'manage pets', 'manage adoption', 'view donations'
        ]);

        Role::create(['name' => 'volunteer'])->givePermissionTo(['manage pets']);

        Role::create(['name' => 'adopter']);
    }
}