<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@riskintel.com'],
            [
                'name' => 'Admin RiskIntel',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Seed Regular User
        User::updateOrCreate(
            ['email' => 'user@riskintel.com'],
            [
                'name' => 'User RiskIntel',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        $this->call([
            LexiconWordSeeder::class,
            AllCountriesSeeder::class,
            CountryAndPortSeeder::class,
            AllPortsSeeder::class,
            AirportsAndPortsSeeder::class,
        ]);
    }
}
