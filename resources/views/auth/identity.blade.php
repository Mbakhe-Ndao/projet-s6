<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans" style="background-color: #F5F1E8;">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            <!-- Colonne Logo - FOND BLANC MAINTENANT -->
            <div class="bg-white flex flex-col items-center justify-center p-10 border-r border-gray-200">
                <img src="{{ asset('images/logo-niamala.png') }}" alt="KN" class="w-40 mb-4">
                <p class="text-[#D4AF37] text-lg font-light tracking-wider">< Kaay ñaw lu ></p>
            </div>
            
            <!-- Colonne Choix -->
            <div class="p-8 md:p-12 relative">
                <a href="{{ url('/') }}" class="absolute top-6 left-6 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div class="border-2 border-[#D4AF37] rounded-xl p-8 mt-8">
                    <h2 class="text-3xl text-[#D4AF37] text-center font-serif mb-2">Inscription Identité</h2>
                    <p class="text-gray-500 text-center mb-8">Choisissez votre type de compte</p>
                    
                    <form method="GET" action="{{ route('register') }}">
                        <div class="border border-[#D4AF37] rounded-lg p-6 mb-6">
                            <p class="text-gray-600 text-center mb-4">Vous vous inscrivez en tant que ?</p>
                            <div class="flex justify-center gap-8">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="role" value="tailleur" class="form-radio text-[#D4AF37] focus:ring-[#D4AF37]" checked>
                                    <span class="ml-2 text-gray-700 font-semibold">TAILLEUR</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="role" value="client" class="form-radio text-[#D4AF37] focus:ring-[#D4AF37]">
                                    <span class="ml-2 text-gray-700 font-semibold">CLIENT</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-[#D4AF37] text-white font-bold py-3 rounded-lg hover:bg-[#C19B2C] transition duration-200">
                            Continuer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>