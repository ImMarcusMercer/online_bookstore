<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewOrderNotification extends Notification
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
            ->subject('New customer order received')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A new order was placed by '.$this->order->customer_name.'.')
            ->line('Order #: '.$this->order->id)
            ->line('Customer email: '.$this->order->customer_email)
            ->line('Customer phone: '.$this->order->customer_phone)
            ->line('Payment method: '.$this->order->payment_method_label)
            ->line('Delivery option: '.$this->order->delivery_option_label)
            ->line('Shipping address: '.$this->order->formatted_address)
            ->line('Total amount: ₱ '.number_format((float) $this->order->total_amount, 2));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'admin_new_order',
            'order_id' => $this->order->id,
            'customer_name' => $this->order->customer_name,
            'payment_method' => $this->order->payment_method_label,
        ];
    }
}
