@extends('admin.layouts.app')
@section('title','Settings')
@section('breadcrumb')<li class="breadcrumb-item active">Settings</li>@endsection

@push('styles')
<style>
  .settings-tab-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
  #settingsTabs .nav-link { border-radius:10px; margin-right:6px; font-weight:600; color:#697a8d; border:none; padding:10px 16px; }
  #settingsTabs .nav-link.active { background:#696cff; color:#fff !important; }
  #settingsTabs .nav-link:hover:not(.active) { background:#f0f0ff; }
  .field-hint { font-size:.75rem; color:#8592a3; margin-top:3px; }
  .char-counter { font-size:.72rem; color:#aaa; text-align:right; }
</style>
@endpush

@section('content')
@php
  $val = fn($key, $default = '') => $settings[$key]->value ?? $default;
  $isChecked = fn($key, $defaultOn = true) => $settings[$key]->value ?? ($defaultOn ? '1' : '0');
@endphp
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
@csrf

<ul class="nav nav-tabs mb-4" id="settingsTabs">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general"><i class="bx bx-cog me-1"></i>General / CMS</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#seo"><i class="bx bx-search-alt me-1"></i>SEO</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#payment"><i class="bx bx-credit-card me-1"></i>Payment</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#social"><i class="bx bx-share-alt me-1"></i>Social</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#footer"><i class="bx bx-layout me-1"></i>Footer</a></li>
</ul>

<div class="tab-content">

  {{-- ── GENERAL / CMS ──────────────────────────────────────────── --}}
  <div class="tab-pane fade show active" id="general">
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Site Identity</h5><small class="text-muted">Shown across the navbar, footer, and browser tab</small></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-medium">Site Name</label><input type="text" name="site_name" class="form-control" value="{{ $val('site_name','Learnify') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium">Tagline</label><input type="text" name="site_tagline" class="form-control" value="{{ $val('site_tagline') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium">Contact Email</label><input type="email" name="site_email" class="form-control" value="{{ $val('site_email') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium">Phone</label><input type="text" name="site_phone" class="form-control" value="{{ $val('site_phone') }}"></div>
          <div class="col-12"><label class="form-label fw-medium">Address</label><input type="text" name="site_address" class="form-control" value="{{ $val('site_address') }}"></div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Logo</label>
            @if($val('logo'))<img src="{{ asset('uploads/settings/'.$val('logo')) }}" class="img-thumbnail mb-2 d-block" style="max-height:60px">@endif
            <input type="file" name="logo" class="form-control" accept="image/*">
            <div class="field-hint">Shown in the navbar instead of the default 🎓 icon + site name</div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Favicon</label>
            @if($val('favicon'))<img src="{{ asset('uploads/settings/'.$val('favicon')) }}" class="img-thumbnail mb-2 d-block" style="max-height:32px">@endif
            <input type="file" name="favicon" class="form-control" accept="image/*">
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Site Behavior</h5></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="form-check form-switch p-3 rounded-3" style="background:#f8f8ff">
              <input class="form-check-input" type="checkbox" name="allow_registration" id="allowReg" value="1" {{ $isChecked('allow_registration')=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium" for="allowReg">Allow new student registration</label>
              <div class="field-hint">Turn off to temporarily stop new sign-ups</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-check form-switch p-3 rounded-3" style="background:#f8f8ff">
              <input class="form-check-input" type="checkbox" name="show_instructor_page" id="showInstr" value="1" {{ $isChecked('show_instructor_page')=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium" for="showInstr">Show public Instructors page</label>
              <div class="field-hint">Hides the /instructors page from the navbar &amp; site if off</div>
            </div>
          </div>
          <div class="col-12">
            <div class="form-check form-switch p-3 rounded-3" style="background:#fff5f5">
              <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintMode" value="1" {{ $isChecked('maintenance_mode', false)=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium text-danger" for="maintMode">Maintenance Mode</label>
              <div class="field-hint">Shows a maintenance page to visitors (admins can still log in)</div>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label fw-medium">Maintenance Message</label>
            <textarea name="maintenance_message" class="form-control" rows="2" placeholder="We'll be back soon! We're performing scheduled maintenance.">{{ $val('maintenance_message') }}</textarea>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── SEO ─────────────────────────────────────────────────────── --}}
  <div class="tab-pane fade" id="seo">
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Search Engine Optimization</h5><small class="text-muted">Controls how your site appears on Google and when shared on social media</small></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-medium">Meta Title</label>
            <input type="text" name="seo_title" id="seoTitle" class="form-control" maxlength="70" value="{{ $val('seo_title') }}" placeholder="Learnify — Learn Without Limits">
            <div class="char-counter"><span id="seoTitleCount">0</span>/70 characters</div>
          </div>
          <div class="col-12">
            <label class="form-label fw-medium">Meta Description</label>
            <textarea name="seo_description" id="seoDesc" class="form-control" rows="3" maxlength="160" placeholder="Access 500+ expert-led courses online...">{{ $val('seo_description') }}</textarea>
            <div class="char-counter"><span id="seoDescCount">0</span>/160 characters</div>
          </div>
          <div class="col-12">
            <label class="form-label fw-medium">Meta Keywords</label>
            <input type="text" name="seo_keywords" class="form-control" value="{{ $val('seo_keywords') }}" placeholder="online courses, learn programming, lms bangladesh">
            <div class="field-hint">Comma-separated keywords</div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Google Analytics ID</label>
            <input type="text" name="google_analytics_id" class="form-control" value="{{ $val('google_analytics_id') }}" placeholder="G-XXXXXXXXXX">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Google Search Console Verification</label>
            <input type="text" name="google_search_console" class="form-control" value="{{ $val('google_search_console') }}" placeholder="verification meta content code">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Social Share Image (OG Image)</label>
            @if($val('og_image'))<img src="{{ asset('uploads/settings/'.$val('og_image')) }}" class="img-thumbnail mb-2 d-block" style="max-height:80px">@endif
            <input type="file" name="og_image" class="form-control" accept="image/*">
            <div class="field-hint">Shown when your site is shared on Facebook/Twitter (1200×630px recommended)</div>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check form-switch p-3 rounded-3 w-100" style="background:#f8f8ff">
              <input class="form-check-input" type="checkbox" name="seo_index" id="seoIndex" value="1" {{ $isChecked('seo_index')=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium" for="seoIndex">Allow search engines to index this site</label>
              <div class="field-hint">Turn off while building/testing to keep the site out of Google</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── PAYMENT ─────────────────────────────────────────────────── --}}
  <div class="tab-pane fade" id="payment">
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Currency</h5></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-medium">Currency Code</label><input type="text" name="currency" class="form-control" value="{{ $val('currency','BDT') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium">Currency Symbol</label><input type="text" name="currency_symbol" class="form-control" value="{{ $val('currency_symbol','৳') }}"></div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4 d-flex align-items-center gap-2">
        <div class="settings-tab-icon" style="background:#696cff18;color:#696cff"><i class="bx bxl-stripe"></i></div>
        <div><h5 class="fw-bold mb-0">Stripe (Card Payments)</h5></div>
      </div>
      <div class="card-body p-4">
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" name="stripe_enabled" id="stripeEnabled" value="1" {{ $isChecked('stripe_enabled')=='1'?'checked':'' }}>
          <label class="form-check-label fw-medium" for="stripeEnabled">Enable Stripe Payments</label>
        </div>
        <div class="alert alert-info d-flex align-items-start gap-2" style="border-radius:10px">
          <i class="bx bx-info-circle mt-1"></i>
          <div>
            For security, Stripe API keys are configured directly in the <code>.env</code> file
            (<code>STRIPE_KEY</code>, <code>STRIPE_SECRET</code>, <code>STRIPE_WEBHOOK_SECRET</code>) — not in this panel.
            @if(empty(config('services.stripe.key')) || str_contains(config('services.stripe.key'), 'your_'))
              <div class="mt-2 fw-semibold text-danger"><i class="bx bx-error-circle me-1"></i>No valid Stripe key detected — card payments are currently disabled site-wide, students will only see bKash/Nagad.</div>
            @else
              <div class="mt-2 fw-semibold text-success"><i class="bx bx-check-circle me-1"></i>A Stripe key is detected and active.</div>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4 d-flex align-items-center gap-2">
        <div class="settings-tab-icon" style="background:#f4145f18;color:#f4145f">🩷</div>
        <div><h5 class="fw-bold mb-0">bKash</h5></div>
      </div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="bkash_enabled" id="bkashEnabled" value="1" {{ $isChecked('bkash_enabled')=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium" for="bkashEnabled">Enable bKash (manual verification)</label>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">bKash Number Shown to Students</label>
            <input type="text" name="bkash_number" class="form-control" value="{{ $val('bkash_number') }}" placeholder="01XXXXXXXXX">
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4 d-flex align-items-center gap-2">
        <div class="settings-tab-icon" style="background:#f7941d18;color:#f7941d">🟠</div>
        <div><h5 class="fw-bold mb-0">Nagad</h5></div>
      </div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="nagad_enabled" id="nagadEnabled" value="1" {{ $isChecked('nagad_enabled')=='1'?'checked':'' }}>
              <label class="form-check-label fw-medium" for="nagadEnabled">Enable Nagad (manual verification)</label>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Nagad Number Shown to Students</label>
            <input type="text" name="nagad_number" class="form-control" value="{{ $val('nagad_number') }}" placeholder="01XXXXXXXXX">
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── SOCIAL ──────────────────────────────────────────────────── --}}
  <div class="tab-pane fade" id="social">
    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Social Media Links</h5><small class="text-muted">Shown in the site footer</small></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-medium"><i class="bx bxl-facebook-circle text-primary me-1"></i>Facebook URL</label><input type="url" name="facebook_url" class="form-control" value="{{ $val('facebook_url') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium"><i class="bx bxl-twitter text-info me-1"></i>Twitter / X URL</label><input type="url" name="twitter_url" class="form-control" value="{{ $val('twitter_url') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium"><i class="bx bxl-youtube text-danger me-1"></i>YouTube URL</label><input type="url" name="youtube_url" class="form-control" value="{{ $val('youtube_url') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium"><i class="bx bxl-linkedin text-primary me-1"></i>LinkedIn URL</label><input type="url" name="linkedin_url" class="form-control" value="{{ $val('linkedin_url') }}"></div>
          <div class="col-md-6"><label class="form-label fw-medium"><i class="bx bxl-instagram text-danger me-1"></i>Instagram URL</label><input type="url" name="instagram_url" class="form-control" value="{{ $val('instagram_url') }}"></div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── FOOTER ──────────────────────────────────────────────────── --}}
  <div class="tab-pane fade" id="footer">
    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Footer Text</h5></div>
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-medium">Footer Tagline</label>
            <textarea name="footer_tagline" class="form-control" rows="2">{{ $val('footer_tagline') }}</textarea>
          </div>
          <div class="col-12">
            <div class="alert alert-info d-flex align-items-start gap-2" style="border-radius:10px">
              <i class="bx bx-info-circle mt-1"></i>
              <div>To manage footer link columns (Quick Links, Categories, Support, etc.) go to
                <a href="{{ route('admin.footer-sections.index') }}" class="fw-semibold">Footer Manager</a> in the sidebar.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="mt-4">
  <button type="submit" class="btn btn-primary px-5 py-3 fw-bold" style="border-radius:12px"><i class="bx bx-save me-2"></i>Save All Settings</button>
</div>
</form>
@endsection

@push('scripts')
<script>
function wireCharCounter(inputId, counterId) {
  const input = document.getElementById(inputId);
  const counter = document.getElementById(counterId);
  if (!input || !counter) return;
  const update = () => counter.textContent = input.value.length;
  input.addEventListener('input', update);
  update();
}
wireCharCounter('seoTitle', 'seoTitleCount');
wireCharCounter('seoDesc', 'seoDescCount');
</script>
@endpush
