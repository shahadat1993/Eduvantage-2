@extends('frontend.layouts.app')
@section('title', $instructor->name . ' — Instructor')
@section('content')
{{-- Instructor hero --}}
<div style="background:var(--ink);padding:60px 0;position:relative;overflow:hidden">
  <div style="position:absolute;right:-80px;top:-80px;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(232,99,58,.14),transparent 70%)"></div>
  <div class="container-xl position-relative">
    <div class="d-flex align-items-start gap-4 flex-wrap">
      <img src="{{ $instructor->avatar_url }}" class="rounded-circle flex-shrink-0" width="100" height="100" style="object-fit:cover;border:4px solid #E8633A">
      <div class="text-white">
        <div class="eyebrow mb-2"><span class="ln"></span>Instructor</div>
        <h1 class="font-display fw-normal mb-2" style="font-size:1.9rem;color:#fff;font-weight:600">{{ $instructor->name }}</h1>
        @if($instructor->bio)
          <p class="mb-3" style="color:#A9ACC4;max-width:600px;font-size:.95rem;line-height:1.7">{{ $instructor->bio }}</p>
        @endif
        <div class="d-flex flex-wrap gap-4">
          <div><span class="fw-bold font-display" style="font-size:1.5rem;color:#E8633A">{{ $totalCourses }}</span><div style="color:#9396AE;font-size:.85rem">Courses</div></div>
          <div><span class="fw-bold font-display" style="font-size:1.5rem;color:#3AA98C">{{ number_format($totalStudents) }}</span><div style="color:#9396AE;font-size:.85rem">Students</div></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container-xl py-5">
  <h3 class="font-display fw-normal mb-4" style="font-weight:600">Courses by {{ $instructor->name }}</h3>
  @if($courses->count())
    <div class="row g-4">
      @foreach($courses as $course)
        @include('frontend.partials.course-card', compact('course'))
      @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $courses->links() }}</div>
  @else
    <div class="text-center py-5">
      <div style="font-size:3.5rem;color:var(--line)"><i class="bx bx-book-open"></i></div>
      <p class="mt-3 text-soft">No published courses yet.</p>
    </div>
  @endif
</div>
@endsection
