@extends('layouts.apppage')
@section('content')
<div class="sticky-scroll-container">
  @php
    $stackIndex = $sections->count();
    $totalBanners = $sections->count() + 2 + ($blog ? 1 : 0);
  @endphp

  @foreach($sections as $section)
    <div class="flex items-center parallax js-parallax-banner {{ $loop->first ? 'parallax-first' : '' }}"
      data-banner-index="{{ $loop->iteration }}"
      style="{{ \App\Support\Media::backgroundStyle($section->img1) }} z-index: {{ $loop->index + 1 }};">
      @if (\App\Support\Media::isVideo($section->img1))
      <video class="parallax-video" src="{{ \App\Support\Media::url($section->img1) }}" autoplay muted loop playsinline preload="auto" disablepictureinpicture></video>
      @endif
      <div class="parallax-inner text-white " style="z-index: 100">
        <div class="text-white text-[15px] font-semibold leading-normal ">
          {!! $section->content1 !!}
        </div>
        <div class="text-white text-[116px] max-[1200px]:text-[52px] max-[750px]:pb-4 font-normal leading-normal">
          {{ $section->title1 }}
        </div>
        <div class="flex gap-[24px] max-[1200px]:gap-[12px]">
          <a href="{{ $section->content2 ?: '/productos' }}" class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" style="background-color: #00000078; border-radius: 20px;">Ver familia</a>
          <a href="{{ $section->content3 ?: '/proyectos' }}" class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" style="background-color: #00000078; border-radius: 20px;">Ver proyectos</a>
        </div>
      </div>
    </div>
  @endforeach

  <div class="flex items-center parallax js-parallax-banner"
    data-banner-index="{{ $stackIndex + 1 }}"
    style="{{ \App\Support\Media::backgroundStyle($seccion4->img1) }} z-index: {{ $stackIndex + 1 }};">
      @if (\App\Support\Media::isVideo($seccion4->img1))
      <video class="parallax-video" src="{{ \App\Support\Media::url($seccion4->img1) }}" autoplay muted loop playsinline preload="auto" disablepictureinpicture></video>
      @endif
    <div class="parallax-inner text-white" style="z-index: 100">
      <div class="text-white text-[15px] font-semibold leading-normal">
        {!! $seccion4->content1 !!}
      </div>
      <div class="text-white text-[116px] max-[750px]:pb-4 max-[1200px]:text-[52px] font-normal leading-normal">
        {{ $seccion4->title1 }}
      </div>
      <div class="flex gap-[24px] max-[1200px]:gap-[12px]">
        <a href="/inspiracion" class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" style="background-color: #00000078; border-radius: 20px;">Ver inspiración</a>
      </div>
    </div>
  </div>

  <div class="flex items-center parallax js-parallax-banner"
    data-banner-index="{{ $stackIndex + 2 }}"
    style="{{ \App\Support\Media::backgroundStyle($seccion5->img1) }} z-index: {{ $stackIndex + 2 }};">
      @if (\App\Support\Media::isVideo($seccion5->img1))
      <video class="parallax-video" src="{{ \App\Support\Media::url($seccion5->img1) }}" autoplay muted loop playsinline preload="auto" disablepictureinpicture></video>
      @endif
    <div class="parallax-inner text-white" style="z-index: 100">
      <div class="text-white text-[15px] font-semibold leading-normal">
        {!! $seccion5->content1 !!}
      </div>
      <div class="text-white text-[116px] max-[750px]:pb-4 max-[1200px]:text-[52px] font-normal leading-normal">
        {{ $seccion5->title1 }}
      </div>
      <div class="flex gap-[24px] max-[1200px]:gap-[12px]">
        <a href="{{ $seccion5->content3 ?: '/proyectos' }}" class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" style="background-color: #00000078; border-radius: 20px;">Ver proyectos</a>
      </div>
    </div>
  </div>

  @if($blog)
  <div class="flex items-center parallax js-parallax-banner"
    data-banner-index="{{ $stackIndex + 3 }}"
    style="{{ \App\Support\Media::backgroundStyle($blog->img1) }} z-index: {{ $stackIndex + 3 }};">
      @if (\App\Support\Media::isVideo($blog->img1))
      <video class="parallax-video" src="{{ \App\Support\Media::url($blog->img1) }}" autoplay muted loop playsinline preload="auto" disablepictureinpicture></video>
      @endif
    <div class="parallax-inner text-white" style="z-index: 100">
      <div class="mb-4" style="font-size: 16px">{{ $blog->content1 }}</div>
      <h1 class="mb-4 ">BLOG</h1>
      <div class="flex gap-[24px] max-[1200px]:gap-[12px]">
        <button class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" type="button"
          onclick="modalContent({{$blog}}, {{$textos}})" data-bs-toggle="modal" data-bs-target="#ModalNota"
          style="background-color: #00000078; border-radius: 20px;">Ver nota</button>
        <a href="/blog" class="btnL text-white w-[160px] h-[44px] max-[1200px]:w-[140px] max-[1200px]:h-[40px] text-center flex items-center justify-center text-[15px] font-semibold leading-normal rounded-[20px]" style="background-color: #00000078; border-radius: 20px;">Ver blog</a>
      </div>
    </div>
  </div>
  @endif

  <div class="banner-counter" aria-live="polite">
    <span id="bannerCurrent">01</span>
    <span class="banner-counter-separator">/</span>
    <span id="bannerTotal">{{ str_pad((string) $totalBanners, 2, '0', STR_PAD_LEFT) }}</span>
  </div>
