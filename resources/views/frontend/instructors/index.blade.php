@extends('frontend.layouts.app')
@section('title','Our Instructors')
@section('content')
<div class="page-hero">
  <div class="container-xl">
    <div class="eyebrow mb-2"><span class="ln"></span>Meet the teachers</div>
    <h1 class="font-display fw-normal mb-1" style="font-size:2rem;font-weight:600">Our instructors</h1>
    <p class="text-soft mb-0">Learn from industry experts with real-world experience</p>
  </div>
</div>
<div class="container-xl py-5">
  <div class="row g-4">
    @forelse($instructors as $instructor)
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <a href="{{ route('instructors.show',$instructor->id) }}" class="text-decoration-none">
        <div class="card border h-100 text-center p-4" style="border-radius:16px;transition:all .2s;border-color:var(--line)!important" onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 14px 32px rgba(21,23,43,.1)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
          <img src="{{ $instructor->avatar_url }}" class="rounded-circle mx-auto mb-3" width="80" height="80" style="object-fit:cover;border:3px solid var(--paper-dim)">
          <h6 class="fw-bold text-ink mb-1">{{ $instructor->name }}</h6>
          @if($instructor->bio)
            <p class="text-soft small mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $instructor->bio }}</p>
          @endif
          <div class="d-flex justify-content-center gap-3 mt-auto">
            <div class="text-center">
              <div class="fw-bold font-display text-terracotta">{{ $instructor->courses_count }}</div>
              <div class="text-soft" style="font-size:.75rem">Courses</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    @empty
    <div class="col-12 text-center py-5">
      <div style="font-size:3.5rem;color:var(--line)"><i class="bx bx-chalkboard"></i></div>
      <h4 class="font-display fw-normal mt-3" style="font-weight:600">No instructors yet</h4>
    </div>
    @endforelse
  </div>
  <div class="mt-4 d-flex justify-content-center">{{ $instructors->links() }}</div>
</div>
@endsection
