<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niawalma Tech - Kaay Ñiaw Lú</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="max-w-6xl mx-auto p-4">
        <!-- Header -->
        <div class="border-2 border-amber-400 rounded-2xl p-4 mb-6">
            <div class="flex justify-between items-center">
            <img src="{{ asset('images/logo-niamala.png') }}" alt="Logo">
                <div class="flex gap-2">
                    <a href="#" class="bg-black text-white px-4 py-2 rounded-full text-sm font-bold">ACCUEIL</a>
                    <a href="#" class="bg-black text-white px-4 py-2 rounded-full text-sm font-bold">A PROPOS</a>
                    <a href="#" class="bg-black text-white px-4 py-2 rounded-full text-sm font-bold">CONTACT</a>
                </div>
                <a href="{{ route('login') }}" class="bg-amber-400 hover:bg-amber-500 text-black px-6 py-2 rounded-full text-sm font-bold">
                    Se connecter
                </a>
            </div>
        </div>
<main class="max-w-6xl mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row items-center gap-8">
        
        <!-- Texte Gauche -->
        <div class="w-full md:w-1/2">
            <h1 class="text-4xl md:text-5xl font-bold text-amber-600 mb-4">
                LA COUTURE SENEGALAISE, SUR MESURE, EN UN CLIC.
            </h1>
            <p class="text-gray-600 mb-6">
                Découvrez nos tailleurs artisans. Commandez des tenues uniques.
            </p>
            <a href="{{ route('login') }}" class="bg-amber-400 hover:bg-amber-500 text-white px-6 py-3 rounded-lg font-bold">
                Trouver un artisan >
            </a>
        </div>

        <!-- Image Droite -->
        <div class="w-full md:w-1/2">
            <img src="{{ asset('images/couple-boubou.png') }}" alt="Couple en Boubou" class="rounded-2xl shadow-lg w-full">
        </div>

    </div>
</main>
        <!-- Hero -->
        <div class="border-2 border-amber-400 rounded-2xl p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h1 class="text-4xl font-bold text-amber-500 mb-4">
                        LA COUTURE<br>SENEGALAISE, SUR<br>MESURE, EN UN CLIC.
                    </h1>
                    <p class="text-black font-semibold mb-6">
                        Découvrez nos tailleurs artisans.<br>Commandez des tenues uniques.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center bg-amber-400 hover:bg-amber-500 text-black px-8 py-4 rounded-full text-lg font-bold">
                        Trouver un artisan <span class="ml-2">></span>
                    </a>
                </div>
                <div>
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-10">
                </div>
            </div>
        </div>
    </div>
</body>
</html>