<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title>Modifier une annonce | HEVIOXO Market</title>
    <meta name="description" content="Modifie ton annonce sur HEVIOXO Market. Mets à jour le titre, le prix, la photo ou la description de ton annonce en quelques clics.">
    <meta name="keywords" content="modifier annonce, HEVIOXO, petites annonces, Cotonou, Bénin, vendre, acheter, mise à jour">
    <meta name="author" content="Jean Eudes Dagnon">
    <meta property="og:title" content="Modifier une annonce | HEVIOXO Market">
    <meta property="og:description" content="Mets à jour ton annonce sur HEVIOXO Market et continue de vendre facilement au Bénin.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/seo-banner.jpg') }}">
    <meta name="robots" content="index, follow">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-indigo-600 via-blue-500 to-purple-600 min-h-screen flex flex-col items-center justify-between font-sans">

    <!-- Contenu principal -->
    <main class="flex-grow flex items-center justify-center w-full px-4 py-10">
        <div class="bg-white bg-opacity-10 backdrop-blur-2xl rounded-3xl shadow-2xl p-10 max-w-lg w-full border border-white/20">
            <!-- Titre -->
            <h1 class="text-4xl font-extrabold text-white text-center mb-8 drop-shadow-lg">✏️ Modifier mon annonce</h1>

            <!-- Messages d’erreurs -->
            @if($errors->any())
                <div class="bg-red-600 bg-opacity-80 text-white py-3 px-4 rounded-lg mb-6 shadow-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>⚠️ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulaire -->
            <form method="POST" action="{{ route('ads.update', $ad->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-white mb-2 font-semibold">Titre</label>
                    <input type="text" name="title" value="{{ old('title', $ad->title) }}"
                           class="w-full px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 outline-none focus:ring-2 focus:ring-green-400 transition">
                </div>

                <div>
                    <label class="block text-white mb-2 font-semibold">Catégorie</label>
                    <input type="text" name="category" value="{{ old('category', $ad->category) }}"
                           class="w-full px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 outline-none focus:ring-2 focus:ring-green-400 transition">
                </div>

                <div>
                    <label class="block text-white mb-2 font-semibold">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 outline-none focus:ring-2 focus:ring-green-400 transition">{{ old('description', $ad->description) }}</textarea>
                </div>

                <div class="flex gap-4">
                    <div class="w-1/2">
                        <label class="block text-white mb-2 font-semibold">Prix (F)</label>
                        <input type="number" name="price" value="{{ old('price', $ad->price) }}"
                               class="w-full px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>

                    <div class="w-1/2">
                        <label class="block text-white mb-2 font-semibold">Localisation</label>
                        <input type="text" name="location" value="{{ old('location', $ad->location) }}"
                               class="w-full px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-white mb-2 font-semibold">Photo actuelle</label>
                    <img src="{{ asset('storage/' . $ad->photo) }}" alt="Photo actuelle" class="rounded-xl shadow-lg mb-4 w-full h-48 object-cover">
                    
                    <label class="block text-white mb-2 font-semibold">Changer la photo</label>
                    <input type="file" name="photo"
                           class="w-full text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 
                                  file:text-sm file:font-semibold file:bg-green-500 file:text-white hover:file:bg-green-600 transition">
                </div>

                <button type="submit"
                        class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl shadow-lg transition-transform transform hover:scale-105 hover:shadow-2xl">
                    💾 Enregistrer les modifications
                </button>
            </form>

            <!-- Bouton retour -->
            <a href="{{ route('ads.index') }}" 
               class="mt-8 block text-center text-white underline hover:text-green-300 transition">
                ⬅️ Retour à mes annonces
            </a>
        </div>
    </main>

    <!-- Footer SEO -->
   <!-- Footer moderne et responsive -->