</div>

@if($blog)
<div class="modal fade" id="ModalNota" tabindex="-1" aria-labelledby="ModalNotaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable nota-modal-dialog">
    <div class="modal-content">
      <div class="text-end">
        <button type="button" class="btn d-inline-block me-3 mt-3" data-bs-dismiss="modal">x</button>
      </div>
      <div class="modal-body">
        <div class="modal-header flex-column border-0">
          <div class="bg-gray-1 mt-4 py-4 px-5 text-center w-100">
            <h2 class="modal-title fs-5" id="tituloModal" style="font-size: 40px !important; line-height: 40px;"></h2>
          </div>
        </div>
        <div class="mx-auto" id="contentModal" style="width: 90%;"></div>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@push('css')
<style>
  html.lenis,
  html.lenis body {
    height: auto;
  }

  .lenis.lenis-smooth {
    scroll-behavior: auto !important;
  }

  .lenis.lenis-smooth [data-lenis-prevent] {
    overscroll-behavior: contain;
  }

  .lenis.lenis-stopped {
    overflow: hidden;
  }

  .lenis.lenis-scrolling iframe {
    pointer-events: none;
  }

  body {
    overflow-x: hidden;
  }

  h1 {
    font-size: 116px !important;
    margin-top: 29px !important;
    margin-bottom: 14px !important;
  }

  .hero h1 {
    font-size: 42px !important;
  }

  #contentModal img {
    width: 100% !important;
  }

  .nota-modal-dialog {
    min-width: 800px;
  }

  @media (max-width: 850px) {
    .nota-modal-dialog {
      min-width: unset;
      width: 95vw;
      margin: 0.5rem auto;
    }

    #tituloModal {
      font-size: 24px !important;
      line-height: 1.3 !important;
    }

    #ModalNota .bg-gray-1 {
      padding-left: 1rem !important;
      padding-right: 1rem !important;
    }

    #ModalNota #contentModal {
      width: 100% !important;
    }
  }

  #contentModal {
    width: 96% !important;
    margin-top: -15px;
  }

  .btnL:hover {
    background-color: white !important;
    opacity: .8 !important;
    color: black !important;
  }
  .btnL {
  transition: all 0.2s ease-in-out !important;
}

  .sticky-scroll-container {
    position: relative;
  }

  .banner-counter {
    position: fixed;
    right: 108px;
    bottom: 34px;
    z-index: 1000;
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(0, 0, 0, 0.45);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.08em;
    backdrop-filter: blur(4px);
  }

  .banner-counter-separator {
    opacity: 0.7;
    margin: 0 4px;
  }

  .parallax {
    position: sticky;
    top: 0;
    height: 100vh;
    height: 100dvh;
    overflow: hidden;
    background-size: cover;
    background-position: center;
    background-color: #1a1a1a;
  }

  .parallax-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
    pointer-events: none;
  }

  .hcontent1 {
    
  }
  

  @media(max-width: 1200px) {
    h1 {
      font-size: 52px !important;
      margin-top: 16px !important;
      margin-bottom: 10px !important;
    }

    .modal-dialog {
      min-width: auto !important;
      margin: 1rem;
    }
  }

  .parallax-inner {
    width: 100%;
    padding-inline: 26px;
    margin: 0 auto;
    padding-left: 12px;
    padding-right: 12px;
  }

  @media(max-width: 1400px) {
    .parallax-inner {
      margin-left: 24px;
    }
  }

  @media(max-width: 768px) {
    h1 {
      font-size: 38px !important;
      margin-top: 12px !important;
      margin-bottom: 8px !important;
    }

    .parallax-inner {
      padding-left: 24px;
      padding-right: 24px;
    }

    .parallax-first {
      background-position: bottom right;
    }
  }

  @media(max-width: 480px) {
    h1 {
      font-size: 28px !important;
      margin-top: 10px !important;
      margin-bottom: 6px !important;
    }

    .banner-counter {
      right: 96px;
      bottom: 38px;
      font-size: 12px;
      padding: 8px 12px;
    }
  }
