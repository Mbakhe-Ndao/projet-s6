<<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans" style="background-color: #F5F1E8;">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            <!-- Colonne Logo - FOND BLANC -->
            <div class="bg-white flex flex-col items-center justify-center p-10 border-r border-gray-200">
                <img src="{{ asset('images/logo-niamala.png') }}" alt="KN" class="w-40 mb-4">
                <p class="text-[#D4AF37] text-lg font-light tracking-wider">< Kaay ñaw lu ></p>
            </div>
            
            <!-- Colonne Formulaire -->
            <div class="p-8 md:p-12 relative">
                <a href="{{ url('/') }}" class="absolute top-6 left-6 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div class="border-2 border-[#D4AF37] rounded-xl p-8 mt-8">
                    <h2 class="text-3xl text-[#D4AF37] text-center font-serif mb-6">Se Connecter</h2>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Choix Tailleur / Client -->
                        <div class="flex justify-center gap-8 mb-6">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="role_login" value="tailleur" class="form-radio text-[#D4AF37] focus:ring-[#D4AF37]">
                                <span class="ml-2 text-gray-700">Je suis tailleur</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="role_login" value="client" class="form-radio text-[#D4AF37] focus:ring-[#D4AF37]" checked>
                                <span class="ml-2 text-gray-700">Je suis client</span>
                            </label>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <x-text-input id="email" class="block w-full rounded-md border-gray-300" type="email" name="email" :value="old('email')" required autofocus placeholder="Adresse mail" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <x-text-input id="password" class="block w-full rounded-md border-gray-300" type="password" name="password" required placeholder="Mot de passe" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="block mb-4">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#D4AF37] shadow-sm focus:ring-[#D4AF37]" name="remember">
                                <span class="ml-2 text-sm text-gray-600">Rester connecté</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-[#D4AF37] text-white font-bold py-3 rounded-lg hover:bg-[#C19B2C] transition duration-200">
                            Connexion
                        </button>

                        <div class="text-center mt-6">
                            <p class="text-sm text-gray-600">Vous n'avez pas de compte ?</p>
                            <a class="underline text-sm text-[#D4AF37] hover:text-[#C19B2C]" href="{{ route('register.identity') }}">
                                Inscrivez-vous
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>