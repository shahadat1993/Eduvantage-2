<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller {
    public function index() { return view('admin.reports.index', $this->getStats()); }
    public function revenue(Request $request) {
        $period = $request->get('period','30');
        $data = Payment::where('status','completed')->where('created_at','>=',now()->subDays($period))->selectRaw('DATE(created_at) as date, SUM(amount) as total, COUNT(*) as count')->groupBy('date')->orderBy('date')->get();
        return response()->json($data);
    }
    public function enrollments(Request $request) {
        $period = $request->get('period','30');
        $data = Enrollment::where('created_at','>=',now()->subDays($period))->selectRaw('DATE(created_at) as date, COUNT(*) as count')->groupBy('date')->orderBy('date')->get();
        return response()->json($data);
    }
    private function getStats() {
        return [
            'totalRevenue'      => Payment::where('status','completed')->sum('amount'),
            'monthRevenue'      => Payment::where('status','completed')->whereMonth('created_at',now()->month)->sum('amount'),
            'totalStudents'     => User::role('student')->count(),
            'totalCourses'      => Course::where('status','published')->count(),
            'totalEnrollments'  => Enrollment::count(),
            'completedCourses'  => Enrollment::whereNotNull('completed_at')->count(),
            'topCourses'        => Course::withCount('enrollments')->orderByDesc('enrollments_count')->take(10)->get(),
            'recentPayments'    => Payment::with(['user','course'])->where('status','completed')->latest()->take(5)->get(),
        ];
    }
}
