<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewSubmitted extends Notification
{
    use Queueable;

    public function __construct(public Review $review) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $product = $this->review->product?->name ?? 'Product';

        return [
            'review_id' => $this->review->id,
            'product_id' => $this->review->product_id,
            'customer_name' => $this->review->customer_name,
            'rating' => $this->review->rating,
            'message' => 'New review pending approval for ' . $product . ' (' . $this->review->rating . '/5)',
            'url' => route('admin.reviews.index'),
        ];
    }
}
