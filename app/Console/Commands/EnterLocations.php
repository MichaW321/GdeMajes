<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Locations;

#[Signature('app:enter-locations')]
#[Description('Get locations from OpenStreetMaps')]
class EnterLocations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $query = '[out:json][timeout:60];
            (
              nwr["amenity"~"^(restaurant|fast_food|cafe|bar|pub)$"](around:12000,43.3209,21.8958);
              nwr["shop"="bakery"](around:12000,43.3209,21.8958);
            );
            out center;';

        $response = Http::withUserAgent('gdemajes.rs enter-locations')
            ->timeout(90)->asForm()
            ->post('https://overpass-api.de/api/interpreter', ['data' => $query])
            ->throw()->json('elements');

        foreach ($response as $element) {
            //Edge case 
            if (empty($element['tags']['name'])) continue;

            $location = Locations::firstOrNew(['osm_id' => "{$element['type']}/{$element['id']}"]);

            if ($location->changed) continue;

            $type = $element['tags']['amenity'] ?? $element['tags']['shop'];

            $location->fill([
                'name' => $element['tags']['name'],
                'category' => in_array($type, ['cafe', 'bar', 'pub']) ? 'kafici' : 'hrana',
                'type' => $type,
                'address' => trim(($element['tags']['addr:street'] ?? '') . ' ' . ($element['tags']['addr:housenumber'] ?? '')) ?: null,
                'lat' => $element['lat'] ?? $element['center']['lat'],
                'lng' => $element['lon'] ?? $element['center']['lon'],
                'time' => $element['tags']['opening_hours'] ?? null,
            ])->save();
        }

        $this->info('Locations in database: ' . Locations::count());
    }
}
