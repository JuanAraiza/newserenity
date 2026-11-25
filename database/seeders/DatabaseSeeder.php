<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@serenitysanmiguel.com',
        ], [
            'name' => 'Admin Serenity',
            'password' => Hash::make('Admin12345!'),
        ]);

        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);
    }
}
