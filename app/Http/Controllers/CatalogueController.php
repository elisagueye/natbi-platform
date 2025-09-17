<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CatalogueController extends Controller
{
    public function index()
    {
        $produits = Produit::where('stock', '>', 0)->get();
        return view('catalogue.index', compact('produits'));
    }

    public function ajouterPanier(Request $request, Produit $produit)
    {
        $quantite = $request->input('quantite');

        $panier = session()->get('panier', []);
        $panier[$produit->id] = [
            'nom' => $produit->nom,
            'prix' => $produit->prix,
            'quantite' => $quantite,
        ];

        session()->put('panier', $panier);

        return redirect()->route('catalogue.index')->with('success', 'Produit ajouté au panier.');
    }
}
