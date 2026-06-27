<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public Course $course, public string $method) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'      => 'payment_submitted',
            'title'     => 'Payment Submitted',
            'message'   => "Your " . ucfirst($this->method) . " payment for \"{$this->course->title}\" is being reviewed. We'll notify you once approved.",
            'icon'      => 'bx bx-time-five',
            'color'     => '#ffab00',
            'url'       => route('courses.show', $this->course->slug),
            'course_id' => $this->course->id,
        ];
    }
}
