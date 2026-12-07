<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Météo
        </h2>
    </x-slot>

    <main class="text-white">
        <form method="GET" action="{{ route('weather.index') }}">
            <label for="city">Ville :</label>
            <input id="city" name="city" type="text" class="bg-gray-800 text-white border-gray-600"
                value="{{ old('city', $city) }}" required>
            <button type="submit" class="bg-gray-700 text-white border border-gray-500 px-3 py-1">Rechercher</button>
        </form>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @if ($notFound)
            <p>Aucune ville trouvée pour « {{ $city }} ».</p>
        @endif

        @if ($weather)
            <section>
                <h2>Météo actuelle à {{ $coordinates['name'] }}, {{ $coordinates['country'] }}</h2>
                <p>Coordonnées : {{ $coordinates['lat'] }}, {{ $coordinates['lon'] }}</p>
                <p>Température : {{ $weather['main']['temp'] }} °C</p>
                <p>Température ressentie : {{ $weather['main']['feels_like'] }} °C</p>
                <p>Humidité : {{ $weather['main']['humidity'] }} %</p>
                <p>Description : {{ $weather['weather'][0]['description'] }}</p>
                <p>Vitesse du vent : {{ $weather['wind']['speed'] }} m/s</p>

            </section>
        @endif

        @auth
            <form method="POST" action="{{ route('places.store') }}">
                @csrf
                <input type="hidden" name="city" value="{{ $city }}">

                <button type="submit" class="bg-gray-700 text-white border border-gray-500 px-3 py-1">
                    Ajouter à mes villes
                </button>
            </form>

            @if (session('status'))
                <p>{{ session('status') }}</p>
            @endif
        @endauth

        @if ($forecast)
            <section>
                <h2>Prévisions</h2>

                @forelse (array_slice($forecast['list'] ?? [], 0, 5) as $entry)
                    <article>
                        <h3>{{ date('d/m/Y H:i', $entry['dt']) }}</h3>
                        <p>Température : {{ $entry['main']['temp'] }} °C</p>
                        <p>Description : {{ $entry['weather'][0]['description'] }}</p>
                        <p>Humidité : {{ $entry['main']['humidity'] }} %</p>
                    </article>
                @empty
                    <p>Aucune prévision disponible.</p>
                @endforelse
            </section>
        @endif
    </main>
</x-app-layout>