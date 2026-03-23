<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorStatusNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly bool $enabled)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Two-factor authentication '.($this->enabled ? 'enabled' : 'disabled'))
            ->greeting('Hello '.$notifiable->name.',')
            ->line($this->enabled
                ? 'Two-factor authentication was enabled for your PageTurner account.'
                : 'Two-factor authentication was disabled for your PageTurner account.')
            ->line('If this was not you, update your password immediately.');
    }
}
