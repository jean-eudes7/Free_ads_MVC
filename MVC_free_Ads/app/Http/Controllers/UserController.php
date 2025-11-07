<?php





namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Lister tous les utilisateurs
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('users.create');
    }

    // Enregistrer le nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'login' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'phone_number' => 'nullable',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'login' => $request->login,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès !');
    }

    // Afficher le formulaire d’édition
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Mettre à jour l’utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'login' => 'required|unique:users,login,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable',
        ]);

        $user->update([
            'login' => $request->login,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès !');
    }

    // Supprimer un utilisateur
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès !');
    }
}
