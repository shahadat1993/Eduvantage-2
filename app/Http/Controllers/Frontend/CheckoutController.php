<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;

class CheckoutController extends Controller
{
    public function show(string $slug)
    {
        $course = Course::where('slug', $slug)->where('status', 'published')->firstOrFail();
        if (auth()->user()->isEnrolled($course->id)) {
            return redirect()->route('student.course', $slug)->with('info', 'You are already enrolled!');
        }
        return view('frontend.checkout.show', compact('course'));
    }

    // ── Free Enrollment ────────────────────────────────────────
    public function freeEnroll(Request $request, string $slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        abort_unless($course->is_free || $course->effective_price == 0, 403);

        if (auth()->user()->isEnrolled($course->id)) {
            return redirect()->route('student.course', $slug);
        }

        $payment = Payment::create([
            'user_id'        => auth()->id(),
            'course_id'      => $course->id,
            'transaction_id' => 'FREE-' . strtoupper(Str::random(10)),
            'payment_method' => 'free',
            'amount'         => 0,
            'currency'       => 'BDT',
            'status'         => 'completed',
        ]);

        Enrollment::create([
            'user_id'     => auth()->id(),
            'course_id'   => $course->id,
            'payment_id'  => $payment->id,
            'amount_paid' => 0,
            'status'      => 'active',
            'enrolled_at' => now(),
        ]);

        $course->increment('enrolled_count');

        return redirect()->route('student.course', $slug)
            ->with('success', '🎉 Enrolled successfully! Happy learning!');
    }

    // ── Stripe Intent ──────────────────────────────────────────
    public function stripeCheckout(Request $request, string $slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $intent = PaymentIntent::create([
                'amount'   => (int) ($course->effective_price * 100),
                'currency' => 'usd',
                'metadata' => ['course_id' => $course->id, 'user_id' => auth()->id()],
            ]);

            // Create pending payment record
            Payment::create([
                'user_id'                => auth()->id(),
                'course_id'              => $course->id,
                'transaction_id'         => $intent->id,
                'payment_method'         => 'stripe',
                'amount'                 => $course->effective_price,
                'currency'               => 'USD',
                'status'                 => 'pending',
                'stripe_payment_intent'  => $intent->id,
            ]);

            return response()->json(['client_secret' => $intent->client_secret]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    // ── Stripe Webhook ─────────────────────────────────────────
    public function stripeWebhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Webhook error'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $intent  = $event->data->object;
            $payment = Payment::where('stripe_payment_intent', $intent->id)->first();

            if ($payment && $payment->status === 'pending') {
                $payment->update(['status' => 'completed']);
                $this->createEnrollment($payment);
            }
        }

        return response()->json(['received' => true]);
    }

    // ── Manual Payment (bKash / Nagad) ─────────────────────────
    public function manualPayment(Request $request, string $slug)
    {
        $request->validate([
            'method'         => 'required|in:bkash,nagad',
            'number'         => 'required|string|min:11|max:14',
            'transaction_id' => 'required|string|min:5|max:30',
        ]);

        $course = Course::where('slug', $slug)->firstOrFail();

        if (auth()->user()->isEnrolled($course->id)) {
            return redirect()->route('student.course', $slug);
        }

        // Check duplicate transaction
        $exists = Payment::where('transaction_id', $request->transaction_id)->exists();
        if ($exists) {
            return back()->with('error', 'This transaction ID has already been used.');
        }

        // Create pending payment — admin will approve
        Payment::create([
            'user_id'        => auth()->id(),
            'course_id'      => $course->id,
            'transaction_id' => strtoupper($request->transaction_id),
            'payment_method' => $request->method,
            'amount'         => $course->effective_price,
            'currency'       => 'BDT',
            'status'         => 'pending',
            'manual_number'  => $request->number,
        ]);

        return redirect()->route('courses.show', $slug)
            ->with('success', '✅ Payment submitted! Your enrollment will be activated after verification (usually within 1 hour).');
    }

    // ── Admin: Approve manual payment ──────────────────────────
    public function approveManual(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Payment is not pending.');
        }

        $payment->update(['status' => 'completed']);
        $this->createEnrollment($payment);

        return back()->with('success', 'Payment approved and student enrolled!');
    }

    // ── Success / Failure pages ────────────────────────────────
    public function paymentSuccess()
    {
        return view('frontend.checkout.success');
    }

    public function paymentFailed()
    {
        return view('frontend.checkout.failed');
    }

    // ── Helper ─────────────────────────────────────────────────
    private function createEnrollment(Payment $payment): void
    {
        if (Enrollment::where('user_id', $payment->user_id)->where('course_id', $payment->course_id)->exists()) {
            return;
        }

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
}
