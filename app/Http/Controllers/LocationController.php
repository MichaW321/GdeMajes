<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LocationController extends Controller
{

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lat = round($data['lat'], 4);
        $lng = round($data['lng'], 4);

        $street = Cache::remember(
            "street:$lat:$lng",
            now()->addMonth(),
            fn() => Http::withUserAgent('gdemajes.rs')
                ->timeout(5)
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'accept-language' => 'sr-Latn',
                ])
                ->throw()
                ->json('address.road')
        );

        $request->session()->put('street', $street);

        return back();
    }
}
