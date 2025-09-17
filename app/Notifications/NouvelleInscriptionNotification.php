<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NouvelleInscriptionNotification extends Notification
{
    use Queueable;

    protected $nouvelUtilisateur;

    public function __construct(User $nouvelUtilisateur)
    {
        $this->nouvelUtilisateur = $nouvelUtilisateur;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Nouvelle demande d'inscription : {$this->nouvelUtilisateur->name} ({$this->nouvelUtilisateur->role})",
            'user_id' => $this->nouvelUtilisateur->id,
        ];
    }
}
