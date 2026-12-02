<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class OpenWeatherService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public function findCoordinates(string $city): ?array
    {   
        return Cache::remember(
            'coordinates_'.strtolower(trim($city)),
            now()->addMinutes(10),
            fn () => Http::get(
                config('services.openweather.base_url').'/geo/1.0/direct',
                [
                    'q' => $city,
                    'limit' => 1,
                    'appid' => config('services.openweather.key'),
                ]
            )->json()[0] ?? null
        );
    }

    public function getWeather(float $latitude, float $longitude) : array
    {
        return Cache::remember(
            "weather_{$latitude}_{$longitude}",
            now()->addMinutes(10),
            function () use ($latitude, $longitude) {
                return Http::get(
                    config('services.openweather.base_url').'/data/2.5/weather',
                    [
                        'lat' => $latitude,
                        'lon' => $longitude,
                        'appid' => config('services.openweather.key'),
                        'units' => 'metric'
                    ]
                )->json();
            },
        );
    }

    public function getForecast(float $latitude, float $longitude) : array
    {
        return Cache::remember(
            "forecast_{$latitude}_{$longitude}",
            now()->addMinutes(10),
            function () use ($latitude, $longitude) {
                return Http::get(
                    config('services.openweather.base_url').'/data/2.5/forecast',
                    [
                        'lat' => $latitude,
                        'lon' => $longitude,
                        'appid' => config('services.openweather.key'),
                        'units' => 'metric'
                    ]
                )->json();
            }
        );
    }

}
