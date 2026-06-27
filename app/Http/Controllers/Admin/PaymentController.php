<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'course']);

        if ($s = $request->get('search')) {
            $query->where(function($q) use ($s) {
                $q->where('transaction_id', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('name','like',"%{$s}%")->orWhere('email','like',"%{$s}%"));
            });
        }
        if ($status = $request->get('status'))   $query->where('status', $status);
        if ($method = $request->get('method'))   $query->where('payment_method', $method);
        if ($date   = $request->get('date'))     $query->whereDate('created_at', $date);

        $payments = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total'    => Payment::where('status','completed')->sum('amount'),
            'count'    => Payment::where('status','completed')->count(),
            'pending'  => Payment::where('status','pending')->count(),
            'refunded' => Payment::where('status','refunded')->count(),
            'bkash'    => Payment::where('status','completed')->where('payment_method','bkash')->count(),
            'nagad'    => Payment::where('status','completed')->where('payment_method','nagad')->count(),
            'stripe'   => Payment::where('status','completed')->where('payment_method','stripe')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', ['payment' => $payment->load(['user', 'course'])]);
    }

    public function approve(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Only pending payments can be approved.');
        }

        $payment->update(['status' => 'completed']);

        // Create enrollment if not exists
        if (!Enrollment::where('user_id', $payment->user_id)->where('course_id', $payment->course_id)->exists()) {
            Enrollment::create([
                'user_id'     => $payment->user_id,
                'course_id'   => $payment->course_id,
                'payment_id'  => $payment->id,
                'amount_paid' => $payment->amount,
                'status'      => 'active',
                'enrolled_at' => now(),
            ]);
            Course::find($payment->course_id)?->increment('enrolled_count');
        }

        return back()->with('success', "✅ Payment approved! Student enrolled in course.");
    }

    public function refund(Payment $payment)
    {
        if ($payment->status !== 'completed') {
            return back()->with('error', 'Only completed payments can be refunded.');
        }
        $payment->update(['status' => 'refunded']);
        return back()->with('success', 'Payment marked as refunded.');
    }
}
