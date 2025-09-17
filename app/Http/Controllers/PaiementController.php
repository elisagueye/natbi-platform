<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Paiement;
use App\Models\Livraison;
use App\Helpers\PayDunyaHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = auth()->user()->paiements()
                       ->with('commande')
                       ->latest()
                       ->paginate(10);

        return view('paiement.index', compact('paiements'));
    }

    public function form($commande_id)
    {
        $commande = Commande::findOrFail($commande_id);

        if ($commande->client_id !== auth()->id()) {
            abort(403, 'Accès non autorisé à cette commande.');
        }

        return view('paiement.form', compact('commande'));
    }

    public function process(Request $request, $commande_id)
    {
        try {
            $commande = Commande::findOrFail($commande_id);
            
            if (floatval($commande->total) < 200) {
                throw new \Exception("Le montant minimum est de 200 FCFA");
            }

            $paymentData = PayDunyaHelper::createInvoice($commande);
            
            $commande->update([
                'reference_paiement' => $paymentData['token'],
                'statut' => 'en_attente'
            ]);

            return redirect()->away($paymentData['url']);

        } catch (\Exception $e) {
            Log::error("Paiement échoué: ".$e->getMessage());
            return back()->with('error', 'Erreur: '.$e->getMessage());
        }
    }

   public function handleCallback(Request $request)
{
    $commande = Commande::where('reference_paiement', $request->token)
                ->with('livraison')
                ->firstOrFail();

    DB::transaction(function () use ($commande) {
        $commande->update(['statut' => 'payée']);
        
        if (!$commande->livraison) {
            $livraison = Livraison::create([
                'commande_id' => $commande->id,
                'statut' => 'en_preparation',
                'transporteur' => 'Natbi Express',
                'numero_suivi' => 'LIV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
                'date_livraison' => now()->addDays(3),
                'adresse' => $commande->adresse_livraison ?? 'Adresse par défaut',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Flash data pour la vue
            session()->flash('nouvelle_livraison', $livraison->id);
            session()->flash('derniere_commande', $commande->id);
        }
    });

    return redirect()->route('livraisons.index')
           ->with('success', 'Paiement confirmé! Votre livraison est en préparation.');
}

    public function notifier(Request $request)
    {
        Log::info("Webhook PayDunya reçu", $request->all());

        if (!PayDunyaHelper::verifyNotification($request)) {
            Log::error("Signature PayDunya invalide");
            return response('Signature invalide', 403);
        }

        $data = json_decode($request->getContent(), true);
        $token = $data['invoice']['token'] ?? null;
        $status = $data['status'] ?? null;

        if (!$token || !$status) {
            Log::error("Données manquantes dans le webhook");
            return response('Données manquantes', 400);
        }

        $commande = Commande::with('livraison')
                   ->where('reference_paiement', $token)
                   ->first();

        if (!$commande) {
            Log::error("Commande introuvable pour le token: $token");
            return response('Commande introuvable', 404);
        }

        if ($status === 'completed') {
            DB::transaction(function () use ($commande) {
                $commande->update(['statut' => 'payée']);
                
                if (!$commande->livraison) {
                    Livraison::create([
                        'commande_id' => $commande->id,
                        'statut' => 'en_preparation',
                        'transporteur' => 'Natbi Express',
                        'numero_suivi' => 'LIV-'.now()->format('YmdHis').'-'.Str::random(6),
                        'date_livraison' => now()->addDays(3),
                        'adresse' => $commande->adresse_livraison
                    ]);
                }
            });

            Log::info("Commande #{$commande->id} traitée via webhook");
        }

        return response('OK', 200);
    }

    public function success($commande_id)
    {
        $commande = Commande::with(['paiement', 'livraison', 'produits'])
                   ->where('client_id', auth()->id())
                   ->findOrFail($commande_id);

        if ($commande->statut !== 'payée') {
            return redirect()->route('commandes.show', $commande->id)
                   ->with('warning', 'Paiement en cours de validation');
        }

        return view('paiement.success', [
            'commande' => $commande,
            'items' => $commande->produits
        ]);
    }

    public function retour(Request $request)
    {
        Log::info("Retour utilisateur", $request->all());
        return view('paiement.retour');
    }

    public function annule(Request $request)
    {
        return view('paiement.annule');
    }
}