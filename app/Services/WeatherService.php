<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeatherData(float $latitude, float $longitude): ?array
    {
        $baseUrl = rtrim(config('services.openweather.base_url'), '/');

        $response = Http::get($baseUrl . '/data/2.5/weather', [
            'lat' => $latitude,
            'lon' => $longitude,
            'appid' => config('services.openweather.api_key'),
            'units' => 'metric',
        ]);

        return $response->successful() ? $response->json() : null;
    }
}