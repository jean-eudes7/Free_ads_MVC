<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', 'Plateforme d\'annonces au Bénin')</title>
    <meta name="description" content="@yield('meta_description', 'Trouvez ou postez vos meilleures annonces au Bénin : véhicules, téléphones, immobilier, et plus encore !')">
    <meta name="keywords" content="annonces, Bénin, Cotonou, véhicules, téléphones, immobilier, services, emplois">
    <meta name="author" content="Jean Eudes Dagnon">
    <meta name="robots" content="index, follow">

    <!-- Open Graph (Facebook, WhatsApp, etc.) -->
    <meta property="og:title" content="@yield('title', 'Plateforme d\'annonces au Bénin')">
    <meta property="og:description" content="@yield('meta_description', 'Achetez, vendez et découvrez des annonces près de chez vous au Bénin')">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/preview.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-purple-50 via-white to-indigo-50 min-h-screen flex flex-col">

    <!-- ✅ En-tête -->
    <header class="bg-purple-900 text-white shadow-lg py-4">
        <div class="container mx-auto flex justify-between items-center px-6">
            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide">
                🛍️ Annonces Bénin
            </a>

            @auth
                <a href="{{ route('ads.create') }}" 
                   class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                   + Poster une annonce
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="text-white hover:underline">
                   Se connecter
                </a>
            @endauth
        </div>
    </header>

    <!-- ✅ Contenu principal -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ✅ Footer SEO -->
    <footer class="bg-purple-950 text-gray-200 py-10 mt-10">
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
                    <li><a href="#" class="hover:underline">Conditions d’utilisation</a></li>
                    <li><a href="#" class="hover:underline">Confidentialité</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Contact</h3>
                <p class="text-sm">
                    📍 Cotonou, Bénin<br>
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
