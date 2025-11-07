<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen flex items-center justify-center font-sans">

    <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-3xl shadow-2xl p-8 w-full max-w-md text-white">
        <h1 class="text-3xl font-bold text-center mb-6">👤 Mon Profil</h1>

        @if(session('success'))
            <div class="bg-green-500/80 text-white text-center py-2 rounded mb-4 shadow-md">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">Login</label>
                <input type="text" value="{{ $user->login }}" disabled
                       class="w-full bg-white/20 text-white border border-white/30 rounded-lg px-3 py-2 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full bg-white/20 text-white border border-white/30 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-indigo-400">
                @error('email')
                    <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Téléphone</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                       class="w-full bg-white/20 text-white border border-white/30 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <button type="submit"
                    class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-2 rounded-lg transition-all duration-200 hover:scale-105 shadow-lg">
                💾 Enregistrer les modifications
            </button>
        </form>

        <div class="flex justify-between items-center mt-6 text-sm">
            <a href="{{ route('home') }}" class="text-white/80 hover:text-white underline transition">🏠 Accueil</a>
            <a href="{{ route('logout') }}" class="text-red-300 hover:text-red-400 underline transition">🚪 Déconnexion</a>
        </div>
    </div>

</body>
</html>
