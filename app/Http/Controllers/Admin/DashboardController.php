<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_courses'     => Course::count(),
            'total_enrollments' => Enrollment::count(),
            'total_revenue'     => Payment::where('status', 'completed')->sum('amount'),
            'new_users_today'   => User::whereDate('created_at', today())->count(),
            'new_enrollments_today' => Enrollment::whereDate('created_at', today())->count(),
            'pending_reviews'   => Review::where('is_approved', false)->count(),
            'active_courses'    => Course::where('status', 'published')->count(),
        ];

        // Revenue chart - last 7 days
        $revenueChart = Payment::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(6))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $chartLabels = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('M d'))->toArray();
        $chartData   = collect(range(6, 0))->map(fn($i) => (float) ($revenueChart[now()->subDays($i)->format('Y-m-d')] ?? 0))->toArray();

        // Enrollment chart - last 7 days
        $enrollChart = Enrollment::where('created_at', '>=', now()->subDays(6))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')->orderBy('date')
            ->pluck('total', 'date');
        $enrollData = collect(range(6, 0))->map(fn($i) => (int) ($enrollChart[now()->subDays($i)->format('Y-m-d')] ?? 0))->toArray();

        // Recent activities
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()->take(8)->get();

        $recentPayments = Payment::with(['user', 'course'])
            ->where('status', 'completed')->latest()->take(5)->get();

        // Top courses by enrollment
        $topCourses = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')->take(5)->get();

        // Category distribution
        $categoryStats = Category::withCount('courses')
            ->orderByDesc('courses_count')->take(6)->get();

        return view('admin.dashboard.index', compact(
            'stats', 'chartLabels', 'chartData', 'enrollData',
            'recentEnrollments', 'recentPayments', 'topCourses', 'categoryStats'
        ));
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // Search courses
        $courses = Course::where('title', 'like', "%{$q}%")->take(4)->get();
        foreach ($courses as $c) {
            $results[] = [
                'type'  => 'course',
                'icon'  => 'bx bx-book-open',
                'label' => $c->title,
                'meta'  => 'Course',
                'url'   => route('admin.courses.edit', $c->id),
            ];
        }

        // Search users
        $users = User::where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->take(4)->get();
        foreach ($users as $u) {
            $results[] = [
                'type'  => 'user',
                'icon'  => 'bx bx-user',
                'label' => $u->name,
                'meta'  => $u->email,
                'url'   => route('admin.users.edit', $u->id),
            ];
        }

        // Search categories
        $cats = Category::where('name', 'like', "%{$q}%")->take(3)->get();
        foreach ($cats as $cat) {
            $results[] = [
                'type'  => 'category',
                'icon'  => 'bx bx-category',
                'label' => $cat->name,
                'meta'  => 'Category',
                'url'   => route('admin.categories.edit', $cat->id),
            ];
        }

        return response()->json(['results' => $results]);
    }
}
