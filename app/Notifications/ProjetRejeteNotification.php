<?php

namespace App\Notifications;

use App\Models\Projet;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ProjetRejeteNotification extends Notification
{
    use Queueable;

    protected $projet;

    /**
     * Crée une nouvelle instance de notification.
     */
    public function __construct(Projet $projet)
    {
        $this->projet = $projet;
    }

    /**
     * Détermine les canaux de notification.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Définir le contenu du mail.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Projet rejeté')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line("Nous vous informons que votre projet intitulé \"{$this->projet->titre}\" a été rejeté par l’administrateur.")
            ->line('Motif : (à personnaliser si besoin dans l’avenir).')
            ->line('Vous pouvez le modifier et le soumettre à nouveau si vous le souhaitez.')
            ->action('Voir mes projets', url('/projets'))
            ->line('Merci de votre compréhension.');
    }

    /**
     * Représentation facultative dans les notifications en base.
     */
    public function toArray($notifiable)
    {
        return [
            'titre' => $this->projet->titre,
            'statut' => 'rejete',
        ];
    }
}
