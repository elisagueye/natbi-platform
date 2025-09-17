<?php

namespace App\Notifications;

use App\Models\Activite;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NouvelleActiviteNotification extends Notification
{
    use Queueable;

    protected $activite;

    public function __construct(Activite $activite)
    {
        $this->activite = $activite;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Une nouvelle activité \"{$this->activite->titre}\" a été ajoutée.",
            'type' => $this->activite->type,
            'activite_id' => $this->activite->id,
            'date' => $this->activite->date,
        ];
    }
}

