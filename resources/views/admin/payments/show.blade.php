@extends('admin.layouts.app')
@section('title','Payment Detail')
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
<div class="card border-0 shadow-sm">
  <div class="card-header border-0 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Payment Detail</h5>
    <span class="badge bg-{{ $payment->status=='completed'?'success':($payment->status=='pending'?'warning':'danger') }} fs-6 text-capitalize">{{ $payment->status }}</span>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6"><label class="small text-muted">Transaction ID</label><p class="fw-mono">{{ $payment->transaction_id }}</p></div>
      <div class="col-md-6"><label class="small text-muted">Date</label><p>{{ $payment->created_at->format('d M Y, h:i A') }}</p></div>
      <div class="col-md-6"><label class="small text-muted">Student</label><p><span class="fw-medium">{{ $payment->user?->name }}</span><br><small class="text-muted">{{ $payment->user?->email }}</small></p></div>
      <div class="col-md-6"><label class="small text-muted">Course</label><p>{{ $payment->course?->title }}</p></div>
      <div class="col-md-4"><label class="small text-muted">Amount</label><p class="fs-4 fw-bold text-primary">৳{{ number_format($payment->amount) }}</p></div>
      <div class="col-md-4"><label class="small text-muted">Currency</label><p>{{ $payment->currency }}</p></div>
      <div class="col-md-4"><label class="small text-muted">Method</label><p class="text-capitalize">{{ $payment->payment_method }}</p></div>
    </div>
  </div>
  <div class="card-footer border-0 d-flex gap-2">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i>Back</a>
    @if($payment->status==='completed')
      <form action="{{ route('admin.payments.refund',$payment) }}" method="POST">@csrf
        <button type="submit" class="btn btn-warning"><i class="bx bx-refresh me-1"></i>Mark Refunded</button>
      </form>
    @endif
  </div>
</div>
</div></div>
@endsection
