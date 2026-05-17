<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalSecurityEventNotification extends Notification
{
    use Queueable;

    public function __construct(protected array $payload)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Critical Security Event')
            ->line('A critical security-related action was recorded in PageTurner.')
            ->line('Event: '.($this->payload['event'] ?? 'Unknown'))
            ->line('Actor: '.($this->payload['actor'] ?? 'Unknown'));
    }

    public function toArray(object $notifiable): array
    {
        return $this->payload;
    }
}
