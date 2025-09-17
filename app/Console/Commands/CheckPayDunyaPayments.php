<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Commande;
use App\Models\Paiement;
use App\Helpers\PayDunyaHelper;
use Illuminate\Support\Facades\Log;

class CheckPayDunyaPayments extends Command
{
    protected $signature = 'paydunya:check';
    protected $description = 'Vérifie les paiements PayDunya en attente';

    public function handle()
    {
        Log::info('Début de la vérification des paiements');
        $this->info('=== Début vérification ===');
        
        $commandes = Commande::where('statut', 'en_attente')->get();
        
        foreach ($commandes as $commande) {
            $status = PayDunyaHelper::checkPaymentStatus($commande->reference_paiement);
            
            if ($status['status'] === 'completed') {
                $commande->update(['statut' => 'payée']);
                
                if (class_exists(Paiement::class)) {
                    Paiement::create([
                        'commande_id' => $commande->id,
                        'montant' => $commande->total,
                        'methode' => 'paydunya',
                        'statut' => 'complet'
                    ]);
                }
                
                $this->info("Commande #{$commande->id} marquée comme payée");
                Log::info("Commande #{$commande->id} payée");
            }
        }
        
        $this->info('=== Vérification terminée ===');
        Log::info('Fin de la vérification');
    }
}