<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Paiement;
use App\Helpers\PayDunyaHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DebugController extends Controller
{
    public function __construct()
    {
        if (config('app.env') === 'production') {
            abort(403, 'Accès interdit en production');
        }
    }

    public function debugPayment($commande_id)
    {
        try {
            // 1. Vérifiez que la commande existe
            $commande = Commande::find($commande_id);
            
            if (!$commande) {
                return response()->json([
                    'success' => false,
                    'message' => 'Commande introuvable'
                ], 404); // Code HTTP 404
            }

            // 2. Vérifiez la référence de paiement
            if (empty($commande->reference_paiement)) {
                throw new \Exception("Aucune référence de paiement trouvée", 400);
            }

            // 3. Vérifiez le statut chez PayDunya
            $status = PayDunyaHelper::checkPaymentStatus($commande->reference_paiement);
            
            if (!isset($status['status']) || $status['status'] !== 'completed') {
                throw new \Exception("Statut de paiement invalide: ".($status['status'] ?? 'inconnu'), 422);
            }

            // 4. Mise à jour transactionnelle
           DB::transaction(function () use ($commande, $status) {
    $commande->update([
        'statut' => 'payée',
        'date_paiement' => now()
    ]);

    Paiement::updateOrCreate(
        ['commande_id' => $commande->id],
        [
            'montant' => $status['amount'] ?? $commande->total,
            'methode' => 'paydunya',
            'reference' => $commande->reference_paiement,
            'statut' => 'complet',
            'user_id' => $commande->client_id // Ajout crucial
        ]
    );
});

            return response()->json([
                'success' => true,
                'data' => [
                    'commande_id' => $commande->id,
                    'statut' => 'payée',
                    'reference' => $commande->reference_paiement
                ]
            ]);

        } catch (\Exception $e) {
            Log::error("DebugPayment Error", [
                'commande_id' => $commande_id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], is_int($e->getCode()) && $e->getCode() > 0 ? $e->getCode() : 500);
        }
    }
}