<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BackupSummaryNotification extends Notification
{
    use Queueable;

    public function __construct(protected array $summary)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Weekly Backup Summary')
            ->line('Weekly backup summary for PageTurner')
            ->line('Completed backups: '.$this->summary['completed'])
            ->line('Failed backups: '.$this->summary['failed']);
    }

    public function toArray(object $notifiable): array
    {
        return $this->summary;
    }
}
