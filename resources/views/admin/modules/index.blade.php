@extends('admin.layouts.app')
@section('title','Course Content')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}" class="text-muted">Courses</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.courses.edit',$course) }}" class="text-muted">{{ Str::limit($course->title,30) }}</a></li>
<li class="breadcrumb-item active">Content Structure</li>
@endsection

@push('styles')
<style>
  .tree-wrap { background:#fafafa; border-radius:14px; padding:20px; }
  .course-node { background:#1a1c2e; color:#fff; border-radius:14px; padding:18px 22px; margin-bottom:18px; display:flex; align-items:center; gap:14px; }
  .course-node img { width:56px; height:42px; object-fit:cover; border-radius:8px; flex-shrink:0; }
  .module-node { background:#fff; border:2px solid #e8e8f0; border-radius:12px; margin-bottom:14px; margin-left:24px; position:relative; }
  .module-node::before { content:''; position:absolute; left:-24px; top:24px; width:18px; height:2px; background:#d0d0e0; }
  .module-head { padding:14px 18px; display:flex; align-items:center; gap:12px; cursor:pointer; border-radius:10px 10px 0 0; transition:background .15s; }
  .module-head:hover { background:#f8f8ff; }
  .module-num { width:32px; height:32px; border-radius:9px; background:#696cff18; color:#696cff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; flex-shrink:0; }
  .video-list { border-top:1px dashed #e8e8f0; padding:10px 18px 14px; display:none; }
  .video-list.open { display:block; }
  .video-row { display:flex; align-items:center; gap:12px; padding:9px 12px; border-radius:8px; margin-left:20px; position:relative; transition:background .15s; }
  .video-row::before { content:''; position:absolute; left:-16px; top:18px; width:14px; height:2px; background:#e0e0ea; }
  .video-row:hover { background:#f8f8ff; }
  .video-thumb { width:54px; height:36px; border-radius:6px; object-fit:cover; flex-shrink:0; background:#1a1c2e; }
  .add-video-row { margin-left:20px; padding:8px 12px; }
  .module-arrow-icon { transition:transform .2s; color:#aaa; }
  .module-head.expanded .module-arrow-icon { transform:rotate(90deg); color:#696cff; }
  .stat-pill { background:#f0f0ff; color:#696cff; border-radius:20px; padding:3px 10px; font-size:.72rem; font-weight:700; }
</style>
@endpush

@section('content')

{{-- Course node (root of the tree) --}}
<div class="course-node">
  <img src="{{ $course->thumbnail_url }}" alt="">
  <div class="flex-grow-1">
    <div class="fw-bold" style="font-size:1.05rem">{{ $course->title }}</div>
    <div style="font-size:.78rem;color:#8592a3">
      <i class="bx bx-category me-1"></i>{{ $course->category->name ?? '—' }}
      &nbsp;·&nbsp; <i class="bx bx-list-ul me-1"></i>{{ $modules->count() }} modules
      &nbsp;·&nbsp; <i class="bx bx-video me-1"></i>{{ $modules->sum('videos_count') }} videos
    </div>
  </div>
  <a href="{{ route('admin.courses.modules.create',$course) }}" class="btn btn-primary btn-sm" style="border-radius:8px">
    <i class="bx bx-plus me-1"></i>Add Module
  </a>
</div>

<p class="text-muted small mb-3" style="margin-left:4px">
  <i class="bx bx-info-circle me-1"></i>
  This course is organized as <strong>Modules → Videos</strong>. Click a module to expand and manage its videos.
</p>

<div id="sortableModules">
@forelse($modules as $module)
  <div class="module-node module-item" data-id="{{ $module->id }}">
    <div class="module-head" onclick="toggleModuleTree({{ $module->id }}, this)">
      <i class="bx bx-chevron-right module-arrow-icon" style="font-size:1.1rem"></i>
      <div class="module-num">{{ $loop->iteration }}</div>
      <div class="flex-grow-1 min-w-0">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <span class="fw-semibold">{{ $module->title }}</span>
          <span class="stat-pill"><i class="bx bx-video me-1"></i>{{ $module->videos_count }} videos</span>
          @if(!$module->is_active)<span class="badge bg-secondary" style="border-radius:20px">Hidden</span>@endif
        </div>
        @if($module->description)
          <div class="text-muted" style="font-size:.78rem;margin-top:2px">{{ Str::limit($module->description,90) }}</div>
        @endif
      </div>
      <div class="d-flex gap-1 flex-shrink-0" onclick="event.stopPropagation()">
        <a href="{{ route('admin.modules.videos.create',$module) }}" class="btn btn-sm btn-outline-success" style="border-radius:8px" title="Add Video">
          <i class="bx bx-plus"></i><i class="bx bx-video"></i>
        </a>
        <a href="{{ route('admin.modules.edit',$module) }}" class="btn btn-sm btn-icon btn-outline-primary" style="border-radius:8px" title="Edit Module"><i class="bx bx-edit"></i></a>
        <form action="{{ route('admin.modules.destroy',$module) }}" method="POST">@csrf @method('DELETE')
          <button type="button" class="btn btn-sm btn-icon btn-outline-danger" style="border-radius:8px" data-confirm-delete title="Delete Module"><i class="bx bx-trash"></i></button>
        </form>
      </div>
    </div>

    <div class="video-list" id="videoTree-{{ $module->id }}">
      @forelse($module->videos as $video)
        @php $typeColors=['youtube'=>['#ff0000','bxl-youtube'],'vimeo'=>['#1ab7ea','bxl-vimeo'],'upload'=>['#696cff','bx-cloud-upload'],'external'=>['#ffab00','bx-link']]; $tc=$typeColors[$video->video_type]??['#888','bx-video']; @endphp
        <div class="video-row">
          <i class="bx bx-right-top-arrow-circle" style="color:#d0d0e0;font-size:.9rem;flex-shrink:0"></i>
          <img src="{{ $video->thumbnail_url }}" class="video-thumb" alt="">
          <div class="flex-grow-1 min-w-0">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span style="font-size:.85rem;font-weight:500">{{ $video->title }}</span>
              <span class="badge" style="background:{{ $tc[0] }}18;color:{{ $tc[0] }};border-radius:20px;font-size:.66rem"><i class="bx {{ $tc[1] }} me-1"></i>{{ ucfirst($video->video_type) }}</span>
              @if($video->is_preview)<span class="badge" style="background:#e6f9ec;color:#71dd37;border-radius:20px;font-size:.66rem"><i class="bx bx-lock-open me-1"></i>Preview</span>@endif
              @if(!$video->is_active)<span class="badge bg-secondary" style="border-radius:20px;font-size:.66rem">Hidden</span>@endif
            </div>
            <div class="text-muted" style="font-size:.72rem">{{ $video->formatted_duration }}</div>
          </div>
          <div class="d-flex gap-1 flex-shrink-0">
            @if($video->embed_url)
            <button type="button" class="btn btn-sm btn-icon btn-outline-info" style="border-radius:8px"
              onclick="previewVideoTree('{{ $video->embed_url }}','{{ $video->video_type }}','{{ $video->title }}')" title="Preview"><i class="bx bx-play"></i></button>
            @endif
            <a href="{{ route('admin.videos.edit',$video) }}" class="btn btn-sm btn-icon btn-outline-primary" style="border-radius:8px" title="Edit"><i class="bx bx-edit"></i></a>
            <form action="{{ route('admin.videos.destroy',$video) }}" method="POST">@csrf @method('DELETE')
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger" style="border-radius:8px" data-confirm-delete title="Delete"><i class="bx bx-trash"></i></button>
            </form>
          </div>
        </div>
      @empty
        <div class="text-muted text-center py-3" style="font-size:.85rem">No videos in this module yet.</div>
      @endforelse
      <div class="add-video-row">
        <a href="{{ route('admin.modules.videos.create',$module) }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px">
          <i class="bx bx-plus me-1"></i>Add Video to this Module
        </a>
      </div>
    </div>
  </div>
@empty
  <div class="text-center py-5 text-muted">
    <i class="bx bx-list-ul d-block mb-2" style="font-size:2.5rem;color:#ddd"></i>
    <p>No modules yet. Add your first module to start building this course.</p>
    <a href="{{ route('admin.courses.modules.create',$course) }}" class="btn btn-primary" style="border-radius:8px"><i class="bx bx-plus me-1"></i>Add First Module</a>
  </div>
@endforelse
</div>

{{-- Preview Modal --}}
<div class="modal fade" id="treePreviewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius:16px;overflow:hidden">
      <div class="modal-header border-0" style="background:#1a1c2e">
        <h6 class="modal-title text-white fw-bold" id="treePreviewTitle">Preview</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopTreePreview()"></button>
      </div>
      <div class="modal-body p-0" style="background:#000">
        <div class="ratio ratio-16x9">
          <iframe id="treePreviewFrame" src="" allowfullscreen style="border:none;display:block"></iframe>
          <video id="treePreviewVid" controls style="width:100%;display:none;background:#000"><source id="treePreviewSrc"></video>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function toggleModuleTree(id, headEl) {
  var panel = document.getElementById('videoTree-' + id);
  var isOpen = panel.classList.contains('open');
  panel.classList.toggle('open', !isOpen);
  headEl.classList.toggle('expanded', !isOpen);
}

// Auto-expand the first module so admins immediately see the structure
document.addEventListener('DOMContentLoaded', function () {
  var firstHead = document.querySelector('.module-head');
  if (firstHead) toggleModuleTree(firstHead.closest('.module-node').dataset.id, firstHead);
});

function previewVideoTree(url, type, title) {
  document.getElementById('treePreviewTitle').textContent = title;
  var frame = document.getElementById('treePreviewFrame');
  var vid   = document.getElementById('treePreviewVid');
  var src   = document.getElementById('treePreviewSrc');
  if (type === 'upload') {
    frame.style.display = 'none'; vid.style.display = 'block';
    src.src = url; vid.load();
  } else {
    vid.style.display = 'none'; frame.style.display = 'block';
    frame.src = url + (url.includes('?') ? '&' : '?') + 'autoplay=1';
  }
  new bootstrap.Modal(document.getElementById('treePreviewModal')).show();
}
function stopTreePreview() {
  document.getElementById('treePreviewFrame').src = '';
  var vid = document.getElementById('treePreviewVid');
  vid.pause(); document.getElementById('treePreviewSrc').src = '';
}
</script>
@endpush
