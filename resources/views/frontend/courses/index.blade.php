@extends('frontend.layouts.app')
@section('title', isset($category) ? $category->name . ' Courses' : 'All Courses')

@push('styles')
<style>
  .filter-card { background:#fff; border:1px solid var(--line); border-radius:14px; }
  .filter-label { font-family:var(--font-mono); font-size:.7rem; font-weight:600; color:var(--ink-soft); letter-spacing:.06em; text-transform:uppercase; }
  .form-check-input:checked { background-color:var(--terracotta); border-color:var(--terracotta); }
  .form-check-label { color:var(--ink-soft); cursor:pointer; }
  .toolbar { background:#fff; border:1px solid var(--line); border-radius:12px; }
</style>
@endpush

@section('content')
<div class="page-hero">
  <div class="container-xl">
    <div class="eyebrow mb-2"><span class="ln"></span>Catalogue</div>
    <h1 class="font-display fw-normal mb-2" style="font-size:2.1rem;font-weight:600">{{ isset($category) ? $category->name : 'All courses' }}</h1>
    <p class="text-soft mb-0">{{ $courses->total() }} courses available</p>
  </div>
</div>

<div class="container-xl py-5">
  <div class="row g-4">

    {{-- Sidebar filters --}}
    <div class="col-lg-3">
      <div class="filter-card" style="position:sticky;top:90px">
        <div class="p-4">
          <h6 class="fw-semibold text-ink mb-3">Filter courses</h6>
          <form method="GET" id="filterForm">
            <input type="hidden" name="sort" value="{{ request('sort') }}">

            <div class="mb-4">
              <label class="filter-label d-block mb-2">Category</label>
              @foreach($categories as $cat)
                <div class="form-check py-1">
                  <input class="form-check-input" type="radio" name="category" value="{{ $cat->slug }}" id="cat_{{ $cat->id }}"
                    {{ request('category')==$cat->slug ? 'checked' : '' }} onchange="this.form.submit()">
                  <label class="form-check-label small d-flex justify-content-between" for="cat_{{ $cat->id }}">
                    {{ $cat->name }}
                    <span class="badge" style="background:var(--paper-dim);color:var(--ink-soft);font-weight:500">{{ $cat->courses_count }}</span>
                  </label>
                </div>
              @endforeach
            </div>

            <div class="mb-4">
              <label class="filter-label d-block mb-2">Level</label>
              @foreach(['beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced','all_levels'=>'All levels'] as $val=>$lbl)
                <div class="form-check py-1">
                  <input class="form-check-input" type="radio" name="level" value="{{ $val }}" id="lvl_{{ $val }}"
                    {{ request('level')==$val ? 'checked' : '' }} onchange="this.form.submit()">
                  <label class="form-check-label small" for="lvl_{{ $val }}">{{ $lbl }}</label>
                </div>
              @endforeach
            </div>

            <div class="mb-4">
              <label class="filter-label d-block mb-2">Price</label>
              @foreach(['free'=>'Free','paid'=>'Paid'] as $val=>$lbl)
                <div class="form-check py-1">
                  <input class="form-check-input" type="radio" name="price" value="{{ $val }}" id="price_{{ $val }}"
                    {{ request('price')==$val ? 'checked' : '' }} onchange="this.form.submit()">
                  <label class="form-check-label small" for="price_{{ $val }}">{{ $lbl }}</label>
                </div>
              @endforeach
            </div>

            @if(request()->hasAny(['category','level','price','search']))
              <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                <i class="bx bx-x me-1"></i>Clear filters
              </a>
            @endif
          </form>
        </div>
      </div>
    </div>

    {{-- Courses grid --}}
    <div class="col-lg-9">
      <div class="toolbar d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4 p-3">
        <form method="GET" class="d-flex gap-2 flex-grow-1" style="max-width:300px">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search in courses...">
          <input type="hidden" name="category" value="{{ request('category') }}">
          <input type="hidden" name="level" value="{{ request('level') }}">
          <input type="hidden" name="price" value="{{ request('price') }}">
          <button class="btn btn-primary btn-sm"><i class="bx bx-search"></i></button>
        </form>
        <div class="d-flex align-items-center gap-2">
          <span class="text-soft small">Sort:</span>
          <select class="form-select form-select-sm" style="width:auto" onchange="window.location.href=this.value">
            @foreach(['newest'=>'Newest','popular'=>'Most popular','rating'=>'Highest rated','price_low'=>'Price: low to high','price_high'=>'Price: high to low'] as $val=>$lbl)
              <option value="{{ request()->fullUrlWithQuery(['sort'=>$val]) }}" {{ request('sort',$val=='newest'?'newest':'')=='newest'&&$val=='newest'?'selected':(request('sort')==$val?'selected':'') }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
      </div>

      @if($courses->count())
        <div class="row g-4">
          @foreach($courses as $course)
            @include('frontend.partials.course-card', compact('course'))
          @endforeach
        </div>
        <div class="mt-5 d-flex justify-content-center">
          {{ $courses->withQueryString()->links() }}
        </div>
      @else
        <div class="text-center py-5">
          <div style="font-size:3rem;color:var(--line)"><i class="bx bx-search-alt"></i></div>
          <h4 class="font-display fw-normal mt-3" style="font-weight:600">No courses found</h4>
          <p class="text-soft">Try adjusting your filters or search term.</p>
          <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse all courses</a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
// Wishlist toggle (kept from original — targets .wishlist-btn if present on this page)
document.querySelectorAll('.wishlist-btn').forEach(btn=>{
  btn.addEventListener('click', function(e){
    e.preventDefault();
    const courseId = this.dataset.courseId;
    fetch(`/wishlist/${courseId}/toggle`, {method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}})
      .then(r=>r.json()).then(data=>{
        const icon = this.querySelector('i');
        if(data.status==='added'){ icon.className='bx bxs-heart text-danger'; }
        else { icon.className='bx bx-heart text-secondary'; }
      });
  });
});
</script>

@endpush
