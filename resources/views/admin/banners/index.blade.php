@extends('admin.layouts.app')
@section('title','Banners')
@section('breadcrumb')<li class="breadcrumb-item active">Banners</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Banner Manager</h4>
  <a href="{{ route('admin.banners.create') }}" class="btn btn-primary"><i class="bx bx-plus me-1"></i>New Banner</a>
</div>
@php $types = ['hero'=>'Hero Banner','side'=>'Side Banner','promo_1'=>'Promo Banner 1','promo_2'=>'Promo Banner 2']; @endphp
@foreach($types as $type => $label)
  @php $typeBanners = $banners->where('type',$type); @endphp
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">{{ $label }}</h5>
        <small class="text-muted">{{ $typeBanners->count() }} banner(s)</small>
      </div>
      <span class="badge bg-label-primary">{{ strtoupper($type) }}</span>
    </div>
    <div class="card-body pt-0">
      @forelse($typeBanners as $banner)
        <div class="card border mb-3">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-3">
                @if($banner->image)
                  <img src="{{ $banner->image_url }}" class="img-fluid rounded" style="max-height:100px;object-fit:cover;width:100%">
                @else
                  <div class="rounded d-flex align-items-center justify-content-center" style="height:100px;background:{{ $banner->background_color ?? '#f5f5f5' }}">
                    <span style="color:{{ $banner->text_color }};font-weight:600">{{ $banner->title }}</span>
                  </div>
                @endif
              </div>
              <div class="col-md-6">
                <h6 class="fw-bold mb-1">{{ $banner->title }}</h6>
                @if($banner->subtitle)<p class="text-muted small mb-1">{{ $banner->subtitle }}</p>@endif
                @if($banner->button_text)<span class="badge" style="background:{{ $banner->button_color }}">{{ $banner->button_text }} → {{ $banner->button_link }}</span>@endif
              </div>
              <div class="col-md-3 text-end">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                  <form action="{{ route('admin.banners.toggle',$banner) }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-sm btn-{{ $banner->is_active?'success':'secondary' }}">{{ $banner->is_active?'Active':'Inactive' }}</button>
                  </form>
                  <a href="{{ route('admin.banners.edit',$banner) }}" class="btn btn-sm btn-icon btn-outline-primary"><i class="bx bx-edit"></i></a>
                  <form action="{{ route('admin.banners.destroy',$banner) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                    <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete><i class="bx bx-trash"></i></button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        <p class="text-muted text-center py-3"><i class="bx bx-image-alt me-2"></i>No {{ $label }} yet. <a href="{{ route('admin.banners.create') }}">Create one</a></p>
      @endforelse
    </div>
  </div>
@endforeach
@endsection
