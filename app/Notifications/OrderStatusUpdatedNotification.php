<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your PageTurner order status changed')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your order #'.$this->order->id.' is now marked as '.ucfirst($this->order->status).'.')
            ->line('Payment method: '.$this->order->payment_method_label)
            ->line('Delivery option: '.$this->order->delivery_option_label)
            ->line('Delivery address: '.$this->order->formatted_address)
            ->line('Total amount: ₱ '.number_format((float) $this->order->total_amount, 2));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'order_status_updated',
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'payment_method' => $this->order->payment_method_label,
        ];
    }
}
