<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            DemoCinemaSeeder::class,
        ]);

        $admin = User::firstOrCreate([
            'email' => 'admin@bioskop.local',
        ], [
            'name' => 'Admin Bioskop',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $user = User::firstOrCreate([
            'email' => 'user@bioskop.local',
        ], [
            'name' => 'Pengguna Demo',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }
    }
}
