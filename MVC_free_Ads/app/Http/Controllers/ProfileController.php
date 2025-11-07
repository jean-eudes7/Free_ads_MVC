<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // 🧭 Afficher le profil
    public function show()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    // ✏️ Mettre à jour le profil
    public function update(Request $request)
    {
        $user = Auth::user();

        // ✅ Validation des champs
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
        ]);

        // 🔄 Mise à jour des informations
        $user->update([
            'email' => $request->email,
            'phone_number' => $request->phone_number,
        ]);

        // 🚀 Redirection automatique vers la page d’accueil avec message de succès
        return redirect()->route('home')->with('success', 'Profil mis à jour avec succès 🎉');
    }

    // ❌ Supprimer le compte utilisateur
    public function destroy(Request $request)
    {
        $user = Auth::user();

        // 🔒 Déconnexion avant suppression
        Auth::logout();

        // 🗑️ Suppression du compte
        $user->delete();

        // 🔑 Invalidation de la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🚀 Redirection vers la page d’accueil publique avec message de succès
        return redirect('/')->with('success', 'Ton compte a été supprimé avec succès 💔');
    }
}
