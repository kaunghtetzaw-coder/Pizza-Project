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
        // User::factory(10)->create();
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name'     => 'superadmin',
                'password' => Hash::make('password'),
                'role'     => 'superadmin',
                'provider' => 'simple',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@gmail.com'], // Checks if this email already exists
            [
                'name'     => 'admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'provider' => 'simple',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name'     => 'user',
                'password' => Hash::make('password'),
                'role'     => 'user',
                'provider' => 'simple',
            ]
        );
    }
}
