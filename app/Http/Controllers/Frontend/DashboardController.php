<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Video;
use App\Models\VideoProgress;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user        = auth()->user();
        $enrollments = Enrollment::with(['course.category', 'course.instructor'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $stats = [
            'enrolled'    => Enrollment::where('user_id', $user->id)->count(),
            'completed'   => Enrollment::where('user_id', $user->id)->whereNotNull('completed_at')->count(),
            'in_progress' => Enrollment::where('user_id', $user->id)->where('progress_percent', '>', 0)->where('progress_percent', '<', 100)->count(),
        ];

        return view('frontend.profile.dashboard', compact('enrollments', 'stats'));
    }

    public function course(string $courseSlug)
    {
        $user   = auth()->user();
        $course = Course::where('slug', $courseSlug)
            ->with(['modules.videos'])
            ->firstOrFail();

        if (!$user->isEnrolled($course->id)) {
            return redirect()->route('courses.show', $courseSlug)
                ->with('error', 'Please enroll in this course first.');
        }

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)->first();

        $completedVideoIds = VideoProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('completed', true)
            ->pluck('video_id')
            ->toArray();

        // Get first unwatched video
        $firstVideo = null;
        foreach ($course->modules as $module) {
            foreach ($module->videos as $video) {
                if (!in_array($video->id, $completedVideoIds)) {
                    $firstVideo = $video;
                    break 2;
                }
            }
        }

        return view('frontend.courses.learn', compact('course', 'enrollment', 'completedVideoIds', 'firstVideo'));
    }

    public function watchVideo(string $courseSlug, int $videoId)
    {
        $user   = auth()->user();
        $course = Course::where('slug', $courseSlug)
            ->with(['modules.videos'])
            ->firstOrFail();

        if (!$user->isEnrolled($course->id)) {
            return redirect()->route('courses.show', $courseSlug)
                ->with('error', 'Please enroll in this course first.');
        }

        $video = Video::findOrFail($videoId);
        $video->increment('views_count');

        $module    = $video->module()->with('videos')->first();
        $allVideos = $course->videos()->orderBy('module_id')->orderBy('order')->get();

        $currentIndex = $allVideos->search(fn($v) => $v->id === $videoId);
        $nextVideo    = $currentIndex !== false ? $allVideos->get($currentIndex + 1) : null;
        $prevVideo    = $currentIndex > 0       ? $allVideos->get($currentIndex - 1) : null;

        $progress = VideoProgress::firstOrNew([
            'user_id'  => $user->id,
            'video_id' => $videoId,
        ]);

        $completedVideoIds = VideoProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('completed', true)
            ->pluck('video_id')
            ->toArray();

        return view('frontend.courses.watch', compact(
            'course', 'video', 'module', 'nextVideo', 'prevVideo', 'progress', 'completedVideoIds'
        ));
    }

    public function updateProgress(Request $request, int $id)
    {
        $request->validate(['watched_seconds' => 'required|integer|min:0']);

        $video    = Video::findOrFail($id);
        $userId   = auth()->id();
        $duration = (int) $video->duration_seconds;

        // Mark complete if watched 85%+ or duration unknown
        $isCompleted = $duration > 0
            ? $request->watched_seconds >= $duration * 0.85
            : $request->watched_seconds >= 30;

        $progress = VideoProgress::updateOrCreate(
            ['user_id' => $userId, 'video_id' => $id],
            [
                'course_id'       => $video->course_id,
                'watched_seconds' => $request->watched_seconds,
                'completed'       => $isCompleted,
                'completed_at'    => $isCompleted ? now() : null,
            ]
        );

        // Update enrollment progress %
        $totalVideos     = Video::where('course_id', $video->course_id)->where('is_active', true)->count();
        $completedVideos = VideoProgress::where('user_id', $userId)
            ->where('course_id', $video->course_id)
            ->where('completed', true)
            ->count();

        $percent = $totalVideos > 0 ? round(($completedVideos / $totalVideos) * 100) : 0;

        Enrollment::where('user_id', $userId)
            ->where('course_id', $video->course_id)
            ->update([
                'progress_percent' => $percent,
                'completed_at'     => $percent >= 100 ? now() : null,
            ]);

        return response()->json([
            'success'   => true,
            'completed' => $progress->completed,
            'progress'  => $percent,
        ]);
    }
}
