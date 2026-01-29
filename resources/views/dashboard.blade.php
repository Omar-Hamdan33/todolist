<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <!-- Welkom kaart -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-2">Welkom, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Beheer je taken en blijf georganiseerd.</p>
                        <a href="{{ route('taken.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Bekijk Taken
                        </a>
                    </div>
                </div>

                <!-- Quick stats -->
                @php
                    $totalTaken = Auth::user()->taken()->actief()->nietVerwijderd()->count();
                    $todoTaken = Auth::user()->taken()->actief()->nietVerwijderd()->where('Status', 'todo')->count();
                    $inProgressTaken = Auth::user()->taken()->actief()->nietVerwijderd()->where('Status', 'in_progress')->count();
                    $doneTaken = Auth::user()->taken()->actief()->nietVerwijderd()->where('Status', 'done')->count();
                @endphp

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Statistieken</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span>Totaal taken:</span>
                                <span class="font-semibold">{{ $totalTaken }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Te doen:</span>
                                <span class="font-semibold text-gray-600">{{ $todoTaken }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Bezig:</span>
                                <span class="font-semibold text-yellow-600">{{ $inProgressTaken }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Klaar:</span>
                                <span class="font-semibold text-green-600">{{ $doneTaken }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Snelle acties -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Snelle Acties</h3>
                        <div class="space-y-2">
                            <a href="{{ route('taken.create') }}" class="block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                Nieuwe Taak
                            </a>
                            <a href="{{ route('taken.index') }}" class="block w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">
                                Alle Taken
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recente taken -->
            @php
                $recenteTaken = Auth::user()->taken()->actief()->nietVerwijderd()->with('categorie')->orderBy('AangemaaktDatum', 'desc')->take(5)->get();
            @endphp

            @if($recenteTaken->count() > 0)
            <div class="mt-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Recente Taken</h3>
                        <div class="space-y-3">
                            @foreach($recenteTaken as $taak)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                    <div>
                                        <h4 class="font-semibold">{{ $taak->Titel }}</h4>
                                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                            <span class="px-2 py-1 rounded text-xs
                                                {{ $taak->Status === 'todo' ? 'bg-gray-200 text-gray-800' : '' }}
                                                {{ $taak->Status === 'in_progress' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                                {{ $taak->Status === 'done' ? 'bg-green-200 text-green-800' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $taak->Status)) }}
                                            </span>
                                            @if($taak->categorie)
                                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $taak->categorie->Naam }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('taken.show', $taak) }}" class="text-blue-600 hover:text-blue-800">Bekijken</a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('taken.index') }}" class="text-blue-600 hover:text-blue-800">Alle taken bekijken →</a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
