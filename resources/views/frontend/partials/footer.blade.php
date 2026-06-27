@php
  $footerSections = \App\Models\FooterSection::active()->with('links')->get();
  $settings = \App\Models\Setting::all()->keyBy('key');
@endphp
<footer class="lfooter">
  <div class="container-xl">
    <div class="row g-4 mb-5">

      {{-- Brand column --}}
      <div class="col-lg-4">
        <div class="f-brand">{{ $settings['site_name']->value ?? 'Learnify' }}<span class="dot">.</span></div>
        <p class="mb-4" style="font-size:.9rem;line-height:1.75;max-width:300px">{{ $settings['footer_tagline']->value ?? 'The best platform to learn new skills online.' }}</p>
        <div class="d-flex gap-2">
          @if(!empty($settings['facebook_url']->value))
            <a href="{{ $settings['facebook_url']->value }}" class="f-soc" target="_blank" rel="noopener"><i class="bx bxl-facebook"></i></a>
          @endif
          @if(!empty($settings['twitter_url']->value))
            <a href="{{ $settings['twitter_url']->value }}" class="f-soc" target="_blank" rel="noopener"><i class="bx bxl-twitter"></i></a>
          @endif
          @if(!empty($settings['youtube_url']->value))
            <a href="{{ $settings['youtube_url']->value }}" class="f-soc" target="_blank" rel="noopener"><i class="bx bxl-youtube"></i></a>
          @endif
          @if(!empty($settings['linkedin_url']->value))
            <a href="{{ $settings['linkedin_url']->value }}" class="f-soc" target="_blank" rel="noopener"><i class="bx bxl-linkedin"></i></a>
          @endif
        </div>
      </div>

      {{-- Dynamic footer sections --}}
      @foreach($footerSections as $section)
        <div class="col-6 col-lg-2">
          <h6 class="text-white fw-semibold mb-3" style="font-size:.82rem;letter-spacing:.03em;text-transform:uppercase;opacity:.85">{{ $section->title }}</h6>
          @foreach($section->links as $link)
            <a href="{{ $link->url }}" class="f-lk" @if($link->open_new_tab) target="_blank" rel="noopener" @endif>{{ $link->label }}</a>
          @endforeach
        </div>
      @endforeach

      {{-- Newsletter --}}
      <div class="col-lg-3">
        <h6 class="text-white fw-semibold mb-3" style="font-size:.82rem;letter-spacing:.03em;text-transform:uppercase;opacity:.85">Stay Updated</h6>
        <p style="font-size:.85rem;line-height:1.6">Get the latest courses and offers delivered to your inbox.</p>
        <form class="d-flex gap-2">
          <input type="email" class="form-control form-control-sm" placeholder="Your email"
            style="border-radius:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);color:#fff;">
          <button type="submit" class="btn btn-primary btn-sm flex-shrink-0">Go</button>
        </form>
      </div>
    </div>

    <hr style="border-color:rgba(255,255,255,.1)">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-2" style="font-size:.8rem;color:#8487A3">
      <span>© {{ date('Y') }} {{ $settings['site_name']->value ?? 'Learnify' }}. All rights reserved.</span>
      <span>Made with <span style="color:var(--terracotta)">♥</span> in Bangladesh</span>
    </div>
  </div>
</footer>
