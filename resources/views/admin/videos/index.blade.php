@extends('admin.layouts.app')
@section('title','Videos — '.$module->title)
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}" class="text-muted">Courses</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.edit',$course) }}" class="text-muted">{{ Str::limit($course->title,25) }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.modules.index',$course) }}" class="text-muted">Modules</a></li>
  <li class="breadcrumb-item active">Videos: {{ $module->title }}</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:14px">
  <div class="card-header border-0 bg-white p-4 d-flex align-items-center justify-content-between" style="border-radius:14px 14px 0 0">
    <div>
      <h5 class="fw-bold mb-0">{{ $module->title }}</h5>
      <small class="text-muted"><i class="bx bx-book-open me-1"></i>{{ $course->title }}</small>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.courses.modules.index',$course) }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px"><i class="bx bx-arrow-back me-1"></i>Back</a>
      <a href="{{ route('admin.modules.videos.create',$module) }}" class="btn btn-primary btn-sm" style="border-radius:8px"><i class="bx bx-plus me-1"></i>Add Video</a>
    </div>
  </div>
  <div class="card-body p-4">
    @if($videos->count())
      <div class="mb-3 p-3 rounded-3 d-flex align-items-center gap-3 flex-wrap" style="background:#f8f8ff;border:1px solid #e8e8f5">
        <div class="text-muted small"><i class="bx bx-video me-1 text-primary"></i><strong>{{ $videos->count() }}</strong> videos</div>
        <div class="text-muted small"><i class="bx bx-time me-1 text-primary"></i><strong>{{ $module->formatted_duration }}</strong> total</div>
        <div class="text-muted small"><i class="bx bx-lock-open me-1 text-success"></i><strong>{{ $videos->where('is_preview',true)->count() }}</strong> free previews</div>
        <div class="ms-auto text-muted small"><i class="bx bx-info-circle me-1"></i>Drag to reorder</div>
      </div>

      <div id="videoList">
        @foreach($videos as $video)
        <div class="card border mb-3 video-item" data-id="{{ $video->id }}" style="border-radius:12px;transition:all .2s">
          <div class="card-body p-3">
            <div class="d-flex align-items-center gap-3">
              {{-- Drag handle --}}
              <i class="bx bx-menu text-muted flex-shrink-0" style="font-size:1.2rem;cursor:grab" title="Drag to reorder"></i>

              {{-- Thumbnail --}}
              <div class="flex-shrink-0 position-relative" style="width:80px;height:52px;border-radius:8px;overflow:hidden;background:#1a1c2e">
                <img src="{{ $video->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center">
                  <i class="bx bx-play-circle text-white" style="font-size:1.5rem;opacity:.8"></i>
                </div>
              </div>

              {{-- Info --}}
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                  <span class="fw-semibold" style="font-size:.9rem">{{ $video->title }}</span>
                  {{-- Type badge --}}
                  @php $typeColors=['youtube'=>['#ff0000','bxl-youtube'],'vimeo'=>['#1ab7ea','bxl-vimeo'],'upload'=>['#696cff','bx-cloud-upload'],'external'=>['#ffab00','bx-link']]; $tc=$typeColors[$video->video_type]??['#888','bx-video']; @endphp
                  <span class="badge" style="background:{{ $tc[0] }}18;color:{{ $tc[0] }};border-radius:20px;font-size:.7rem">
                    <i class="bx {{ $tc[1] }} me-1"></i>{{ ucfirst($video->video_type) }}
                  </span>
                  @if($video->is_preview)
                    <span class="badge" style="background:#e6f9ec;color:#71dd37;border-radius:20px;font-size:.7rem"><i class="bx bx-lock-open me-1"></i>Free Preview</span>
                  @endif
                  @if(!$video->is_active)
                    <span class="badge bg-secondary" style="border-radius:20px;font-size:.7rem">Hidden</span>
                  @endif
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                  @if($video->duration_seconds > 0)
                    <span class="text-muted small"><i class="bx bx-time me-1"></i>{{ $video->formatted_duration }}</span>
                  @endif
                  @if($video->views_count > 0)
                    <span class="text-muted small"><i class="bx bx-show me-1"></i>{{ number_format($video->views_count) }} views</span>
                  @endif
                  @if($video->description)
                    <span class="text-muted small text-truncate" style="max-width:200px">{{ $video->description }}</span>
                  @endif
                </div>
              </div>

              {{-- Actions --}}
              <div class="d-flex gap-2 flex-shrink-0">
                {{-- Preview button --}}
                @if($video->embed_url)
                <button type="button" class="btn btn-sm btn-outline-info" style="border-radius:8px"
                  onclick="previewVideo('{{ $video->embed_url }}','{{ $video->video_type }}','{{ $video->title }}')" title="Preview">
                  <i class="bx bx-play"></i>
                </button>
                @endif
                <a href="{{ route('admin.videos.edit',$video) }}" class="btn btn-sm btn-icon btn-outline-primary" style="border-radius:8px" title="Edit"><i class="bx bx-edit"></i></a>
                <form action="{{ route('admin.videos.toggle',$video) }}" method="POST" class="d-inline">@csrf
                  <button class="btn btn-sm btn-icon btn-outline-{{ $video->is_active?'warning':'success' }}" style="border-radius:8px" title="{{ $video->is_active?'Hide':'Show' }}">
                    <i class="bx bx-{{ $video->is_active?'hide':'show' }}"></i>
                  </button>
                </form>
                <form action="{{ route('admin.videos.destroy',$video) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger" style="border-radius:8px" data-confirm-delete title="Delete"><i class="bx bx-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @else
      <div class="text-center py-5">
        <div style="font-size:4rem;margin-bottom:12px">🎬</div>
        <h5 class="fw-bold">No videos yet</h5>
        <p class="text-muted">Add your first video to this module.</p>
        <a href="{{ route('admin.modules.videos.create',$module) }}" class="btn btn-primary px-4" style="border-radius:10px"><i class="bx bx-plus me-1"></i>Add First Video</a>
      </div>
    @endif
  </div>
</div>

{{-- Preview Modal --}}
<div class="modal fade" id="previewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius:16px;overflow:hidden">
      <div class="modal-header border-0" style="background:#1a1c2e">
        <h6 class="modal-title text-white fw-bold" id="previewTitle">Video Preview</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopPreview()"></button>
      </div>
      <div class="modal-body p-0" style="background:#000">
        <div class="ratio ratio-16x9">
          <iframe id="previewFrame" src="" allowfullscreen style="border:none;display:block"></iframe>
          <video id="previewVid" controls style="width:100%;display:none;background:#000"><source id="previewSrc"></video>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function previewVideo(url, type, title) {
  document.getElementById('previewTitle').textContent = title;
  const frame = document.getElementById('previewFrame');
  const vid   = document.getElementById('previewVid');
  const src   = document.getElementById('previewSrc');

  if (type === 'upload') {
    frame.style.display = 'none';
    vid.style.display   = 'block';
    src.src = url;
    vid.load();
  } else {
    vid.style.display   = 'none';
    frame.style.display = 'block';
    // autoplay
    frame.src = url + (url.includes('?') ? '&' : '?') + 'autoplay=1';
  }
  new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function stopPreview() {
  document.getElementById('previewFrame').src = '';
  const vid = document.getElementById('previewVid');
  vid.pause(); document.getElementById('previewSrc').src = '';
}
</script>
@endpush
