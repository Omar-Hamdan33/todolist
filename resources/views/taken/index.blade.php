<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Mijn Taken') }}
            </h2>
            <a href="{{ route('taken.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nieuwe Taak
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
                    @if($taken->count() > 0)
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($taken as $taak)
                                <div class="border rounded-lg p-4 {{ $taak->Status === 'done' ? 'bg-green-50' : ($taak->Status === 'in_progress' ? 'bg-yellow-50' : 'bg-gray-50') }}">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-semibold text-lg">{{ $taak->Titel }}</h3>
                                        <div class="flex gap-2">
                                            <form action="{{ route('taken.toggle-status', $taak) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-sm px-2 py-1 rounded 
                                                    {{ $taak->Status === 'todo' ? 'bg-gray-200 text-gray-800' : '' }}
                                                    {{ $taak->Status === 'in_progress' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                                    {{ $taak->Status === 'done' ? 'bg-green-200 text-green-800' : '' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $taak->Status)) }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    
                                    @if($taak->Omschrijving)
                                        <p class="text-gray-600 mb-2">{{ $taak->Omschrijving }}</p>
                                    @endif

                                    @if($taak->categorie)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mb-2">
                                            {{ $taak->categorie->Naam }}
                                        </span>
                                    @endif

                                    <div class="text-sm text-gray-500 mb-2">
                                        Prioriteit: 
                                        <span class="
                                            {{ $taak->Prioriteit === 'hoog' ? 'text-red-600 font-semibold' : '' }}
                                            {{ $taak->Prioriteit === 'normaal' ? 'text-yellow-600' : '' }}
                                            {{ $taak->Prioriteit === 'laag' ? 'text-green-600' : '' }}">
                                            {{ ucfirst($taak->Prioriteit) }}
                                        </span>
                                    </div>

                                    @if($taak->Einddatum)
                                        <div class="text-sm text-gray-500 mb-3">
                                            Einddatum: {{ $taak->Einddatum->format('d-m-Y') }}
                                        </div>
                                    @endif

                                    <div class="flex gap-2 mt-3">
                                        <a href="{{ route('taken.show', $taak) }}" class="text-blue-600 hover:text-blue-800 text-sm">Bekijken</a>
                                        <a href="{{ route('taken.edit', $taak) }}" class="text-green-600 hover:text-green-800 text-sm">Bewerken</a>
                                        <form action="{{ route('taken.destroy', $taak) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze taak wilt verwijderen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Verwijderen</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Je hebt nog geen taken aangemaakt.</p>
                            <a href="{{ route('taken.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Maak je eerste taak aan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>