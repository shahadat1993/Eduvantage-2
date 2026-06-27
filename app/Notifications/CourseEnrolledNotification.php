<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CourseEnrolledNotification extends Notification
{
    use Queueable;

    public function __construct(public Course $course) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'        => 'enrollment',
            'title'       => 'Enrollment Successful!',
            'message'     => "You're now enrolled in \"{$this->course->title}\". Start learning today!",
            'icon'        => 'bx bx-book-open',
            'color'       => '#71dd37',
            'url'         => route('student.course', $this->course->slug),
            'course_id'   => $this->course->id,
        ];
    }
}
