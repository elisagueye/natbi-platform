<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CommandeNotification extends Notification
{
    use Queueable;

    public $titre;
    public $message;

    public function __construct($titre, $message)
    {
        $this->titre = $titre;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'titre' => $this->titre,
            'message' => $this->message
        ];
    }
}