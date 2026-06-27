<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller {
    public function index(Request $request) {
        $query = Review::with(['user','course']);
        if ($status=$request->get('status')) $query->where('is_approved',$status==='approved');
        if ($s=$request->get('search')) $query->whereHas('course',fn($q)=>$q->where('title','like',"%{$s}%"))->orWhereHas('user',fn($q)=>$q->where('name','like',"%{$s}%"));
        $reviews = $query->latest()->paginate(20)->withQueryString();
        return view('admin.reviews.index', compact('reviews'));
    }
    public function approve(Review $review) { $review->update(['is_approved'=>!$review->is_approved]); return back()->with('success','Review status updated!'); }
    public function destroy(Review $review) { $review->delete(); return back()->with('success','Review deleted!'); }
}
