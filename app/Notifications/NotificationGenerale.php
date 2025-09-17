<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificationGenerale extends Notification
{
    use Queueable;

    public $contenu;

    public function __construct($contenu)
    {
        $this->contenu = $contenu;
    }

    public function via($notifiable)
    {
        return ['database']; // stockée en BDD
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->contenu,
        ];
    }
}
