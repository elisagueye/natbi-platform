<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\Log;
use Paydunya\Setup;
use Paydunya\Checkout\Store;
use Paydunya\Checkout\CheckoutInvoice;
use Illuminate\Http\Request;

class PayDunyaHelper
{
    public static function initialize()
    {
        Setup::setMasterKey(env('PAYDUNYA_MASTER_KEY'));
        Setup::setPrivateKey(env('PAYDUNYA_PRIVATE_KEY'));
        Setup::setToken(env('PAYDUNYA_TOKEN'));
        Setup::setMode(env('PAYDUNYA_MODE', 'test'));

        Store::setName("Nat-Bi Coopérative");
        Store::setTagline("Plateforme de commande et financement");
        Store::setPhoneNumber("221771234567");
        Store::setPostalAddress("Dakar, Sénégal");
    }

    public static function createInvoice($commande)
    {
        self::initialize();

        $invoice = new CheckoutInvoice();
        $montant = floatval($commande->total);

        if ($montant < 200) {
            Log::error("Montant invalide pour la commande #{$commande->id}: {$montant} FCFA");
            throw new Exception("Le montant minimum est de 200 FCFA");
        }

        // Ajout des données de la commande
        $invoice->addCustomData('commande_id', $commande->id);
       // $invoice->setCallbackUrl(env('APP_URL').'/paydunya/webhook');
        $invoice->setReturnUrl(route('paiement.success', $commande->id));
        $invoice->setCancelUrl(route('paiement.annule'));

        // Ajout du produit
        $invoice->addItem(
            "Commande #".$commande->id,
            1,
            $montant,
            $montant,
            "Commande client"
        );

        $invoice->setTotalAmount($montant);

        if ($invoice->create()) {
            Log::info("Facture PayDunya créée", [
                'commande_id' => $commande->id,
                'url' => $invoice->getInvoiceUrl(),
                'token' => $invoice->token // Accès direct à la propriété token
            ]);
            
            return [
                'url' => $invoice->getInvoiceUrl(),
                'token' => $invoice->token
            ];
        }

        Log::error("Erreur création facture PayDunya", [
            'erreur' => $invoice->response_text,
            'commande_id' => $commande->id
        ]);
        throw new Exception("Erreur PayDunya: ".$invoice->response_text);
    }

    public static function verifyNotification(Request $request)
    {
        $masterKey = env('PAYDUNYA_MASTER_KEY');
        $receivedSignature = $request->header('PAYDUNYA-SIGNATURE');
        $payload = $request->getContent();
        
        if (empty($masterKey) || empty($receivedSignature)) {
            return false;
        }
        
        $computedSignature = hash_hmac('sha256', $payload, $masterKey);
        
        return hash_equals($receivedSignature, $computedSignature);
    }

    public static function checkPaymentStatus($token)
    {
        self::initialize();

        try {
            $invoice = new CheckoutInvoice();
            
            if ($invoice->confirm($token)) {
                return [
                    'status' => $invoice->getStatus(),
                    'amount' => $invoice->getTotalAmount(),
                    'customer_name' => $invoice->getCustomerInfo('name'), // Paramètre requis
                    'customer_phone' => $invoice->getCustomerInfo('phone'),
                    'response' => $invoice->response_text
                ];
            }

            Log::error("Échec vérification paiement PayDunya", [
                'token' => $token,
                'response' => $invoice->response_text ?? null
            ]);
            
            return [
                'status' => 'failed',
                'response' => $invoice->response_text
            ];
            
        } catch (Exception $e) {
            Log::error("Exception lors de la vérification PayDunya: ".$e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}