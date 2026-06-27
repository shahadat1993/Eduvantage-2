<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class SearchController extends Controller {
    public function liveSearch(Request $request) {
        $q = trim($request->get('q',''));
        if (strlen($q) < 2) return response()->json(['results'=>[]]);
        $courses = Course::published()->search($q)->with('category')
            ->select('id','title','slug','thumbnail','price','discount_price','is_free')
            ->take(6)->get()->map(fn($c)=>[
                'type'    => 'course',
                'title'   => $c->title,
                'subtitle'=> $c->category?->name,
                'url'     => route('courses.show', $c->slug),
                'image'   => $c->thumbnail_url,
                'price'   => $c->is_free ? 'Free' : '৳'.number_format($c->effective_price),
            ]);
        $categories = Category::where('is_active',true)->where('name','like',"%{$q}%")
            ->select('id','name','slug','icon','color')->take(3)->get()->map(fn($c)=>[
                'type'    => 'category',
                'title'   => $c->name,
                'subtitle'=> 'Category',
                'url'     => route('category.courses', $c->slug),
                'icon'    => $c->icon,
            ]);
        return response()->json(['results'=>$courses->merge($categories)->values()]);
    }
}
