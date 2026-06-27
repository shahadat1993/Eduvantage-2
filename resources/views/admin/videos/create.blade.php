@extends('admin.layouts.app')
@section('title','Add Video')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}" class="text-muted">Courses</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.modules.index',$course) }}" class="text-muted">{{ Str::limit($course->title,25) }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.modules.videos.index',$module) }}" class="text-muted">{{ $module->title }}</a></li>
  <li class="breadcrumb-item active">Add Video</li>
@endsection

@section('content')
<form action="{{ route('admin.modules.videos.store',$module) }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-4">
  {{-- Main form --}}
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4" style="border-radius:14px 14px 0 0">
        <h5 class="fw-bold mb-0">Video Details</h5>
        <small class="text-muted">{{ $course->title }} → {{ $module->title }}</small>
      </div>
      <div class="card-body p-4">
        <div class="mb-4">
          <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title') }}" placeholder="e.g. Introduction to Laravel Routing" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="2"
            placeholder="Brief description of this lesson...">{{ old('description') }}</textarea>
        </div>

        {{-- Video Type Selector --}}
        <div class="mb-4">
          <label class="form-label fw-semibold">Video Source <span class="text-danger">*</span></label>
          <div class="row g-3" id="videoTypeCards">
            @foreach(['youtube'=>['YouTube','bxl-youtube','#ff0000','Paste a YouTube link'],'vimeo'=>['Vimeo','bxl-vimeo','#1ab7ea','Paste a Vimeo link'],'upload'=>['Upload File','bx-cloud-upload','#696cff','Upload MP4/MOV from computer'],'external'=>['External URL','bx-link','#ffab00','Any direct video URL']] as $val=>$meta)
            <div class="col-6 col-md-3">
              <label class="d-block cursor-pointer" style="cursor:pointer">
                <input type="radio" name="video_type" value="{{ $val }}" class="d-none video-type-radio" {{ old('video_type','youtube')===$val?'checked':'' }}>
                <div class="video-type-card text-center p-3 rounded-3 border-2 border {{ old('video_type','youtube')===$val?'border-primary bg-label-primary':'' }}"
                  style="transition:all .2s;border-radius:12px!important">
                  <i class="bx {{ $meta[1] }} d-block mb-1" style="font-size:1.8rem;color:{{ $meta[2] }}"></i>
                  <div class="fw-semibold small">{{ $meta[0] }}</div>
                  <div class="text-muted" style="font-size:.72rem">{{ $meta[3] }}</div>
                </div>
              </label>
            </div>
            @endforeach
          </div>
        </div>

        {{-- URL field (YouTube/Vimeo/External) --}}
        <div id="urlField" class="mb-4">
          <label class="form-label fw-semibold" id="urlLabel">YouTube URL</label>
          <input type="text" name="video_url" id="videoUrlInput" class="form-control"
            value="{{ old('video_url') }}" placeholder="https://youtube.com/watch?v=...">
          {{-- Live Preview --}}
          <div id="videoPreviewBox" class="mt-3 d-none">
            <div class="ratio ratio-16x9" style="border-radius:12px;overflow:hidden;max-height:240px">
              <iframe id="previewIframe" src="" allowfullscreen style="border:none"></iframe>
            </div>
            <div class="d-flex align-items-center gap-2 mt-2">
              <i class="bx bx-check-circle text-success"></i>
              <small class="text-success fw-medium">Preview loaded successfully</small>
            </div>
          </div>
        </div>

        {{-- Upload field --}}
        <div id="uploadField" class="mb-4 d-none">
          <label class="form-label fw-semibold">Video File</label>
          <div class="border-2 border-dashed rounded-3 p-4 text-center" style="border-color:#d0d0d0;background:#fafafa;border-style:dashed" id="dropZone">
            <i class="bx bx-cloud-upload d-block mb-2" style="font-size:3rem;color:#696cff"></i>
            <p class="mb-1 fw-medium">Drag & drop or click to upload</p>
            <p class="text-muted small mb-3">MP4, MOV, AVI, MKV, WebM — Max 500MB</p>
            <input type="file" name="video_file" id="videoFileInput" class="d-none" accept="video/mp4,video/mov,video/avi,video/mkv,video/webm">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('videoFileInput').click()">
              <i class="bx bx-folder-open me-1"></i>Browse Files
            </button>
          </div>
          <div id="fileSelected" class="mt-2 d-none">
            <div class="d-flex align-items-center gap-2 p-3 rounded-3" style="background:#f0f0ff">
              <i class="bx bx-video text-primary fs-5"></i>
              <div class="flex-grow-1 min-w-0">
                <div class="fw-medium small" id="fileName">file.mp4</div>
                <div class="text-muted" style="font-size:.75rem" id="fileSize"></div>
              </div>
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger" onclick="clearFile()">
                <i class="bx bx-x"></i>
              </button>
            </div>
            {{-- Upload progress --}}
            <div class="progress mt-2 d-none" id="uploadProgress" style="height:6px;border-radius:10px">
              <div class="progress-bar bg-primary" id="uploadProgressBar" style="width:0%"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- Sidebar settings --}}
  <div class="col-12 col-xl-4">
    {{-- Thumbnail --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h6 class="fw-bold mb-0">Custom Thumbnail</h6>
        <small class="text-muted">Optional — auto-fetched for YouTube</small>
      </div>
      <div class="card-body p-4 pt-0">
        <div class="border rounded-3 p-2 mb-3 text-center" style="min-height:110px;background:#fafafa;position:relative">
          <img id="thumbPreview" src="" class="img-fluid rounded-2 d-none" style="max-height:100px;object-fit:cover">
          <div id="thumbPlaceholder" class="py-3">
            <i class="bx bx-image-alt d-block mb-1" style="font-size:2rem;color:#ccc"></i>
            <small class="text-muted">No thumbnail</small>
          </div>
        </div>
        <input type="file" name="thumbnail_file" id="thumbInput" class="form-control form-control-sm" accept="image/*">
      </div>
    </div>

    {{-- Settings --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h6 class="fw-bold mb-0">Video Settings</h6>
      </div>
      <div class="card-body p-4 pt-0">
        <div class="mb-3">
          <label class="form-label fw-semibold small">Duration (seconds)</label>
          <input type="number" name="duration_seconds" class="form-control" value="{{ old('duration_seconds',0) }}" min="0" placeholder="e.g. 600 = 10 min">
          <small class="text-muted">Leave 0 if unknown</small>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small">Order / Position</label>
          <input type="number" name="order" class="form-control" value="{{ old('order') }}" placeholder="Auto-assigned">
        </div>
        <div class="p-3 rounded-3 mb-2" style="background:#f0f0ff">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" name="is_preview" id="isPreview" value="1" {{ old('is_preview')?'checked':'' }}>
            <label class="form-check-label fw-semibold" for="isPreview">
              <i class="bx bx-lock-open text-success me-1"></i>Free Preview
            </label>
            <div class="text-muted" style="font-size:.78rem;margin-top:2px">Non-enrolled users can watch this</div>
          </div>
        </div>
        <div class="p-3 rounded-3" style="background:#fafafa">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" checked>
            <label class="form-check-label fw-semibold" for="isActive">Published</label>
            <div class="text-muted" style="font-size:.78rem;margin-top:2px">Make this video visible</div>
          </div>
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:12px">
      <i class="bx bx-save me-2"></i>Add Video
    </button>
    <a href="{{ route('admin.modules.videos.index',$module) }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:12px">Cancel</a>
  </div>
</div>
</form>
@endsection

@push('scripts')
<script>
const urlLabels = { youtube:'YouTube URL', vimeo:'Vimeo URL', external:'External Video URL', upload:'' };
const urlPlaceholders = { youtube:'https://youtube.com/watch?v=...', vimeo:'https://vimeo.com/...', external:'https://example.com/video.mp4', upload:'' };

function switchVideoType(type) {
  document.getElementById('urlField').style.display   = type === 'upload' ? 'none' : 'block';
  document.getElementById('uploadField').style.display = type === 'upload' ? 'block' : 'none';
  document.getElementById('videoPreviewBox').classList.add('d-none');
  if (type !== 'upload') {
    document.getElementById('urlLabel').textContent = urlLabels[type];
    document.getElementById('videoUrlInput').placeholder = urlPlaceholders[type];
  }
  // Style cards
  document.querySelectorAll('.video-type-card').forEach(c => {
    c.classList.remove('border-primary','bg-label-primary');
    c.style.borderColor = '';
  });
  const active = document.querySelector(`.video-type-radio[value="${type}"]`).closest('label').querySelector('.video-type-card');
  active.classList.add('border-primary','bg-label-primary');
}

// Radio change
document.querySelectorAll('.video-type-radio').forEach(r => {
  r.addEventListener('change', () => switchVideoType(r.value));
});
switchVideoType(document.querySelector('.video-type-radio:checked')?.value || 'youtube');

// Live URL preview
document.getElementById('videoUrlInput').addEventListener('blur', function() {
  const val = this.value.trim();
  let embedUrl = null;
  if (val.includes('youtube.com') || val.includes('youtu.be')) {
    const id = val.match(/(?:v=|youtu\.be\/)([^&?\/]{11})/)?.[1];
    if (id) embedUrl = `https://www.youtube.com/embed/${id}?rel=0`;
  } else if (val.includes('vimeo.com')) {
    const id = val.match(/vimeo\.com\/(?:video\/)?(\d+)/)?.[1];
    if (id) embedUrl = `https://player.vimeo.com/video/${id}`;
  } else if (val.startsWith('http') && document.querySelector('.video-type-radio[value="external"]:checked')) {
    embedUrl = val;
  }
  if (embedUrl) {
    document.getElementById('previewIframe').src = embedUrl;
    document.getElementById('videoPreviewBox').classList.remove('d-none');
  }
});

// File upload display
document.getElementById('videoFileInput').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  document.getElementById('fileName').textContent = file.name;
  document.getElementById('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
  document.getElementById('fileSelected').classList.remove('d-none');
});

function clearFile() {
  document.getElementById('videoFileInput').value = '';
  document.getElementById('fileSelected').classList.add('d-none');
}

// Thumbnail preview
document.getElementById('thumbInput').addEventListener('change', function() {
  const file = this.files[0]; if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('thumbPreview').src = e.target.result;
    document.getElementById('thumbPreview').classList.remove('d-none');
    document.getElementById('thumbPlaceholder').classList.add('d-none');
  };
  reader.readAsDataURL(file);
});

// Drag & drop
const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor='#696cff'; dropZone.style.background='#f0f0ff'; });
dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor='#d0d0d0'; dropZone.style.background='#fafafa'; });
dropZone.addEventListener('drop', e => {
  e.preventDefault();
  dropZone.style.borderColor='#d0d0d0'; dropZone.style.background='#fafafa';
  const file = e.dataTransfer.files[0];
  if (file && file.type.startsWith('video/')) {
    const dt = new DataTransfer(); dt.items.add(file);
    document.getElementById('videoFileInput').files = dt.files;
    document.getElementById('videoFileInput').dispatchEvent(new Event('change'));
  }
});
</script>
@endpush
