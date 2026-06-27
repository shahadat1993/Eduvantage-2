<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller {
    public function index(Request $request) {
        $query = Course::published()->with(['category','instructor'])->withCount('enrollments');
        if ($s=$request->get('search'))      $query->search($s);
        if ($cat=$request->get('category'))  $query->whereHas('category',fn($q)=>$q->where('slug',$cat));
        if ($level=$request->get('level'))   $query->where('level',$level);
        if ($price=$request->get('price')) {
            if ($price==='free') $query->where('is_free',true);
            elseif ($price==='paid') $query->where('is_free',false);
        }
        $sort = $request->get('sort','newest');
        match($sort) {
            'popular' => $query->orderByDesc('enrolled_count'),
            'rating'  => $query->orderByDesc('rating'),
            'price_low'  => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            default   => $query->latest(),
        };
        $courses    = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active',true)->withCount(['courses'=>fn($q)=>$q->where('status','published')])->orderByDesc('courses_count')->get();
        return view('frontend.courses.index', compact('courses','categories'));
    }
    public function show(string $slug) {
        $course = Course::where('slug',$slug)->where('status','published')
            ->with(['category','instructor','modules.videos','reviews.user'])->firstOrFail();
        $enrolled  = auth()->check() ? auth()->user()->isEnrolled($course->id) : false;
        $wishlisted= auth()->check() ? auth()->user()->isWishlisted($course->id) : false;
        $related   = Course::published()->where('category_id',$course->category_id)->where('id','!=',$course->id)->take(4)->get();
        return view('frontend.courses.show', compact('course','enrolled','wishlisted','related'));
    }
    public function byCategory(string $slug) {
        $category = Category::where('slug',$slug)->where('is_active',true)->firstOrFail();
        $courses  = Course::published()->byCategory($category->id)->with(['category','instructor'])->withCount('enrollments')->latest()->paginate(12);
        $categories=Category::where('is_active',true)->orderBy('name')->get();
        return view('frontend.courses.index', compact('courses','categories','category'));
    }
}
