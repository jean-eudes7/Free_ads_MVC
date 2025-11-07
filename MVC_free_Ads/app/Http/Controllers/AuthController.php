<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // FORMULAIRE D’INSCRIPTION
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // TRAITEMENT DE L’INSCRIPTION
    public function register(Request $request)
    {
        $request->validate([
            'login' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'phone_number' => 'nullable',
            'password' => 'required|min:6|confirmed',
        ]);

        $token = Str::random(60);

        $user = User::create([
            'login' => $request->login,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'email_verification_token' => $token,
            'email_verified_at' => null,
        ]);

        // Envoi de l’email de vérification
        Mail::raw("Clique ici pour vérifier ton compte : " . route('email.verify', $token), function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Vérifie ton adresse email');
        });

        return redirect()->route('login.form')->with('success', 'Compte créé ! Vérifie ton email avant de te connecter.');
    }

    // FORMULAIRE DE CONNEXION
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // TRAITEMENT DE LA CONNEXION
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->email_verified_at) {
            return back()->with('error', 'Compte non vérifié ou inexistant.');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/home');
        }

        return back()->with('error', 'Identifiants invalides.');
    }

    // DÉCONNEXION
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // VÉRIFICATION D’EMAIL
    public function verifyEmail($token)
    {
        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Lien invalide.');
        }

        $user->email_verified_at = now();
        $user->email_verification_token = null;
        $user->save();

        return redirect('/login')->with('success', 'Email vérifié ! Vous pouvez vous connecter.');
    }
}

