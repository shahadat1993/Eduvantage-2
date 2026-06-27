@extends('frontend.layouts.app')
@section('title', $course->title . ' — My Learning')
@section('content')
<div class="page-hero">
  <div class="container-xl">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <nav class="mb-1" style="font-size:.82rem">
          <a href="{{ route('student.dashboard') }}" class="text-soft text-decoration-none">My Learning</a>
          <span class="text-soft mx-2">›</span>
          <span class="text-soft">{{ Str::limit($course->title,40) }}</span>
        </nav>
        <h2 class="font-display fw-normal mb-2" style="font-size:1.6rem;font-weight:600">{{ $course->title }}</h2>
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <div class="d-flex align-items-center gap-2">
            <div class="progress" style="width:160px;height:7px;border-radius:10px;background:var(--line)"><div class="progress-bar" style="width:{{ $enrollment->progress_percent }}%;background:var(--terracotta);border-radius:10px"></div></div>
            <span class="fw-bold small text-terracotta" style="font-family:var(--font-mono)">{{ $enrollment->progress_percent }}%</span>
          </div>
          @if($enrollment->completed_at)
            <span class="badge" style="background:var(--teal-light);color:var(--teal);border-radius:6px"><i class="bx bx-check-circle me-1"></i>Completed!</span>
          @endif
        </div>
      </div>
      @if($firstVideo)
        <a href="{{ route('student.video',[$course->slug,$firstVideo->id]) }}" class="btn btn-primary px-4 py-2 fw-bold">
          <i class="bx bx-play-circle me-2"></i>Continue Learning
        </a>
      @endif
    </div>
  </div>
</div>

<div class="container-xl py-5">
  @foreach($course->modules as $module)
  <div class="card border mb-4" style="border-radius:14px;overflow:hidden;border-color:var(--line)!important">
    <div class="p-4 d-flex align-items-center justify-content-between" style="background:var(--paper-dim);border-bottom:1px solid var(--line)">
      <div class="d-flex align-items-center gap-3">
        <span style="font-family:var(--font-mono);font-size:.85rem;font-weight:700;color:var(--terracotta-dark)">{{ sprintf('%02d', $loop->iteration) }}</span>
        <div>
          <h5 class="font-display fw-normal mb-0" style="font-size:1.1rem;font-weight:600">{{ $module->title }}</h5>
          @if($module->description)<p class="text-soft small mb-0 mt-1">{{ $module->description }}</p>@endif
        </div>
      </div>
      <div class="text-soft small text-end">
        <div>{{ $module->videos->count() }} lessons</div>
        <div>{{ $module->formatted_duration }}</div>
      </div>
    </div>
    @foreach($module->videos as $video)
      @php $done = in_array($video->id, $completedVideoIds); @endphp
      <a href="{{ route('student.video',[$course->slug,$video->id]) }}"
        class="d-flex align-items-center gap-3 p-4 text-decoration-none text-ink"
        style="transition:background .15s;background:{{ $done?'#FAFCFB':'#fff' }};border-bottom:1px solid var(--paper-dim)"
        onmouseenter="this.style.background='var(--paper-dim)'" onmouseleave="this.style.background='{{ $done?'#FAFCFB':'#fff' }}'">
        <span style="font-family:var(--font-mono);font-size:.72rem;color:#B8B0A0;width:20px;flex-shrink:0">{{ sprintf('%02d', $loop->iteration) }}</span>
        {{-- Status icon --}}
        <div class="flex-shrink-0 d-flex align-items-center justify-content-center" style="width:38px;height:38px;border-radius:50%;background:{{ $done?'var(--teal-light)':'#FBE7DE' }}">
          @if($done)
            <i class="bx bx-check" style="color:var(--teal);font-size:1.2rem"></i>
          @else
            <i class="bx bx-play" style="color:var(--terracotta);font-size:1.1rem"></i>
          @endif
        </div>
        {{-- Info --}}
        <div class="flex-grow-1 min-w-0">
          <div class="fw-medium" style="font-size:.9rem;{{ $done?'color:var(--teal)':'' }}">{{ $video->title }}</div>
          <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
            @php $typeIcons=['youtube'=>'bxl-youtube','vimeo'=>'bxl-vimeo','upload'=>'bx-video','external'=>'bx-link']; @endphp
            <span class="text-soft" style="font-size:.75rem"><i class="bx {{ $typeIcons[$video->video_type]??'bx-video' }} me-1"></i>{{ ucfirst($video->video_type) }}</span>
            @if($video->is_preview)<span class="badge" style="background:var(--teal-light);color:var(--teal);border-radius:6px;font-size:.7rem">Free Preview</span>@endif
          </div>
        </div>
        {{-- Duration --}}
        <div class="flex-shrink-0 text-end">
          <div class="text-soft small">{{ $video->formatted_duration }}</div>
          @if($done)<div style="font-size:.72rem;color:var(--teal);font-weight:600">✓ Done</div>@endif
        </div>
        <i class="bx bx-chevron-right text-soft flex-shrink-0"></i>
      </a>
    @endforeach
  </div>
  @endforeach
</div>
@endsection
