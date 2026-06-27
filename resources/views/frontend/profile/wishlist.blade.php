@extends('frontend.layouts.app')
@section('title','My Wishlist')
@section('content')
<div class="page-hero"><div class="container">
  <div class="eyebrow mb-2"><span class="ln"></span>Saved for later</div>
  <h2 class="font-display fw-normal mb-0" style="font-weight:600">My wishlist</h2>
</div></div>
<div class="container py-5">
  @if($wishlists->count())
    <div class="row g-4">
      @foreach($wishlists as $w)
        @php $course = $w->course; @endphp
        @include('frontend.partials.course-card', compact('course'))
      @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $wishlists->links() }}</div>
  @else
    <div class="text-center py-5">
      <div style="font-size:3.5rem;color:var(--line)"><i class="bx bx-heart"></i></div>
      <h4 class="font-display fw-normal mt-3" style="font-weight:600">Your wishlist is empty</h4>
      <p class="text-soft">Save courses you're interested in for later.</p>
      <a href="{{ route('courses.index') }}" class="btn btn-primary px-5">Browse courses</a>
    </div>
  @endif
</div>
@endsection
