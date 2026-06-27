<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentApprovedNotification extends Notification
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
            'type'      => 'payment_approved',
            'title'     => 'Payment Approved!',
            'message'   => "Your " . ucfirst($this->method) . " payment for \"{$this->course->title}\" has been approved. You're enrolled!",
            'icon'      => 'bx bx-check-circle',
            'color'     => '#71dd37',
            'url'       => route('student.course', $this->course->slug),
            'course_id' => $this->course->id,
        ];
    }
}
