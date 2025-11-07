<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ad->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-100 min-h-screen font-sans flex items-center justify-center py-12">

<div class="container mx-auto px-6">
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-white/30 backdrop-blur-xl animate-fadeIn max-w-2xl mx-auto">
        <!-- Image -->
        <div class="relative w-full h-72 overflow-hidden">
            <img src="{{ asset('storage/'.$ad->photo) }}" 
                 alt="{{ $ad->title }}" 
                 class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute bottom-0 left-0 bg-gradient-to-t from-black/50 to-transparent w-full p-4">
                <h1 class="text-3xl font-bold text-white truncate">{{ $ad->title }}</h1>
                <p class="text-white/80 text-sm">{{ $ad->category }} • {{ $ad->location }}</p>
            </div>
        </div>

        <!-- Contenu -->
        <div class="p-6">
            <p class="text-gray-900/90 text-lg leading-relaxed">{{ $ad->description }}</p>
            <p class="mt-4 font-bold text-indigo-600 text-2xl">{{ number_format($ad->price, 2, ',', ' ') }} €</p>

            @if(Auth::id() === $ad->user_id)
            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <a href="{{ route('ads.edit', $ad) }}" 
                   class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-xl shadow-lg text-center transition-transform transform hover:scale-105">
                   Modifier
                </a>

                <form method="POST" action="{{ route('ads.destroy', $ad) }}" 
                      onsubmit="return confirm('⚠️ Supprimer cette annonce ?');" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl shadow-lg transition-transform transform hover:scale-105">
                        Supprimer
                    </button>
                </form>
            </div>
            @endif

            <a href="{{ route('ads.index') }}" 
               class="mt-6 inline-block text-indigo-700 font-semibold underline hover:text-indigo-900 transition-colors">
               🏠 Retour aux annonces
            </a>
        </div>
    </div>
</div>


<!-- Animation fade-in Tailwind -->
<style>
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.8s ease forwards;
}
</style>



</body>
</html>
