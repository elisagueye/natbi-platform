<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; 

class RapportController extends Controller
{
    public function __construct()
{
    $this->middleware(['auth']);
}

    // Affiche les rapports liés à l’utilisateur
   public function index()
{
    $user = auth()->user();
    $cotisations = $user->cotisations;
    $produits = $user->produits;
    $projets = $user->projets;
    $participations = $user->participations;

    return view('rapports.index', compact('user', 'cotisations', 'produits', 'projets', 'participations'));
}


    // Génère un rapport selon le rôle
   public function generer()
{
    $user = auth()->user();

    // Récupérer ses données liées
    $cotisations = $user->cotisations;
    $produits = $user->produits;
    $projets = $user->projets;
    $participations = $user->participations;

    $data = compact('user', 'cotisations', 'produits', 'projets', 'participations');

    // Générer le PDF
    $pdf = PDF::loadView('rapports.vendeur', $data);

    return $pdf->download('rapport_individuel.pdf');
}

public function form()
{
    $user = auth()->user();
    $projets = [];

    if ($user->role === 'investisseur') {
        $projets = \App\Models\Projet::where('statut', 'valide')->get();
    }

    return view('rapports.generer', compact('projets', 'user'));
}

}
