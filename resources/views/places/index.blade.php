<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Mes villes
        </h2>
    </x-slot>


    <main class="text-white">
        @if (session('status'))
            <p class="mb-4">{{ session('status') }}</p>
        @endif
        @forelse ($places as $place)
            <div>
                <span>{{ $place->name }}</span>

                <form method="POST" action="{{ route('places.destroy', $place) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="text-white underline">
                        Retirer
                    </button>
                </form>
            </div>
        @empty
            <p>Aucune ville enregistrée pour le moment.</p>
        @endforelse
    </main>

</x-app-layout>