<footer class="bg-white/10 backdrop-blur-xl border border-white/20 text-gray-200 py-12 mt-10 relative overflow-hidden">
    <!-- Cercles décoratifs animés -->
    <div class="absolute -top-16 -left-16 w-72 h-72 bg-purple-500/20 rounded-full animate-ping"></div>
    <div class="absolute -bottom-20 -right-16 w-96 h-96 bg-indigo-400/20 rounded-full animate-pulse"></div>
    <div class="absolute top-1/3 right-0 w-64 h-64 bg-green-400/10 rounded-full animate-bounce"></div>

    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 relative z-10">
        <!-- À propos -->
        <div>
            <h3 class="text-lg font-semibold mb-4">À propos</h3>
            <p class="text-sm leading-relaxed">
                AnnoncesBénin est la première plateforme béninoise dédiée à la vente, l’achat et la découverte d’opportunités locales.  
                Trouvez ou postez votre annonce en quelques clics !
            </p>
        </div>

        <!-- Liens utiles -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Liens utiles</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('ads.index') }}" class="hover:underline hover:text-green-400 transition duration-300">Toutes les annonces</a></li>
                <li><a href="{{ route('ads.create') }}" class="hover:underline hover:text-green-400 transition duration-300">Poster une annonce</a></li>
                <li><a href="{{ route('ads.index') }}" class="hover:underline hover:text-green-400 transition duration-300">Catégories</a></li>
            </ul>
        </div>

        <!-- Contact & réseaux sociaux -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Contact</h3>
            <p class="text-sm mb-4">
                📧 <a href="mailto:dagnonjeaneudes9@gmail.com" class="underline hover:text-green-400 transition duration-300">dagnonjeaneudes9@gmail.com</a><br>
                ☎️ +229 69 84 36 18
            </p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-green-400 transition duration-300" aria-label="Facebook">
                    <svg class="w-6 h-6 fill-current hover:scale-125 transition-transform duration-300" viewBox="0 0 24 24">
                        <path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.988h-2.54v-2.89h2.54v-2.207c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562v1.88h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-green-400 transition duration-300" aria-label="Twitter">
                    <svg class="w-6 h-6 fill-current hover:scale-125 transition-transform duration-300" viewBox="0 0 24 24">
                        <path d="M22.46 6c-.77.34-1.6.57-2.46.67a4.26 4.26 0 001.88-2.36c-.82.49-1.73.85-2.7 1.04a4.25 4.25 0 00-7.24 3.88A12.06 12.06 0 013 4.79a4.25 4.25 0 001.32 5.67 4.21 4.21 0 01-1.93-.53v.05a4.25 4.25 0 003.41 4.16 4.28 4.28 0 01-1.92.07 4.26 4.26 0 003.97 2.95A8.52 8.52 0 012 19.54a12.03 12.03 0 006.29 1.84c7.55 0 11.68-6.25 11.68-11.67 0-.18-.01-.36-.02-.54A8.36 8.36 0 0022.46 6z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-green-400 transition duration-300" aria-label="Instagram">
                    <svg class="w-6 h-6 fill-current hover:scale-125 transition-transform duration-300" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.796.24 2.217.403.538.2.926.44 1.33.844.404.404.644.792.844 1.33.163.421.35 1.047.403 2.217.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.24 1.796-.403 2.217a3.784 3.784 0 01-.844 1.33 3.784 3.784 0 01-1.33.844c-.421.163-1.047.35-2.217.403-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.796-.24-2.217-.403a3.784 3.784 0 01-1.33-.844 3.784 3.784 0 01-.844-1.33c-.163-.421-.35-1.047-.403-2.217-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.24-1.796.403-2.217a3.784 3.784 0 01.844-1.33 3.784 3.784 0 011.33-.844c.421-.163 1.047-.35 2.217-.403C8.416 2.175 8.796 2.163 12 2.163zm0-2.163C8.741 0 8.332.012 7.052.07 5.775.128 4.868.308 4.052.545c-.836.242-1.546.567-2.242 1.263a5.964 5.964 0 00-1.263 2.242C.308 5.132.128 6.039.07 7.317.012 8.597 0 9.006 0 12c0 2.994.012 3.403.07 4.683.058 1.278.238 2.185.545 3.001.242.836.567 1.546 1.263 2.242a5.964 5.964 0 002.242 1.263c.816.307 1.723.487 3.001.545 1.28.058 1.689.07 4.683.07s3.403-.012 4.683-.07c1.278-.058 2.185-.238 3.001-.545a5.964 5.964 0 002.242-1.263 5.964 5.964 0 001.263-2.242c.307-.816.487-1.723.545-3.001.058-1.28.07-1.689.07-4.683s-.012-3.403-.07-4.683c-.058-1.278-.238-2.185-.545-3.001a5.964 5.964 0 00-1.263-2.242 5.964 5.964 0 00-2.242-1.263c-.816-.307-1.723-.487-3.001-.545C15.403.012 14.994 0 12 0z"/><path d="M12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998z"/><circle cx="18.406" cy="5.594" r="1.44"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="text-center text-sm text-gray-400 mt-10 border-t border-gray-700 pt-4 relative z-10">
        © {{ date('Y') }} Jean Eudes Dagnon — Tous droits réservés.
    </div>
</footer>



    <!-- Effets décoratifs -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="w-72 h-72 bg-indigo-400 rounded-full opacity-30 absolute animate-ping" style="top: -40px; left: -40px;"></div>
        <div class="w-96 h-96 bg-purple-400 rounded-full opacity-20 absolute animate-pulse" style="bottom: -100px; right: -80px;"></div>
        <div class="w-64 h-64 bg-blue-300 rounded-full opacity-10 absolute animate-bounce" style="top: 200px; right: -50px;"></div>
    </div>
</body>
</html>
