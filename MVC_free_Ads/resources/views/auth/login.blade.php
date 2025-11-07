<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Connexion</h2>

    @if(session('error'))
        <p class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</p>
    @endif
    @if(session('success'))
        <p class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <input type="email" name="email" placeholder="Email" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="password" name="password" placeholder="Mot de passe" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded font-semibold hover:bg-blue-600 transition">Se connecter</button>
    </form>

    <p class="mt-4 text-center text-gray-600">
        Pas encore de compte ? <a href="{{ route('register.form') }}" class="text-blue-500 hover:underline">Créer un compte</a>
    </p>
</div>

</body>
</html>
