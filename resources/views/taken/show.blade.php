<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $taak->Titel }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('taken.edit', $taak) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Bewerken
                </a>
                <a href="{{ route('taken.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Terug
                </a>
            </div>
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
                    <div class="grid gap-6 md:grid-cols-2">
                        <!-- Taak informatie -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Taak Details</h3>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Titel:</label>
                                <p class="text-gray-900">{{ $taak->Titel }}</p>
                            </div>

                            @if($taak->Omschrijving)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Omschrijving:</label>
                                <p class="text-gray-900">{{ $taak->Omschrijving }}</p>
                            </div>
                            @endif

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status:</label>
                                <div class="flex items-center gap-2">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm
                                        {{ $taak->Status === 'todo' ? 'bg-gray-200 text-gray-800' : '' }}
                                        {{ $taak->Status === 'in_progress' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $taak->Status === 'done' ? 'bg-green-200 text-green-800' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $taak->Status)) }}
                                    </span>
                                    <form action="{{ route('taken.toggle-status', $taak) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-1 px-2 rounded">
                                            Wijzig Status
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prioriteit:</label>
                                <span class="
                                    {{ $taak->Prioriteit === 'hoog' ? 'text-red-600 font-semibold' : '' }}
                                    {{ $taak->Prioriteit === 'normaal' ? 'text-yellow-600' : '' }}
                                    {{ $taak->Prioriteit === 'laag' ? 'text-green-600' : '' }}">
                                    {{ ucfirst($taak->Prioriteit) }}
                                </span>
                            </div>

                            @if($taak->categorie)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Categorie:</label>
                                <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                                    {{ $taak->categorie->Naam }}
                                </span>
                            </div>
                            @endif

                            @if($taak->Startdatum || $taak->Einddatum)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Datums:</label>
                                @if($taak->Startdatum)
                                    <p class="text-sm">Startdatum: {{ $taak->Startdatum->format('d-m-Y') }}</p>
                                @endif
                                @if($taak->Einddatum)
                                    <p class="text-sm">Einddatum: {{ $taak->Einddatum->format('d-m-Y') }}</p>
                                @endif
                            </div>
                            @endif

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Aangemaakt:</label>
                                <p class="text-sm text-gray-600">{{ $taak->AangemaaktDatum->format('d-m-Y H:i') }}</p>
                            </div>
                        </div>

                        <!-- Subtaken sectie -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Subtaken</h3>
                            
                            @if($taak->subtaken->count() > 0)
                                <div class="space-y-2">
                                    @foreach($taak->subtaken->where('IsActief', true) as $subtaak)
                                        <div class="flex items-center gap-2 p-2 bg-gray-50 rounded">
                                            <input type="checkbox" {{ $subtaak->IsVoltooid ? 'checked' : '' }} disabled class="h-4 w-4">
                                            <span class="{{ $subtaak->IsVoltooid ? 'line-through text-gray-500' : '' }}">
                                                {{ $subtaak->Titel }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                                
                                @php
                                    $totaal = $taak->subtaken->where('IsActief', true)->count();
                                    $voltooid = $taak->subtaken->where('IsActief', true)->where('IsVoltooid', true)->count();
                                    $percentage = $totaal > 0 ? round(($voltooid / $totaal) * 100) : 0;
                                @endphp
                                
                                <div class="mt-4">
                                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                                        <span>Voortgang</span>
                                        <span>{{ $voltooid }}/{{ $totaal }} ({{ $percentage }}%)</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 italic">Geen subtaken toegevoegd</p>
                            @endif
                        </div>
                    </div>

                    <!-- Acties -->
                    <div class="mt-6 pt-6 border-t">
                        <div class="flex gap-4">
                            <a href="{{ route('taken.edit', $taak) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Bewerken
                            </a>
                            <form action="{{ route('taken.destroy', $taak) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze taak wilt verwijderen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>