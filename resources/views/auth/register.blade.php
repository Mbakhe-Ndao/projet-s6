<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans" style="background-color: #F5F1E8;">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            <!-- Colonne Logo BLANCHE -->
            <div class="bg-white flex flex-col items-center justify-center p-10 border-r border-gray-200">
                <img src="{{ asset('images/logo-niamala.png') }}" alt="KN" class="w-40 mb-4">
                <p class="text-[#D4AF37] text-lg font-light tracking-wider">< Kaay ñaw lu ></p>
            </div>
            
            <!-- Colonne Formulaire -->
            <div class="p-8 md:p-12 relative">
                <a href="{{ route('register.identity') }}" class="absolute top-6 left-6 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div class="border-2 border-[#D4AF37] rounded-xl p-8 mt-8">
                    <h2 class="text-3xl text-[#D4AF37] text-center font-serif mb-2">S'inscrire</h2>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ request('role', 'client') }}">
                        
                        <!-- Le reste du formulaire change pas -->
                        <!-- 1. Nom complet -->
                        <p class="text-gray-600 text-sm mb-2 mt-4 font-semibold">1. Nom complet</p>
                        <div class="flex gap-3 mb-4">
                            <input id="first_name" class="block w-1/2 rounded-md border-gray-300" type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Prénom" />
                            <input id="name" class="block w-1/2 rounded-md border-gray-300" type="text" name="name" value="{{ old('name') }}" required placeholder="Nom" />
                        </div>

                        <!-- 2. Vos identifiants -->
                        <p class="text-gray-600 text-sm mb-2 mt-4 font-semibold">2. Vos identifiants</p>
                        <input id="email" class="block w-full rounded-md border-gray-300 mb-3" type="email" name="email" value="{{ old('email') }}" required placeholder="Adresse mail" />

                        <div class="flex gap-3 mb-3">
                            <input id="password" class="block w-1/2 rounded-md border-gray-300" type="password" name="password" required placeholder="Mot de passe" />
                            <input id="telephone" class="block w-1/2 rounded-md border-gray-300" type="text" name="telephone" value="{{ old('telephone') }}" required placeholder="Téléphone" />
                        </div>

                        <input id="password_confirmation" class="block w-full rounded-md border-gray-300 mb-4" type="password" name="password_confirmation" required placeholder="Confirmation" />

                        <!-- 3. Infos Tailleur -->
                        @if(request('role') == 'tailleur')
                        <p class="text-gray-600 text-sm mb-2 mt-4 font-semibold">3. Informations tailleur</p>
                        <input id="nom_atelier" class="block w-full rounded-md border-gray-300 mb-3" type="text" name="nom_atelier" placeholder="Nom de l'atelier" />
                        <input id="localisation" class="block w-full rounded-md border-gray-300 mb-3" type="text" name="localisation" placeholder="Localisation" />
                        <select id="specialites" name="specialites" class="block w-full rounded-md border-gray-300 mb-4">
                            <option value="">Spécialités</option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                            <option value="Enfant">Enfant</option>
                            <option value="Mixte">Mixte</option>
                        </select>

                        <!-- 4. Paramètres de Gestion -->
                        <p class="text-gray-600 text-sm mb-2 mt-4 font-semibold">4. Paramètres de Gestion & Capacité</p>
                        <input id="commandes_max" class="block w-full rounded-md border-gray-300 mb-3" type="number" name="commandes_max" placeholder="Commandes maximales par semaine" />
                        <input id="delai_moyen" class="block w-full rounded-md border-gray-300 mb-4" type="number" name="delai_moyen" placeholder="Délai moyen de confection en jours" />
                        @endif

                        <button type="submit" class="w-full bg-[#D4AF37] text-white font-bold py-3 rounded-lg hover:bg-[#C19B2C] transition duration-200 mt-4">
                            S'inscrire
                        </button>

                        <div class="text-center mt-6">
                            <p class="text-sm text-gray-600">Déjà un compte?</p>
                            <a class="underline text-sm text-[#D4AF37] hover:text-[#C19B2C]" href="{{ route('login') }}">
                                Se connecter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>