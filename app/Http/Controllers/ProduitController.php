<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:membre', 'sous_role:vendeur']);
    }

    public function index()
    {
        $this->authorizeVendeur();
        $produits = Produit::where('membre_id', auth()->id())->get();
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        $this->authorizeVendeur();
        return view('produits.create');
    }

    public function store(Request $request)
    {
        $this->authorizeVendeur();

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',
            'quantite' => 'required|integer',
            'categorie' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'image' => 'nullable|image|max:2048', // max 2Mo
        ]);

        $cheminImage = null;
        if ($request->hasFile('image')) {
            $cheminImage = $request->file('image')->store('produits', 'public');
        }

        Produit::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'stock' => $request->stock,
            'categorie' => $request->categorie,
            'telephone' => $request->telephone,
            'image' => $cheminImage,
            'membre_id' => auth()->id(),
        ]);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès.');
    }

    public function edit(Produit $produit)
    {
        $this->authorizeVendeur();
        $this->authorizeOwner($produit);
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $this->authorizeVendeur();
        $this->authorizeOwner($produit);

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',
            'quantite' => 'required|integer',
            'categorie' => 'required|string|max:100',
            'stock' => 'required|integer',
            'telephone' => 'required|string|max:20',
            'image' => 'nullable|image|max:2048',
        ]);

        $cheminImage = $produit->image;

        if ($request->hasFile('image')) {
            if ($cheminImage) {
                Storage::disk('public')->delete($cheminImage); // Supprimer l’ancienne image
            }
            $cheminImage = $request->file('image')->store('produits', 'public');
        }

        $produit->update([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'categorie' => $request->categorie,
            'stock' => $request->stock,
            'telephone' => $request->telephone,
            'image' => $cheminImage,
        ]);

        return redirect()->route('produits.index')->with('success', 'Produit modifié.');
    }

    public function destroy(Produit $produit)
    {
        $this->authorizeVendeur();
        $this->authorizeOwner($produit);

        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }

    protected function authorizeVendeur()
    {
        if (auth()->user()->role !== 'membre' || auth()->user()->sous_role !== 'vendeur') {
            abort(403, 'Accès réservé aux vendeurs.');
        }
    }

    protected function authorizeOwner(Produit $produit)
    {
        if ($produit->membre_id !== auth()->id()) {
            abort(403, 'Ce produit ne vous appartient pas.');
        }
    }
}
