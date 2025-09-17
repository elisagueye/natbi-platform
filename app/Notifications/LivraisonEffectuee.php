<?php

namespace App\Notifications;

use App\Models\Livraison;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class LivraisonEffectuee extends Notification
{
    use Queueable;

    protected $livraison;

    public function __construct(Livraison $livraison)
    {
        $this->livraison = $livraison;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Votre commande #{$this->livraison->commande_id} a été livrée avec succès.",
            'livraison_id' => $this->livraison->id,
            'commande_id' => $this->livraison->commande_id,
        ];
    }
}