</style>
@endpush

@push('scripts')

<script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>

<script>

  window.lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    wheelMultiplier: 1,
    smoothTouch: false,
    touchMultiplier: 2,
    infinite: false,
  });

  function raf(time) {
    window.lenis.raf(time);
    requestAnimationFrame(raf);
  }

  requestAnimationFrame(raf);

  const banners = Array.from(document.querySelectorAll('.js-parallax-banner'));
  const scrollContainer = document.querySelector('.sticky-scroll-container');
  const currentBannerEl = document.getElementById('bannerCurrent');
  const totalBannerEl = document.getElementById('bannerTotal');
  const modal = document.getElementById('ModalNota');

  const bannerVideos = Array.from(document.querySelectorAll('.parallax-video'));
  if (bannerVideos.length) {
    const videoObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.play().catch(function () {});
        } else {
          entry.target.pause();
        }
      });
    }, { threshold: 0.25 });

    bannerVideos.forEach(function (video) { videoObserver.observe(video); });
  }

  let bannerOffsets = [];
  let bannerStep = window.innerHeight;
  let isSnapping = false;
  let settleTimer = null;
  let touchStartY = null;
  let touchStartX = null;

  function recalcOffsets() {
    if (!banners.length) {
      bannerOffsets = [];
      return;
    }

    const containerTop = scrollContainer
      ? window.scrollY + scrollContainer.getBoundingClientRect().top
      : banners[0].offsetTop;
    const firstBannerHeight = banners[0].getBoundingClientRect().height || window.innerHeight;

    bannerStep = Math.max(1, Math.round(firstBannerHeight));
    bannerOffsets = banners.map((_, index) => Math.round(containerTop + (index * bannerStep)));
  }

  function isInRange() {
    if (!bannerOffsets.length) return false;
    const y = window.scrollY;
    return y >= bannerOffsets[0] - 5 && y <= bannerOffsets[bannerOffsets.length - 1] + 5;
  }

  function isAfterLastBanner() {
    if (!bannerOffsets.length) return false;
    return window.scrollY > bannerOffsets[bannerOffsets.length - 1] + 5;
  }

  function nearestIndex() {
    if (!bannerOffsets.length) return 0;
    const y = window.scrollY;
    let idx = 0;
    let dist = Math.abs(y - bannerOffsets[0]);
    for (let i = 1; i < bannerOffsets.length; i++) {
      const d = Math.abs(y - bannerOffsets[i]);
      if (d < dist) { dist = d; idx = i; }
    }
    return idx;
  }

  function snapTarget(direction) {
    const y = window.scrollY;
    if (direction > 0) {
      for (let i = 0; i < bannerOffsets.length; i++) {
        if (bannerOffsets[i] > y + 2) return i;
      }
      return bannerOffsets.length - 1;
    } else {
      for (let i = bannerOffsets.length - 1; i >= 0; i--) {
        if (bannerOffsets[i] < y - 2) return i;
      }
      return 0;
    }
  }

  function snapTo(index) {
    if (!banners.length) return;
    const i = Math.max(0, Math.min(index, banners.length - 1));
    isSnapping = true;
    window.lenis.scrollTo(bannerOffsets[i], {
      duration: 0.75,
      lock: true,
      easing: t => 1 - Math.pow(1 - t, 3),
      onComplete: () => { isSnapping = false; updateCounter(); }
    });
    setTimeout(() => { isSnapping = false; }, 1000);
  }

  function updateCounter() {
    if (!banners.length || !currentBannerEl || !totalBannerEl) return;
    totalBannerEl.textContent = String(banners.length).padStart(2, '0');
    currentBannerEl.textContent = String(nearestIndex() + 1).padStart(2, '0');
  }

  function queueSettle() {
    clearTimeout(settleTimer);
    settleTimer = setTimeout(() => {
      if (isSnapping || (modal && modal.classList.contains('show')) || !isInRange()) return;
      const idx = nearestIndex();
      if (Math.abs(window.scrollY - bannerOffsets[idx]) > 2) snapTo(idx);
    }, 150);
  }

  function onWheel(e) {
    if (!banners.length || Math.abs(e.deltaY) < 1) return;
    if (modal && modal.classList.contains('show')) return;
    if (isSnapping) { e.preventDefault(); return; }

    const dir = e.deltaY > 0 ? 1 : -1;
    const y = window.scrollY;

    if (dir > 0 && y < bannerOffsets[0] - 5 && y >= bannerOffsets[0] - window.innerHeight) {
      e.preventDefault();
      snapTo(0);
      return;
    }

    if (!isInRange()) {
      if (dir < 0 && isAfterLastBanner()) {
        e.preventDefault();
        snapTo(banners.length - 1);
      }
      return;
    }

    const ni = nearestIndex();
    const atFirst = ni === 0 && Math.abs(y - bannerOffsets[0]) < 5;
    const atLast  = ni === banners.length - 1 && Math.abs(y - bannerOffsets[banners.length - 1]) < 5;

    if (dir < 0 && atFirst) return;
    if (dir > 0 && atLast)  return;

    e.preventDefault();
    snapTo(snapTarget(dir));
  }

  function onTouchStart(e) {
    if (!e.touches || !e.touches.length) return;
    touchStartY = e.touches[0].clientY;
    touchStartX = e.touches[0].clientX;
  }

  function onTouchEnd(e) {
    if (touchStartY === null || !e.changedTouches || !e.changedTouches.length) return;
    if (isSnapping || (modal && modal.classList.contains('show'))) {
      touchStartY = touchStartX = null;
      return;
    }

    const endY = e.changedTouches[0].clientY;
    const endX = e.changedTouches[0].clientX;
    const dY = touchStartY - endY;
    const dX = touchStartX - endX;
    touchStartY = touchStartX = null;

    if (Math.abs(dY) < 40 || Math.abs(dY) <= Math.abs(dX)) return;

    const dir = dY > 0 ? 1 : -1;
    const y = window.scrollY;
    const ni = nearestIndex();

    if (dir > 0 && y < bannerOffsets[0] - 5) { snapTo(0); return; }
    if (!isInRange()) {
      if (dir < 0 && isAfterLastBanner()) snapTo(banners.length - 1);
      return;
    }

    if (dir < 0 && ni === 0 && Math.abs(y - bannerOffsets[0]) < 10) return;
    if (dir > 0 && ni === banners.length - 1 && Math.abs(y - bannerOffsets[banners.length - 1]) < 10) return;

    snapTo(snapTarget(dir));
  }

  recalcOffsets();
  updateCounter();

  window.addEventListener('scroll', () => { updateCounter(); queueSettle(); }, { passive: true });
  window.addEventListener('resize', () => { recalcOffsets(); updateCounter(); });
  window.addEventListener('load', () => { recalcOffsets(); updateCounter(); });
  window.addEventListener('wheel', onWheel, { passive: false, capture: true });
  window.addEventListener('touchstart', onTouchStart, { passive: true });
  window.addEventListener('touchend', onTouchEnd, { passive: true });

  if (window.lenis && typeof window.lenis.on === 'function') {
    window.lenis.on('scroll', updateCounter);
  }

  if (modal) {
    modal.addEventListener('show.bs.modal', () => window.lenis.stop());
    modal.addEventListener('hide.bs.modal', () => window.lenis.start());
  }

  function modalContent(blog, contents) {
    let texto = '';
    const altNota = String(blog.content1 || 'Blog Idea Iluminación').replace(/"/g, '&quot;');
    if (blog.img2)
      texto += `<img alt="${altNota}" src="${blog.img2}" class="img-fluid d-block mb-5" style="object-fit:cover; height:257px;">`;

    texto += `<div class="mb-3 p-4" style="background-color: #F7F7F7; border-radius:5px;">`;

    contents.forEach(element => {
      texto += `<div class="mb-3 contenidoblog">`;
      texto += `${element.content1}`;
      if (element.img1)
        texto += `<img alt="${altNota}" src="${element.img1}" class="img-fluid d-block my-4 mx-auto" style="object-fit:cover; width: 90% !important;">`;
      texto += `</div>`;
    });

    texto += `</div>`;
    $('#tituloModal').text(blog.content3);
    $('#contentModal').html(texto);
  }
</script>
@endpush
