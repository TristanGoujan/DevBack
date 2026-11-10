<?php

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class);

it('passes weather data to the weather test view', function () {
    Http::fake([
        'api.openweathermap.org/*' => Http::response(['name' => 'Dijon']),
    ]);

    config([
        'services.openweather.base_url' => 'https://api.openweathermap.org/',
        'services.openweather.api_key' => 'test-key',
    ]);

    $user = (new User)->forceFill(['id' => 1]);

    $response = $this->actingAs($user)->get(route('weathertest', [
        'lat' => 47.322,
        'lon' => 5.041,
    ]));

    $response->assertOk()
        ->assertViewIs('weathertest')
        ->assertViewHas('weather', ['name' => 'Dijon']);

    Http::assertSent(fn (Request $request) => parse_url($request->url(), PHP_URL_PATH) === '/data/2.5/weather'
        && $request['lat'] === 47.322
        && $request['lon'] === 5.041);
});
