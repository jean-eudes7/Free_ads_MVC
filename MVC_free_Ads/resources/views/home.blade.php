<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Laravel Pur</title>
    <meta name="description" content="Bienvenue sur AnnoncesBénin — la plateforme de confiance pour publier et découvrir les meilleures annonces au Bénin. Créez, vendez et trouvez tout ce dont vous avez besoin facilement.">
    <meta name="keywords" content="Annonces Bénin, petites annonces, vendre, acheter, emploi, immobilier, services, produits, Bénin, Cotonou">
    <meta name="author" content="Jean Eudes Dagnon">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes slideFade {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slideFade { animation: slideFade 0.3s ease forwards; }
    </style>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
            if (!menu.classList.contains('hidden')) {
                menu.classList.add('animate-slideFade');
            } else {
                menu.classList.remove('animate-slideFade');
            }
        }
    </script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen flex flex-col font-sans relative">

    <!-- 🌟 Navbar -->
    <nav class="bg-white bg-opacity-20 backdrop-blur-lg shadow-lg sticky top-0 z-50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            <a href="/" class="text-white text-2xl font-extrabold tracking-wide hover:text-yellow-300 transition">
                <span class="text-yellow-400">Annonces Bénin</span> 
            </a>

            <button onclick="toggleMenu()" class="md:hidden text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>

            <div class="hidden md:flex items-center gap-6 text-white font-medium">
                <a href="/" class="hover:text-yellow-300 transition">Accueil</a>
                <a href="{{ route('ads.create') }}" class="hover:text-yellow-300 transition">Créer une annonce</a>
                <a href="{{ route('ads.index') }}" class="hover:text-yellow-300 transition">Voir les annonces</a>
                <a href="{{ route('profile') }}" class="hover:text-yellow-300 transition">Profil</a>
                <a href="{{ route('logout') }}" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-4 rounded-full transition-transform transform hover:scale-105">
                    Déconnexion
                </a>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white bg-opacity-10 backdrop-blur-md border-t border-white/10">
            <div class="flex flex-col items-center text-white space-y-4 py-4 animate-slideFade">
                <a href="/" class="hover:text-yellow-300 transition">Accueil</a>
                <a href="{{ route('ads.create') }}" class="hover:text-yellow-300 transition">Créer une annonce</a>
                <a href="{{ route('ads.index') }}" class="hover:text-yellow-300 transition">Voir les annonces</a>
                <a href="{{ route('profile') }}" class="hover:text-yellow-300 transition">Profil</a>
                <a href="{{ route('logout') }}" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-6 rounded-full transition-transform transform hover:scale-105">
                    Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <!-- 🏠 Contenu principal -->
    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-3xl shadow-2xl p-12 max-w-lg w-full text-center relative z-10">
            <h1 class="text-4xl font-extrabold text-white mb-6 animate-bounce">
                Bienvenue, {{ auth()->user()->login }} !
            </h1>
            
            <p class="text-white text-lg mb-8">
                Tu es connecté avec succès. Profite de ton espace sécurisé !
            </p>

            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('ads.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-6 rounded-full transition-transform transform hover:scale-105 shadow-lg">
                    📝 Créer une annonce
                </a>
                <a href="{{ route('ads.index') }}" class="bg-green-400 hover:bg-green-500 text-white font-bold py-2 px-6 rounded-full transition-transform transform hover:scale-105 shadow-lg">
                    🔍 Voir les annonces
                </a>
            </div>

            <div class="mt-10">
                <p class="text-white opacity-80">🌟 Reste motivé et profite bien de ton espace ! 🌟</p>
            </div>
        </div>
    </main>

    <!-- 🌈 Effets de fond -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="w-72 h-72 bg-blue-400 rounded-full opacity-30 absolute animate-ping" style="top: -50px; left: -50px;"></div>
        <div class="w-96 h-96 bg-indigo-400 rounded-full opacity-20 absolute animate-pulse" style="bottom: -100px; right: -100px;"></div>
        <div class="w-80 h-80 bg-orange-300 rounded-full opacity-20 absolute animate-ping" style="top: 200px; right: -80px;"></div>
        <div class="w-40 h-40 bg-pink-400 rounded-full opacity-25 absolute" style="bottom: 150px; left: 100px;"></div>
    </div>

    <!-- 💼 Footer semi-transparent -->
    <footer class="bg-purple-950 bg-opacity-60 backdrop-blur-md text-gray-200 py-10 mt-4">
        <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg font-semibold mb-4">À propos</h3>
                <p class="text-sm leading-relaxed">
                    Annonces Bénin est la première plateforme béninoise dédiée à la vente, l’achat et la découverte d’opportunités locales.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Liens utiles</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('ads.index') }}" class="hover:underline">Toutes les annonces</a></li>
                    <li><a href="{{ route('ads.create') }}" class="hover:underline">Poster une annonce</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Contact</h3>
                <p class="text-sm">
                    📧 <a href="mailto:dagnonjeaneudes9@gmail.com" class="underline">dagnonjeaneudes9@gmail.com</a><br>
                    ☎️ +229 69 84 36 18
                </p>
            </div>
        </div>

        <div class="text-center text-sm text-gray-400 mt-8 border-t border-gray-700 pt-4">
            © {{ date('Y') }} Jean Eudes Dagnon — Tous droits réservés.
        </div>
    </footer>

</body>
</html>
