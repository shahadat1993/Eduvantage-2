<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        // Banners — safe with null fallback
        $heroBanner   = Banner::where('is_active', true)->where('type', 'hero')->orderBy('order')->first();
        $sideBanner   = Banner::where('is_active', true)->where('type', 'side')->orderBy('order')->first();
        $promoBanner1 = Banner::where('is_active', true)->where('type', 'promo_1')->orderBy('order')->first();
        $promoBanner2 = Banner::where('is_active', true)->where('type', 'promo_2')->orderBy('order')->first();

        // Courses
        $featuredCourses = Course::where('status', 'published')->where('is_featured', true)
            ->with(['category', 'instructor'])->withCount('enrollments')->take(8)->get();

        $latestCourses = Course::where('status', 'published')
            ->with(['category', 'instructor'])->withCount('enrollments')->latest()->take(8)->get();

        $freeCourses = Course::where('status', 'published')->where('is_free', true)
            ->with(['category', 'instructor'])->withCount('enrollments')->take(4)->get();

        // Categories
        $categories = Category::where('is_active', true)
            ->withCount(['courses' => fn($q) => $q->where('status', 'published')])
            ->orderBy('order')->take(8)->get();

        // Stats
        $totalStats = [
            'courses'     => Course::where('status', 'published')->count(),
            'students'    => User::count(),
            'instructors' => User::where('is_instructor', true)->count(),
        ];

        return view('frontend.home.index', compact(
            'heroBanner', 'sideBanner', 'promoBanner1', 'promoBanner2',
            'featuredCourses', 'latestCourses', 'freeCourses',
            'categories', 'totalStats'
        ));
    }
}
