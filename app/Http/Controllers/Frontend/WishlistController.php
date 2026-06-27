<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()
            ->wishlists()
            ->with(['course.category', 'course.instructor'])
            ->latest()
            ->paginate(12);

        return view('frontend.profile.wishlist', compact('wishlists'));
    }

    public function toggle(int $courseId)
    {
        $user     = auth()->user();
        $existing = Wishlist::where('user_id', $user->id)->where('course_id', $courseId)->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Removed from wishlist';
        } else {
            // Make sure course exists
            Course::findOrFail($courseId);
            Wishlist::create(['user_id' => $user->id, 'course_id' => $courseId]);
            $status = 'added';
            $message = 'Added to wishlist!';
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => $status, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
