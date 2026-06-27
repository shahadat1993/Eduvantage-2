<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller {
    public function index(Request $request) {
        $query = Enrollment::with(['user','course']);
        if ($s=$request->get('search')) $query->whereHas('user',fn($q)=>$q->where('name','like',"%{$s}%")->orWhere('email','like',"%{$s}%"));
        if ($status=$request->get('status')) $query->where('status',$status);
        $enrollments = $query->latest()->paginate(20)->withQueryString();
        return view('admin.enrollments.index', compact('enrollments'));
    }
}
