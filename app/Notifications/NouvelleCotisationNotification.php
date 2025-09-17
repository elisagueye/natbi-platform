<?php

namespace App\Notifications;

use App\Models\Cotisation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;


class NouvelleCotisationNotification extends Notification
{
    use Queueable;

    public $cotisation;

    public function __construct(Cotisation $cotisation)
    {
        $this->cotisation = $cotisation;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouvelle cotisation enregistrée')
            ->line('Une nouvelle cotisation a été enregistrée sur votre compte.')
            ->line('Montant : ' . number_format($this->cotisation->montant, 0, ',', ' ') . ' FCFA')
            ->line('Date : ' . $this->cotisation->date)
            ->action('Voir mes cotisations', url('/cotisations'))
            ->line('Merci d’utiliser Nat-Bi !');
    }

    // ✅ C’est cette méthode que Laravel utilisera pour le canal "database"
    public function toDatabase($notifiable)
{
    return [
        'titre' => 'Nouvelle cotisation enregistrée',
        'message' => 'Montant : ' . number_format($this->cotisation->montant, 0, ',', ' ') . ' FCFA',
        'categorie' => 'cotisation',
        'date' => Carbon::parse($this->cotisation->date)->format('d/m/Y'),
    ];
}
}
