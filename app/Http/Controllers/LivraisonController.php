<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\Commande; // Ajout de cette ligne
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Log;


class LivraisonController extends Controller
{
    public function mesLivraisons()
{
    // Vérifie et crée les nouvelles livraisons si nécessaire
    $this->checkNouvellesLivraisons();

    $livraisons = Livraison::whereHas('commande', function($query) {
            $query->where('client_id', auth()->id())
                  ->where('statut', 'payée');
        })
        ->with(['commande' => function($query) {
            $query->select('id', 'reference_paiement', 'total', 'created_at', 'adresse_livraison');
        }])
        ->orderByDesc('created_at')
        ->paginate(10);

    $commandes_sans_livraison = Commande::where('client_id', auth()->id())
        ->where('statut', 'payée')
        ->doesntHave('livraison')
        ->count();

    return view('livraisons.client_index', [
        'livraisons' => $livraisons,
        'commandes_sans_livraison' => $commandes_sans_livraison,
        'last_update' => now()->toDateTimeString() // Ajout de cette ligne
    ]);
}

   public function index()
{
    // Force l'actualisation des données en premier
    $this->checkNouvellesLivraisons();

    $livraisons = Livraison::with('commande')
                  ->whereHas('commande', function($q) {
                      $q->where('client_id', auth()->id());
                  })
                  ->latest()
                  ->paginate(10);

    $commandes_sans_livraison = Commande::where('client_id', auth()->id())
                               ->where('statut', 'payée')
                               ->doesntHave('livraison')
                               ->count();

    return view('livraisons.index', [
        'livraisons' => $livraisons,
        'commandes_sans_livraison' => $commandes_sans_livraison,
        'last_update' => now()->toDateTimeString() // Force l'actualisation
    ]);
}


private function checkNouvellesLivraisons()
{
    $commandesPayeesSansLivraison = Commande::where('client_id', auth()->id())
                                    ->where('statut', 'payée')
                                    ->doesntHave('livraison')
                                    ->get();

    foreach ($commandesPayeesSansLivraison as $commande) {
        Livraison::create([
            'commande_id' => $commande->id,
            'statut' => 'en_preparation',
            'transporteur' => 'Natbi Express',
            'numero_suivi' => 'LIV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)), // Utilisation correcte
            'date_livraison' => now()->addDays(3),
            'adresse' => $commande->adresse_livraison ?? 'Adresse par défaut'
        ]);
        
        Log::info("Livraison créée pour commande", ['commande_id' => $commande->id]);
    }
}

public function checkUpdate()
{
    return response()->json([
        'last_update' => now()->toDateTimeString(),
        'count' => Livraison::whereHas('commande', function($q) {
            $q->where('client_id', auth()->id());
        })->count()
    ]);
}
}