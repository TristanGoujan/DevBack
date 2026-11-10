<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function show(Request $request, WeatherService $weather)
    {
        $data = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lon' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // Dijon par défaut
        $lat = $data['lat'] ?? 47.322;
        $lon = $data['lon'] ?? 5.041;

        $weatherData = $weather->getWeatherData($lat, $lon);

        return view('weather-test', ['weather' => $weatherData]);
    }
}