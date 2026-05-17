<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DailySalesReportNotification extends Notification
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
            ->subject('Daily Sales Report')
            ->greeting('Hello!')
            ->line('Here is the generated daily sales summary for PageTurner.')
            ->line('Completed orders: '.$this->summary['completed_orders'])
            ->line('Revenue: ₱ '.number_format((float) $this->summary['revenue'], 2))
            ->line('Top title: '.($this->summary['top_title'] ?: 'N/A'));
    }

    public function toArray(object $notifiable): array
    {
        return $this->summary;
    }
}
