<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function show(Request $request, WeatherService $weather)
    {
        $data = $request->validate([
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $city = $data['city'] ?? null;
        $weatherData = $city !== null ? $weather->getWeatherDataForCity($city) : null;

        if ($city !== null && ! $weatherData) {
            return back()
                ->withErrors(['city' => 'Aucune ville trouvée. Vérifiez le nom saisi.'])
                ->withInput();
        }

        return view('weathertest', ['weather' => $weatherData, 'city' => $city]);
    }
}