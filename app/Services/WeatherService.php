<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeatherDataForCity(string $city): ?array
    {
        $baseUrl = rtrim(config('services.openweather.base_url'), '/');

        $response = Http::get($baseUrl . '/geo/1.0/direct', [
            'q' => $city,
            'limit' => 1,
            'appid' => config('services.openweather.api_key'),
        ])->throw();

        $location = $response->json()[0] ?? null;

        if (! $location) {
            return null;
        }

        if (! isset($location['lat'], $location['lon'])) {
            return null;
        }

        return $this->getWeatherData((float) $location['lat'], (float) $location['lon']);
    }

    public function getWeatherData(float $latitude, float $longitude): ?array
    {
        $baseUrl = rtrim(config('services.openweather.base_url'), '/');

        $response = Http::get($baseUrl . '/data/2.5/weather', [
            'lat' => $latitude,
            'lon' => $longitude,
            'appid' => config('services.openweather.api_key'),
            'units' => 'metric',
        ])->throw();

        return $response->json();
    }
}