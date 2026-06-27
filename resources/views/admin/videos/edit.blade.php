@extends('admin.layouts.app')
@section('title','Edit Video')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}" class="text-muted">Courses</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.courses.modules.index',$course) }}" class="text-muted">{{ Str::limit($course->title,25) }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('admin.modules.videos.index',$module) }}" class="text-muted">{{ $module->title }}</a></li>
  <li class="breadcrumb-item active">Edit Video</li>
@endsection

@section('content')
<form action="{{ route('admin.videos.update',$video) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h5 class="fw-bold mb-0">Edit Video</h5>
        <small class="text-muted">{{ $course->title }} → {{ $module->title }}</small>
      </div>
      <div class="card-body p-4">
        <div class="mb-4">
          <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" value="{{ old('title',$video->title) }}" required>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="2">{{ old('description',$video->description) }}</textarea>
        </div>

        {{-- Video Type --}}
        <div class="mb-4">
          <label class="form-label fw-semibold">Video Source <span class="text-danger">*</span></label>
          <div class="row g-3">
            @foreach(['youtube'=>['YouTube','bxl-youtube','#ff0000'],'vimeo'=>['Vimeo','bxl-vimeo','#1ab7ea'],'upload'=>['Upload File','bx-cloud-upload','#696cff'],'external'=>['External URL','bx-link','#ffab00']] as $val=>$meta)
            <div class="col-6 col-md-3">
              <label class="d-block" style="cursor:pointer">
                <input type="radio" name="video_type" value="{{ $val }}" class="d-none video-type-radio" {{ old('video_type',$video->video_type)===$val?'checked':'' }}>
                <div class="video-type-card text-center p-3 rounded-3 border {{ old('video_type',$video->video_type)===$val?'border-primary bg-label-primary':'' }}" style="transition:all .2s">
                  <i class="bx {{ $meta[1] }} d-block mb-1" style="font-size:1.8rem;color:{{ $meta[2] }}"></i>
                  <div class="fw-semibold small">{{ $meta[0] }}</div>
                </div>
              </label>
            </div>
            @endforeach
          </div>
        </div>

        {{-- URL Field --}}
        <div id="urlField" class="mb-4" style="{{ $video->video_type==='upload'?'display:none':'' }}">
          <label class="form-label fw-semibold" id="urlLabel">Video URL</label>
          @php
            $currentUrl = $video->video_url ?? ($video->youtube_id ? 'https://youtube.com/watch?v='.$video->youtube_id : ($video->vimeo_id ? 'https://vimeo.com/'.$video->vimeo_id : ''));
          @endphp
          <input type="text" name="video_url" id="videoUrlInput" class="form-control" value="{{ old('video_url',$currentUrl) }}">

          {{-- Current Preview --}}
          @if($video->embed_url)
          <div class="mt-3" id="videoPreviewBox">
            <label class="form-label fw-semibold small text-muted">Current Preview</label>
            <div class="ratio ratio-16x9" style="border-radius:12px;overflow:hidden;max-height:240px">
              <iframe src="{{ $video->embed_url }}" allowfullscreen style="border:none"></iframe>
            </div>
          </div>
          @else
          <div id="videoPreviewBox" class="d-none mt-3">
            <div class="ratio ratio-16x9" style="border-radius:12px;overflow:hidden;max-height:240px">
              <iframe id="previewIframe" src="" allowfullscreen style="border:none"></iframe>
            </div>
          </div>
          @endif
        </div>

        {{-- Upload Field --}}
        <div id="uploadField" class="mb-4" style="{{ $video->video_type!=='upload'?'display:none':'' }}">
          @if($video->video_path)
            <div class="alert alert-info d-flex align-items-center gap-2 mb-3" style="border-radius:10px">
              <i class="bx bx-video fs-5"></i>
              <div>
                <div class="fw-semibold small">Current file:</div>
                <div class="text-muted small">{{ basename($video->video_path) }}</div>
              </div>
              <a href="{{ asset('uploads/videos/'.$video->video_path) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-auto" style="border-radius:8px">
                <i class="bx bx-play me-1"></i>Play
              </a>
            </div>
          @endif
          <label class="form-label fw-semibold">Replace Video File</label>
          <div class="border rounded-3 p-4 text-center" style="border-style:dashed;background:#fafafa">
            <i class="bx bx-cloud-upload d-block mb-2" style="font-size:2.5rem;color:#696cff"></i>
            <p class="text-muted small mb-2">MP4, MOV, AVI, MKV — Max 500MB</p>
            <input type="file" name="video_file" id="videoFileInput" class="d-none" accept="video/*">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('videoFileInput').click()">Browse</button>
          </div>
          <div id="fileSelected" class="mt-2 d-none">
            <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f0f0ff">
              <i class="bx bx-video text-primary"></i>
              <span class="small fw-medium" id="fileName"></span>
              <span class="text-muted small ms-1" id="fileSize"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    {{-- Thumbnail --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h6 class="fw-bold mb-0">Thumbnail</h6>
      </div>
      <div class="card-body p-4 pt-0">
        <img id="thumbPreview" src="{{ $video->thumbnail_url }}" class="img-fluid rounded-3 mb-3 w-100" style="max-height:120px;object-fit:cover">
        <input type="file" name="thumbnail_file" id="thumbInput" class="form-control form-control-sm" accept="image/*">
      </div>
    </div>

    {{-- Settings --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h6 class="fw-bold mb-0">Settings</h6>
      </div>
      <div class="card-body p-4 pt-0">
        <div class="mb-3">
          <label class="form-label fw-semibold small">Duration (seconds)</label>
          <input type="number" name="duration_seconds" class="form-control" value="{{ old('duration_seconds',$video->duration_seconds) }}" min="0">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small">Order</label>
          <input type="number" name="order" class="form-control" value="{{ old('order',$video->order) }}">
        </div>
        <div class="p-3 rounded-3 mb-2" style="background:#f0f0ff">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" name="is_preview" id="isPreview" value="1" {{ $video->is_preview?'checked':'' }}>
            <label class="form-check-label fw-semibold" for="isPreview">
              <i class="bx bx-lock-open text-success me-1"></i>Free Preview
            </label>
            <div class="text-muted" style="font-size:.78rem">Non-enrolled users can watch</div>
          </div>
        </div>
        <div class="p-3 rounded-3" style="background:#fafafa">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ $video->is_active?'checked':'' }}>
            <label class="form-check-label fw-semibold" for="isActive">Published</label>
          </div>
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:12px">
      <i class="bx bx-save me-2"></i>Save Changes
    </button>
    <a href="{{ route('admin.modules.videos.index',$module) }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:12px">Cancel</a>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.video-type-radio').forEach(r => {
  r.addEventListener('change', function() {
    const type = this.value;
    document.getElementById('urlField').style.display   = type==='upload'?'none':'block';
    document.getElementById('uploadField').style.display= type==='upload'?'block':'none';
    document.querySelectorAll('.video-type-card').forEach(c=>{ c.classList.remove('border-primary','bg-label-primary'); });
    this.closest('label').querySelector('.video-type-card').classList.add('border-primary','bg-label-primary');
  });
});
document.getElementById('videoUrlInput').addEventListener('blur', function(){
  const val=this.value.trim(); let embedUrl=null;
  if(val.includes('youtube.com')||val.includes('youtu.be')){ const id=val.match(/(?:v=|youtu\.be\/)([^&?\/]{11})/)?.[1]; if(id) embedUrl=`https://www.youtube.com/embed/${id}?rel=0`; }
  else if(val.includes('vimeo.com')){ const id=val.match(/vimeo\.com\/(?:video\/)?(\d+)/)?.[1]; if(id) embedUrl=`https://player.vimeo.com/video/${id}`; }
  if(embedUrl){ const pbox=document.getElementById('videoPreviewBox'); const iframe=document.getElementById('previewIframe'); if(iframe) iframe.src=embedUrl; pbox.classList.remove('d-none'); }
});
document.getElementById('videoFileInput').addEventListener('change', function(){
  const f=this.files[0]; if(!f) return;
  document.getElementById('fileName').textContent=f.name;
  document.getElementById('fileSize').textContent=(f.size/1024/1024).toFixed(1)+' MB';
  document.getElementById('fileSelected').classList.remove('d-none');
});
document.getElementById('thumbInput').addEventListener('change', function(){
  const r=new FileReader(); r.onload=e=>{ document.getElementById('thumbPreview').src=e.target.result; }; r.readAsDataURL(this.files[0]);
});
</script>
@endpush
