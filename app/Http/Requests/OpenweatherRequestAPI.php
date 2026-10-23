<?php
// app/Services/WeatherService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeatherData(float $latitude, float $longitude): ?array
    {
        $response = Http::get(config('OPENWEATHER_API_URL') . 'data/2.5/weather', [
            'lat' => $latitude,
            'lon' => $longitude,
            'appid' => config('OPENWEATHER_API_KEY'),
            'units' => 'metric',
        ]);

        return $response->successful() ? $response->json() : null;
    }
}