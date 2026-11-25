<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view locations', 'create locations', 'update locations', 'delete locations',
            'view amenity types', 'create amenity types', 'update amenity types', 'delete amenity types',
            'view amenities', 'create amenities', 'update amenities', 'delete amenities',
            'view properties', 'create properties', 'update properties', 'delete properties',
            'publish properties',
            'manage property images',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);

        $superAdmin->syncPermissions(Permission::all());

        $editor->syncPermissions([
            'view locations', 'create locations', 'update locations',
            'view amenity types', 'create amenity types', 'update amenity types',
            'view amenities', 'create amenities', 'update amenities',
            'view properties', 'create properties', 'update properties',
            'manage property images',
        ]);

        $admin = User::query()->where('email', 'admin@newserenity.local')->first();
        if ($admin) {
            $admin->assignRole('super-admin');
        }
    }
}
