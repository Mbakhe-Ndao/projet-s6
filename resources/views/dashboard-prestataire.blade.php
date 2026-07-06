<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Prestataire
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Bienvenue {{ Auth::user()->name }} 🛠️
                    <br><br>
                    <b>Spécialité :</b> {{ Auth::user()->specialite ?? 'Non renseignée' }}
                    <br><b>Ville :</b> {{ Auth::user()->ville }}
                    <br><b>Tel :</b> {{ Auth::user()->telephone }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>