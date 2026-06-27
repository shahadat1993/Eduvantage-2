<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller {
    public function store(Request $request, int $courseId) {
        $request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'nullable|string|max:1000']);
        $course = Course::findOrFail($courseId);
        abort_unless(auth()->user()->isEnrolled($courseId),403,'Enroll to leave a review.');
        Review::updateOrCreate(['user_id'=>auth()->id(),'course_id'=>$courseId],['rating'=>$request->rating,'comment'=>$request->comment,'is_approved'=>false]);
        return back()->with('success','Review submitted! It will appear after approval.');
    }
}
