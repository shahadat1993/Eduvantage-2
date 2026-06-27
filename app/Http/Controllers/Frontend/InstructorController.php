<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = User::where('is_instructor', true)
            ->orWhereHas('roles', fn($q) => $q->whereIn('name', ['instructor', 'admin', 'super-admin']))
            ->withCount('courses')
            ->having('courses_count', '>', 0)
            ->orderByDesc('courses_count')
            ->paginate(12);

        return view('frontend.instructors.index', compact('instructors'));
    }

    public function show(int $id)
    {
        $instructor = User::findOrFail($id);

        $courses = Course::where('instructor_id', $id)
            ->where('status', 'published')
            ->with('category')
            ->withCount('enrollments')
            ->latest()
            ->paginate(8);

        $totalStudents = Enrollment::whereIn('course_id', Course::where('instructor_id', $id)->pluck('id'))->count();
        $totalCourses  = Course::where('instructor_id', $id)->where('status', 'published')->count();

        return view('frontend.instructors.show', compact('instructor', 'courses', 'totalStudents', 'totalCourses'));
    }
}
