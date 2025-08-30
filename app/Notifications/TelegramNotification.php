<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class TelegramNotification extends Notification
{
    use Queueable;

    protected $message;

    /**
     * Create a new notification instance.
     */
    public function __construct($message = "🚀 Hello! This is your Telegram notification from Laravel.")
    {
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['telegram'];
    }

    /**
     * Send the Telegram message.
     */
    public function toTelegram($notifiable)
    {
        return TelegramMessage::create()
            ->to(env('5540710356'))
            ->content($this->message);
    }
}
