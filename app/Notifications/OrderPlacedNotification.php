<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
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
            ->subject('Your PageTurner order confirmation')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your order #'.$this->order->id.' has been placed successfully and is now being processed.')
            ->line('Total amount: ₱ '.number_format((float) $this->order->total_amount, 2))
            ->line('Payment method: '.$this->order->payment_method_label)
            ->line('Delivery option: '.$this->order->delivery_option_label)
            ->line('Shipping to: '.$this->order->customer_name.' | '.$this->order->formatted_address)
            ->line('Contact number: '.$this->order->customer_phone)
            ->line(! empty($this->order->notes) ? 'Extra notes: '.$this->order->notes : 'No extra delivery notes were added.')
            ->line('We will send another update once the status changes.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'order_placed',
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'total_amount' => $this->order->total_amount,
            'payment_method' => $this->order->payment_method_label,
            'delivery_option' => $this->order->delivery_option_label,
        ];
    }
}
