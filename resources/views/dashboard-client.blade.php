<x-app-layout>
    <x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Client - {{ Auth::user()->ville }}
            </h2>
            
            <!-- Bouton Déconnexion Niawalma -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">
                    Se déconnecter
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        // ... ton code actuel
    </div>
</x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Bienvenue {{ Auth::user()->name }} 👋 
                    <br><br>
                    <b>Téléphone :</b> {{ Auth::user()->telephone }}
                    <br><b>Role :</b> {{ Auth::user()->role }}
                    <br><b>Ville :</b> {{ Auth::user()->ville }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>