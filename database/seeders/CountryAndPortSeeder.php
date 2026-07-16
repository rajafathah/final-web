<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Port;
use App\Models\User;
use Illuminate\Database\Seeder;

class CountryAndPortSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed some standard countries
        $indonesia = Country::firstOrCreate([
            'iso_code' => 'IDN'
        ], [
            'name' => 'Indonesia',
            'currency_code' => 'IDR',
            'population' => 275000000,
            'gdp' => 1371171350616.59,
            'inflation' => 2.50
        ]);

        $germany = Country::firstOrCreate([
            'iso_code' => 'DEU'
        ], [
            'name' => 'Germany',
            'currency_code' => 'EUR',
            'population' => 83000000,
            'gdp' => 4456081120000.00,
            'inflation' => 1.80
        ]);

        $china = Country::firstOrCreate([
            'iso_code' => 'CHN'
        ], [
            'name' => 'China',
            'currency_code' => 'CNY',
            'population' => 1411000000,
            'gdp' => 17794782000000.00,
            'inflation' => 0.70
        ]);

        $australia = Country::firstOrCreate([
            'iso_code' => 'AUS'
        ], [
            'name' => 'Australia',
            'currency_code' => 'AUD',
            'population' => 26000000,
            'gdp' => 1675410000000.00,
            'inflation' => 3.60
        ]);

        $usa = Country::firstOrCreate([
            'iso_code' => 'USA'
        ], [
            'name' => 'United States',
            'currency_code' => 'USD',
            'population' => 333000000,
            'gdp' => 27360000000000.00,
            'inflation' => 3.40
        ]);

        // 2. Seed some standard ports
        Port::firstOrCreate([
            'world_port_index_id' => '50320'
        ], [
            'name' => 'Port of Tanjung Priok (Jakarta)',
            'latitude' => -6.1033,
            'longitude' => 106.8833,
            'country_id' => $indonesia->id
        ]);

        Port::firstOrCreate([
            'world_port_index_id' => '12340'
        ], [
            'name' => 'Port of Hamburg',
            'latitude' => 53.5333,
            'longitude' => 9.9833,
            'country_id' => $germany->id
        ]);

        Port::firstOrCreate([
            'world_port_index_id' => '54320'
        ], [
            'name' => 'Port of Shanghai',
            'latitude' => 31.2333,
            'longitude' => 121.4833,
            'country_id' => $china->id
        ]);

        Port::firstOrCreate([
            'world_port_index_id' => '56780'
        ], [
            'name' => 'Port of Sydney',
            'latitude' => -33.8688,
            'longitude' => 151.2093,
            'country_id' => $australia->id
        ]);

        Port::firstOrCreate([
            'world_port_index_id' => '10020'
        ], [
            'name' => 'Port of Los Angeles',
            'latitude' => 33.7288,
            'longitude' => -118.2620,
            'country_id' => $usa->id
        ]);

        // 3. Seed an admin user and regular user for default demo
        User::firstOrCreate([
            'email' => 'admin@riskintel.com'
        ], [
            'name' => 'Administrator',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        User::firstOrCreate([
            'email' => 'user@riskintel.com'
        ], [
            'name' => 'Regular User',
            'password' => bcrypt('password123'),
            'role' => 'user'
        ]);
    }
}
