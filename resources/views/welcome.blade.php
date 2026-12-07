<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Météo
        </h2>
    </x-slot>

    <main class="py-12 text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p>Bienvenue sur votre application météo.</p>
            <p><a class="text-white underline" href="{{ route('weather.index') }}">Rechercher la météo d’une ville</a></p>
        </div>
    </main>
</x-app-layout>
