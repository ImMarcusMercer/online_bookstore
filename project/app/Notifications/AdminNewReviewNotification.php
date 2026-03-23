<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewReviewNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Review $review)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New book review submitted')
            ->greeting('Hello '.$notifiable->name.',')
            ->line($this->review->user?->name.' submitted a new review.')
            ->line('Book: '.$this->review->book?->title)
            ->line('Rating: '.$this->review->rating.'/5');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'admin_new_review',
            'review_id' => $this->review->id,
            'book_title' => $this->review->book?->title,
            'reviewer_name' => $this->review->user?->name,
        ];
    }
}
