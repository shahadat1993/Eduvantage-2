@extends('frontend.layouts.app')
@section('title','Payment Successful')
@section('content')
<div class="container py-5 text-center" style="max-width:480px">
  <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;border-radius:50%;background:var(--teal-light)">
    <i class="bx bx-check" style="font-size:2.4rem;color:var(--teal)"></i>
  </div>
  <h2 class="font-display fw-normal mt-2" style="font-weight:600">Payment successful</h2>
  <p class="text-soft">You've been successfully enrolled. Start learning now!</p>
  <a href="{{ route('student.dashboard') }}" class="btn btn-primary px-5 py-3 mt-2">Go to My Learning</a>
</div>
@endsection
