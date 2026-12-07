<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Services\OpenWeatherService;
use App\Models\Place;
use Illuminate\Support\Str;

class PlaceController extends Controller
{
    //
    public function index(Request $request): View
    {
        $places = $request->user()->places;

        return view('places.index', [
            'places' => $places,
        ]);
    }


    public function store(Request $request, OpenWeatherService $openWeather): RedirectResponse
    {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:255'],
        ]);

        $coordinates = $openWeather->findCoordinates($validated['city']);

        if ($coordinates === null) {
            return back()
                ->withInput()
                ->withErrors(['city' => 'Cette ville est introuvable.']);
        }

        $slug = Str::slug($coordinates['name'] . '-' . $coordinates['country']);

        $place = Place::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $coordinates['name'],
                'latitude' => (float) $coordinates['lat'],
                'longitude' => (float) $coordinates['lon'],
            ]
        );

        $request->user()->places()->syncWithoutDetaching([
            $place->id => [
                'is_favorite' => false,
                'send_forecast' => false,
            ],
        ]);

        return back()->with('status', 'Ville ajoutée à tes villes.');
    }



    public function destroy(Request $request, Place $place): RedirectResponse
    {
        $request->user()->places()->detach($place->id);

        return redirect()
            ->route('places.index')
            ->with('status', 'Ville retirée de ta liste.');
    }

}