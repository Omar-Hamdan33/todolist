<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Nieuwe Categorie Aanmaken') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('categorieen.store') }}">
                        @csrf

                        <!-- Naam -->
                        <div class="mb-4">
                            <label for="Naam" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Naam</label>
                            <input type="text" name="Naam" id="Naam" value="{{ old('Naam') }}" 
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white" 
                                   required maxlength="120">
                            @error('Naam')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kleur -->
                        <div class="mb-4">
                            <label for="kleur_hex" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kleur (optioneel)</label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="kleur_hex" id="kleur_hex" value="{{ old('kleur_hex', '#3B82F6') }}" 
                                       class="h-10 w-16 border border-gray-300 dark:border-gray-600 rounded cursor-pointer">
                                <input type="text" name="kleur_hex_text" id="kleur_hex_text" value="{{ old('kleur_hex', '#3B82F6') }}" 
                                       class="block w-24 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white" 
                                       pattern="^#[0-9A-Fa-f]{6}$" placeholder="#3B82F6">
                            </div>
                            @error('kleur_hex')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Opmerking -->
                        <div class="mb-6">
                            <label for="Opmerking" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Opmerking (optioneel)</label>
                            <textarea name="Opmerking" id="Opmerking" rows="3" maxlength="255"
                                      class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('Opmerking') }}</textarea>
                            @error('Opmerking')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Categorie Aanmaken
                            </button>
                            <a href="{{ route('categorieen.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuleren
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sync color picker with text input
        const colorPicker = document.getElementById('kleur_hex');
        const colorText = document.getElementById('kleur_hex_text');
        
        colorPicker.addEventListener('input', function() {
            colorText.value = this.value.toUpperCase();
        });
        
        colorText.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                colorPicker.value = this.value;
            }
        });
        
        // Set the hidden input to the text value on form submit
        document.querySelector('form').addEventListener('submit', function() {
            colorPicker.name = '';
            colorText.name = 'kleur_hex';
        });
    </script>
</x-app-layout>