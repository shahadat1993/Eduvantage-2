@extends('frontend.layouts.app')
@section('title','My Learning')
@section('content')
<div class="page-hero">
  <div class="container d-flex align-items-center gap-3">
    <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="56" height="56" style="object-fit:cover;border:3px solid #fff;box-shadow:0 2px 12px rgba(21,23,43,.12)">
    <div>
      <div class="eyebrow mb-1"><span class="ln"></span>My learning</div>
      <h2 class="font-display fw-normal mb-0" style="font-size:1.6rem;font-weight:600">Welcome back, {{ auth()->user()->name }}</h2>
    </div>
  </div>
</div>
<div class="container py-5">
  <!-- Stats -->
  <div class="row g-3 mb-5">
    @foreach([['bx-book-open','#E8633A',$stats['enrolled'],'Enrolled'],['bx-check-circle','#0F6B5C',$stats['completed'],'Completed'],['bx-loader-alt','#C99A3B',$stats['in_progress'],'In progress']] as $s)
      <div class="col-md-4">
        <div class="card border p-4 text-center" style="border-radius:14px;border-color:var(--line)!important">
          <i class="bx {{ $s[0] }} fs-2 mb-2" style="color:{{ $s[1] }}"></i>
          <div class="fs-2 fw-bold font-display" style="color:{{ $s[1] }}">{{ $s[2] }}</div>
          <div class="text-soft small">{{ $s[3] }}</div>
        </div>
      </div>
    @endforeach
  </div>
  <!-- Courses grid -->
  <h4 class="font-display fw-normal mb-4" style="font-weight:600">My courses</h4>
  @if($enrollments->count())
    <div class="row g-4">
      @foreach($enrollments as $enrollment)
        @php $course = $enrollment->course; @endphp
        <div class="col-md-6 col-lg-4">
          <div class="card border h-100" style="border-radius:14px;overflow:hidden;border-color:var(--line)!important">
            <div class="position-relative">
              <img src="{{ $course->thumbnail_url }}" class="card-img-top" style="height:160px;object-fit:cover">
              <div class="position-absolute bottom-0 left-0 right-0 w-100" style="height:4px;background:rgba(21,23,43,.1)">
                <div style="height:100%;background:var(--terracotta);width:{{ $enrollment->progress_percent }}%"></div>
              </div>
            </div>
            <div class="card-body p-3">
              <h6 class="fw-semibold mb-1 text-ink" style="font-size:.9rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $course->title }}</h6>
              <small class="text-soft d-block mb-3">{{ $course->instructor?->name }}</small>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="flex-grow-1 me-3">
                  <div class="progress" style="height:6px;border-radius:10px;background:var(--paper-dim)">
                    <div class="progress-bar" style="width:{{ $enrollment->progress_percent }}%;background:var(--terracotta)"></div>
                  </div>
                </div>
                <small class="text-soft fw-medium" style="font-family:var(--font-mono)">{{ $enrollment->progress_percent }}%</small>
              </div>
              <a href="{{ route('student.course',$course->slug) }}" class="btn btn-primary w-100 btn-sm py-2">
                {{ $enrollment->progress_percent > 0 ? 'Continue' : 'Start learning' }}
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $enrollments->links() }}</div>
  @else
    <div class="text-center py-5">
      <div style="font-size:4rem;color:var(--line)"><i class="bx bx-book-open"></i></div>
      <h4 class="font-display fw-normal mt-3" style="font-weight:600">No courses yet</h4>
      <p class="text-soft">Start your learning journey by enrolling in a course.</p>
      <a href="{{ route('courses.index') }}" class="btn btn-primary px-5">Browse courses</a>
    </div>
  @endif
</div>
@endsection
