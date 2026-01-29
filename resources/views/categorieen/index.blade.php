<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Mijn Categorieën') }}
            </h2>
            <a href="{{ route('categorieen.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nieuwe Categorie
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($categorieen->count() > 0)
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($categorieen as $categorie)
                                <div class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            @if($categorie->kleur_hex)
                                                <div class="w-4 h-4 rounded-full" style="background-color: {{ $categorie->kleur_hex }}"></div>
                                            @endif
                                            <h3 class="font-semibold text-lg">{{ $categorie->Naam }}</h3>
                                        </div>
                                    </div>
                                    
                                    @if($categorie->Opmerking)
                                        <p class="text-gray-600 dark:text-gray-400 mb-2">{{ $categorie->Opmerking }}</p>
                                    @endif

                                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                        Taken: {{ $categorie->taken()->count() }}
                                    </div>

                                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        Aangemaakt: {{ $categorie->created_at->format('d-m-Y') }}
                                    </div>

                                    <div class="flex gap-2 mt-3">
                                        <a href="{{ route('categorieen.edit', $categorie) }}" class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 text-sm">Bewerken</a>
                                        <form action="{{ route('categorieen.destroy', $categorie) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze categorie wilt verwijderen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm">Verwijderen</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Je hebt nog geen categorieën aangemaakt.</p>
                            <a href="{{ route('categorieen.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Maak je eerste categorie aan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>