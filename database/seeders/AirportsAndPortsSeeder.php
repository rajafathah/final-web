<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Port;
use App\Models\Airport;
use Illuminate\Database\Seeder;

class AirportsAndPortsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load countries with their ports and airports
        $countries = Country::with(['ports', 'airports'])->get();

        foreach ($countries as $country) {
            $baseLat = 0.0;
            $baseLng = 0.0;

            // Use the first port's coordinates as the center point if available
            if ($country->ports->count() > 0) {
                $baseLat = (float)$country->ports->first()->latitude;
                $baseLng = (float)$country->ports->first()->longitude;
            } else {
                // Fallback coordinates
                $baseLat = 10.0;
                $baseLng = 10.0;
            }

            // 1. Enforce minimum of 3 Ports per country
            $portsCount = $country->ports->count();
            if ($portsCount < 3) {
                $needed = 3 - $portsCount;
                for ($i = 1; $i <= $needed; $i++) {
                    // Generate slight offsets so they are plotted in the same geographic region
                    $offsetLat = $baseLat + ($i * 0.15) * ($i % 2 == 0 ? 1 : -1);
                    $offsetLng = $baseLng + ($i * 0.15) * ($i % 2 == 0 ? -1 : 1);

                    // Keep coordinates within bounds
                    $offsetLat = max(-90.0, min(90.0, $offsetLat));
                    $offsetLng = max(-180.0, min(180.0, $offsetLng));

                    Port::create([
                        'name' => "Port of " . $country->name . " Sub-Port " . ($portsCount + $i),
                        'latitude' => $offsetLat,
                        'longitude' => $offsetLng,
                        'country_id' => $country->id,
                        'world_port_index_id' => "MOCK" . $country->iso_code . "P" . ($portsCount + $i),
                    ]);
                }
            }

            // 2. Enforce minimum of 3 Airports per country
            $airportsCount = $country->airports->count();
            if ($airportsCount < 3) {
                $needed = 3 - $airportsCount;
                for ($i = 1; $i <= $needed; $i++) {
                    // Offset airports slightly differently from ports to prevent overlap on map
                    $offsetLat = $baseLat + ($i * 0.12) * ($i % 2 == 0 ? -1 : 1) + 0.05;
                    $offsetLng = $baseLng + ($i * 0.12) * ($i % 2 == 0 ? 1 : -1) - 0.05;

                    $offsetLat = max(-90.0, min(90.0, $offsetLat));
                    $offsetLng = max(-180.0, min(180.0, $offsetLng));

                    $types = ['International', 'Regional', 'Domestic'];
                    $type = $types[($airportsCount + $i - 1) % 3];

                    Airport::create([
                        'name' => $country->name . " " . $type . " Airport (" . ($airportsCount + $i) . ")",
                        'icao_code' => "K" . substr($country->iso_code, 0, 2) . ($airportsCount + $i),
                        'iata_code' => substr($country->iso_code, 0, 2) . ($airportsCount + $i),
                        'latitude' => $offsetLat,
                        'longitude' => $offsetLng,
                        'country_id' => $country->id,
                    ]);
                }
            }
        }
    }
}
