@extends('frontend.layouts.app')
@section('title','Payment Failed')
@section('content')
<div class="container py-5 text-center" style="max-width:480px">
  <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;border-radius:50%;background:#FBE7DE">
    <i class="bx bx-x" style="font-size:2.4rem;color:var(--terracotta-dark)"></i>
  </div>
  <h2 class="font-display fw-normal mt-2" style="font-weight:600">Payment failed</h2>
  <p class="text-soft">Something went wrong with your payment. Please try again.</p>
  <a href="{{ route('courses.index') }}" class="btn btn-primary px-5 py-3 mt-2">Browse Courses</a>
</div>
@endsection
