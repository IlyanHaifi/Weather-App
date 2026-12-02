<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenWeatherService;
use Illuminate\View\View;

class WeatherController extends Controller
{
    //
    public function index(Request $request, OpenWeatherService $openWeather): View
    {
        $data = [
            'city' => null,
            'coordinates' => null,
            'weather' => null,
            'forecast' => null,
            'notFound' => false,
        ];

        if (! $request->filled('city')) {
            return view('weather.index', $data);
        }

        $validated = $request->validate([
            'city' => ['required', 'string', 'max:255'],
        ]);

        $city = $validated['city'];
        $coordinates = $openWeather->findCoordinates($city);

        if ($coordinates === null) {
            $data['city'] = $city;
            $data['notFound'] = true;

            return view('weather.index', $data);
        }

        $latitude = (float) $coordinates['lat'];
        $longitude = (float) $coordinates['lon'];

        $data['city'] = $city;
        $data['coordinates'] = $coordinates;
        $data['weather'] = $openWeather->getWeather($latitude, $longitude);
        $data['forecast'] = $openWeather->getForecast($latitude, $longitude);

        return view('weather.index', $data);
    }
}
