<?php

namespace App\Notifications;

use App\Models\Projet;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class ProjetValideNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $projet;

    /**
     * Create a new notification instance.
     */
    public function __construct(Projet $projet)
    {
        $this->projet = $projet;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Votre projet a été validé')
            ->line("Votre projet \"{$this->projet->nom}\" a été validé par l'administration.")
            ->line('Merci de votre engagement dans la coopérative Nat-Bi.')
            ->action('Voir le projet', url('/membre/projets'))
            ->line('Continuez à proposer des initiatives utiles !');
    }

    /**
     * Get the array representation of the notification for database.
     */
    public function toDatabase($notifiable)
    {
        return [
            'titre' => 'Projet validé',
            'message' => "Votre projet \"{$this->projet->nom}\" a été validé par l'administration.",
            'categorie' => 'projet',
            'date' => Carbon::now()->format('d/m/Y'),
        ];
    }
}
