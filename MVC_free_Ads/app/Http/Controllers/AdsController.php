<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdsController extends Controller
{
    /**
     * 🧾 Afficher toutes les annonces (avec pagination + recherche + filtres)
     */
    public function index(Request $request)
    {
        $query = Ads::query();

        // 🔍 Recherche par titre ou description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 🏷️ Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 📍 Filtre par localisation
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // 💶 Filtre prix min/max
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // 📦 Filtre par condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Pagination
        $ads = $query->latest()->paginate(6)->withQueryString();

        // Pour remplir les filtres (catégories et lieux uniques)
        $categories = Ads::select('category')->distinct()->pluck('category');
        $locations = Ads::select('location')->distinct()->pluck('location');

        return view('ads.index', compact('ads', 'categories', 'locations'));
    }

    /**
     * 📝 Afficher le formulaire de création d’une annonce
     */
    public function create()
    {
        return view('ads.create');
    }

    /**
     * 💾 Enregistrer une nouvelle annonce
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'condition' => 'nullable|string|max:50',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photoPath = $request->file('photo')->store('ads', 'public');

        Ads::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'condition' => $request->condition ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('ads.index')->with('success', 'Annonce créée avec succès 🎉');
    }

    /**
     * 👁 Afficher une annonce spécifique
     */
    public function show($id)
    {
        $ad = Ads::findOrFail($id);
        return view('ads.show', compact('ad'));
    }

    /**
     * ✏️ Afficher le formulaire d’édition d’une annonce
     */
    public function edit($id)
    {
        $ad = Ads::findOrFail($id);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée ❌');
        }

        return view('ads.edit', compact('ad'));
    }

    /**
     * 🔄 Mettre à jour une annonce existante
     */
    public function update(Request $request, $id)
    {
        $ad = Ads::findOrFail($id);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée ❌');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'condition' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($ad->photo) {
                Storage::disk('public')->delete($ad->photo);
            }
            $ad->photo = $request->file('photo')->store('ads', 'public');
        }

        $ad->update([
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'condition' => $request->condition ?? $ad->condition,
            'photo' => $ad->photo,
        ]);

        return redirect()->route('ads.index')->with('success', 'Annonce mise à jour avec succès ✨');
    }

    /**
     * 🗑️ Supprimer une annonce
     */
    public function destroy($id)
    {
        $ad = Ads::findOrFail($id);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée ❌');
        }

        if ($ad->photo) {
            Storage::disk('public')->delete($ad->photo);
        }

        $ad->delete();

        return redirect()->route('ads.index')->with('success', 'Annonce supprimée avec succès 🗑️');
    }
}
