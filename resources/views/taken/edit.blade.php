<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Taak Bewerken') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('taken.update', $taak) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="Titel" class="block text-sm font-medium text-gray-700 mb-2">Titel *</label>
                            <input type="text" id="Titel" name="Titel" value="{{ old('Titel', $taak->Titel) }}" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @error('Titel')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="Omschrijving" class="block text-sm font-medium text-gray-700 mb-2">Omschrijving</label>
                            <textarea id="Omschrijving" name="Omschrijving" rows="3" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('Omschrijving', $taak->Omschrijving) }}</textarea>
                            @error('Omschrijving')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="CategorieId" class="block text-sm font-medium text-gray-700 mb-2">Categorie</label>
                            <select id="CategorieId" name="CategorieId" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Geen categorie</option>
                                @foreach($categorieen as $categorie)
                                    <option value="{{ $categorie->Id }}" {{ old('CategorieId', $taak->CategorieId) == $categorie->Id ? 'selected' : '' }}>
                                        {{ $categorie->Naam }}
                                    </option>
                                @endforeach
                            </select>
                            @error('CategorieId')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="Status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="Status" name="Status" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="todo" {{ old('Status', $taak->Status) == 'todo' ? 'selected' : '' }}>Te doen</option>
                                <option value="in_progress" {{ old('Status', $taak->Status) == 'in_progress' ? 'selected' : '' }}>Bezig</option>
                                <option value="done" {{ old('Status', $taak->Status) == 'done' ? 'selected' : '' }}>Klaar</option>
                            </select>
                            @error('Status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="Prioriteit" class="block text-sm font-medium text-gray-700 mb-2">Prioriteit</label>
                            <select id="Prioriteit" name="Prioriteit" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="laag" {{ old('Prioriteit', $taak->Prioriteit) == 'laag' ? 'selected' : '' }}>Laag</option>
                                <option value="normaal" {{ old('Prioriteit', $taak->Prioriteit) == 'normaal' ? 'selected' : '' }}>Normaal</option>
                                <option value="hoog" {{ old('Prioriteit', $taak->Prioriteit) == 'hoog' ? 'selected' : '' }}>Hoog</option>
                            </select>
                            @error('Prioriteit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="Startdatum" class="block text-sm font-medium text-gray-700 mb-2">Startdatum</label>
                                <input type="date" id="Startdatum" name="Startdatum" value="{{ old('Startdatum', $taak->Startdatum?->format('Y-m-d')) }}" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('Startdatum')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="Einddatum" class="block text-sm font-medium text-gray-700 mb-2">Einddatum</label>
                                <input type="date" id="Einddatum" name="Einddatum" value="{{ old('Einddatum', $taak->Einddatum?->format('Y-m-d')) }}" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('Einddatum')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Taak Bijwerken
                            </button>
                            <a href="{{ route('taken.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuleren
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>