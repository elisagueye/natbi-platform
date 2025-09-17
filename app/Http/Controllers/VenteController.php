<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class VenteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:membre', 'sous_role:vendeur']);
    }

    public function index()
    {
        $vendeurId = auth()->id();

        $produits = Produit::where('membre_id', $vendeurId)
            ->with(['commandes' => function ($q) {
                $q->withPivot('quantite');
            }])->get();

        return view('ventes.index', compact('produits'));
    }
}
