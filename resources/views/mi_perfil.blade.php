@extends('layouts.apppage')
@section('title', 'Mi perfil')
@section('noindex', '1')
@section('content')
<div id="banner-perfil" class="relative h-[505px] bg-[#D9D9D9] banner-visible">
  <div class="flex flex-wrap px-[26px] mx-auto pl-[73px] pt-16 perfil-banner-inner h-full">
    
    <div class="w-full md:w-7/12 flex items-center perfil-banner-text-col">
      <div>
        @if($section->title1)
          <h2 class="text-black text-[42px] font-light leading-normal ">
            {{ str_replace('[user]', auth('cliente')->user()->nombre, $section->title1) }}
          </h2>
        @endif
        <div class="mt-[24px] text-[#757575] text-[16px] font-light leading-normal w-[600px]">
          {!!$section->content1!!}
        </div>
      </div>
    </div>

    <div class="w-full md:w-5/12 imagenPegada pr-0 perfil-banner-img-col">
      <img 
        class="object-cover w-full h-full" 
        src="{{ asset($section->img1) }}" 
        alt="{{ ($section->title1 ?? '') ?: 'Mi perfil' }}"
      >
    </div>

  </div>
</div>

<div id="tabs" class="mt-5">
  <div class="px-[26px] mx-auto perfil-tabs-nav-wrap ">
    <ul class="nav nav-tabs d-flex align-items-center justify-content-between border-0 " role="tablist" style="gap: 24px;">
      <li class="nav-item flex-fill">
        <a class="nav-link active" data-tab="tabs-1" href="#tabs-1" role="tab">Mi perfil</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-2" href="#tabs-2" role="tab">Mis proyectos</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-3" href="#tabs-3" role="tab">Mis descargas</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-4" href="#tabs-4" role="tab">Favoritos</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-5" href="#tabs-5" role="tab">Muestra</a>
      </li>
    </ul>
  </div>

  <div>
    <div class="tab-pane active" id="tabs-1">
      @include('components.page.perfil.mi_perfil')
    </div>
    <div class="tab-pane" id="tabs-2">
      @include('components.page.perfil.mis_proyectos')
    </div>
    <div class="tab-pane" id="tabs-3">
      @include('components.page.perfil.mis_descargas')
    </div>
    <div class="tab-pane" id="tabs-4">
      @include('components.page.perfil.mis_tableros')
    </div>
    <div class="tab-pane" id="tabs-5">
      @include('components.page.perfil.muestra')
    </div>
  </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick-theme.css') }}" />
<style>
  .nav-tabs {
    border-bottom: 2px solid #e0e0e0;
    display: flex;
  }

  .nav-item {
    list-style: none;
  }

  .nav-tabs .nav-link {
    width: 100%;
    height: 73px;
    border-radius: 5px;
    background: #F7F7F7;
    color: #757575;
    text-align: center;
    font-size: 16px;
    font-style: normal;
    font-weight: 300;
    line-height: normal;
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    transition: all 0.3s ease;
  }

  .nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #BC6935;
    background: #efefef;
  }

  .nav-tabs .nav-link.active {
    width: 100%;
    height: 73px;
    border-radius: 5px;
    background: #D9D9D9;
    color: #000;
    text-align: center;
    font-size: 16px;
    font-style: normal;
    font-weight: 300;
    line-height: normal;
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    align-content: center;
  }

  .tab-pane {
    display: none;
    min-height: max(520px, calc(100vh - 220px));
  }

  .tab-pane.active {
    display: block;
  }

  .img-icon {
    width: 28px;
    height: 28px;
  }

  .card-image {
    height: 365px;
    background-color: #DEDEDE;
    display: flex !important;
    justify-content: center;
    align-items: center;
  }

  .card-image img {
    height: 200px;
  }

  .slick-slide {
    margin: 0 5px;
  }

  .icon-heart {
    top: 20px;
    right: 20px;
    font-size: 20px;
    color: #BC6935;
  }



  .slick-dots li button:before {
    font-size: 10px;
  }

  .mansory img {
    max-width: 100%;
    height: auto;
    vertical-align: middle;
    display: inline-block;
  }

  .grid-wrapper>div {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .grid-wrapper>div>img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 5px;
  }

  .grid-wrapper {
    display: grid !important;
    grid-gap: 25px !important;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
    grid-auto-rows: 200px !important;
    grid-auto-flow: dense !important;
  }

  .grid-wrapper .wide {
    grid-column: span 2 !important;
  }

  .grid-wrapper .tall {
    grid-row: span 2 !important;
  }

  .grid-wrapper .big {
    grid-column: span 2 !important;
    grid-row: span 2 !important;
  }

  .img-muestra {
    object-fit: contain;
    width: 70px !important;
    height: 70px !important; 
    border: 1px solid #D9D9D9 !important;
    border-radius: 6px !important;
  }

  #banner-perfil {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transition: max-height 0.5s ease, opacity 0.4s ease;
  }

  #banner-perfil.banner-visible {
    max-height: 505px;
    opacity: 1;
  }

  .info h3{
    font-weight: bold !important;
  }

  .info p, .info li{
    color: #757575 !important;
  }

  .perf-anim {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .perf-anim.perf-anim-in { opacity: 1; transform: translateY(0); }
  .perf-anim-delay-1 { transition-delay: 0.12s; }
  .perf-anim-delay-2 { transition-delay: 0.22s; }
  .perf-anim-delay-3 { transition-delay: 0.32s; }

  .tab-pane.active {
    animation: perfTabFadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }
  @keyframes perfTabFadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 1199px) {
    #tabs {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }
    .tab-pane {
      min-height: max(460px, calc(100vh - 190px));
    }
    #banner-perfil { height: 400px !important; }
    #banner-perfil.banner-visible { max-height: 400px !important; }
    #banner-perfil::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.38);
      z-index: 2;
      pointer-events: none;
    }
    .perfil-banner-inner {
      position: absolute !important;
      inset: 0 !important;
      padding: 0 !important;
      margin: 0 !important;
      max-width: 100% !important;
    }
    .perfil-banner-img-col {
      position: absolute !important;
      inset: 0 !important;
      width: 100% !important;
      height: 100% !important;
      z-index: 1;
      padding: 0 !important;
    }
    .perfil-banner-img-col img {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      object-position: right center !important;
    }
    .perfil-banner-text-col {
      position: absolute !important;
      inset: 0 !important;
      z-index: 3;
      display: flex !important;
      align-items: center !important;
      padding: 0 24px !important;
      max-width: 100% !important;
      flex: none !important;
    }
    .perfil-banner-text-col h2 {
      font-size: 26px !important;
      color: #fff !important;
    }
    .perfil-banner-text-col > div > div {
      color: rgba(255, 255, 255, 0.85) !important;
      width: auto !important;
    }
    .perfil-tabs-nav-wrap {
      padding: 0 12px !important;
      overflow: hidden;
    }
    #tabs .nav-tabs {
      flex-wrap: nowrap !important;
      overflow-x: auto !important;
      gap: 8px !important;
      padding-bottom: 4px;
      scrollbar-width: none;
    }
    #tabs .nav-tabs::-webkit-scrollbar { display: none; }
    #tabs .nav-item { flex: 0 0 auto !important; flex-grow: 0 !important; }
    #tabs .nav-tabs .nav-link,
    #tabs .nav-tabs .nav-link.active {
      width: auto !important;
      min-width: 100px !important;
      height: 52px !important;
      font-size: 13px !important;
      white-space: nowrap;
      padding: 0 12px;
    }
  }

  @media (max-width: 576px) {
    .perfil-tabs-nav-wrap {
      padding: 0 16px !important;
      overflow: visible !important;
    }
    #tabs .nav-tabs {
      flex-wrap: wrap !important;
      overflow-x: visible !important;
      gap: 8px !important;
      justify-content: center;
    }
    #tabs .nav-item {
      flex: 0 0 calc(33.33% - 6px) !important;
      flex-grow: 0 !important;
    }
    #tabs .nav-item:nth-child(4),
    #tabs .nav-item:nth-child(5) {
      flex: 0 0 calc(50% - 4px) !important;
    }
    #tabs .nav-tabs .nav-link,
    #tabs .nav-tabs .nav-link.active {
      width: 100% !important;
      min-width: unset !important;
      height: 52px !important;
      font-size: 12px !important;
      white-space: normal !important;
      padding: 0 6px !important;
      line-height: 1.2;
    }
  }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="{{ asset('/library/slick/slick.min.js') }}"></script>

<script>
$(document).ready(function(){
  $('.card-carousel').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    dots: true,
  });

  const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
  const tabPanes = document.querySelectorAll('.tab-pane');

  const banner = document.getElementById('banner-perfil');

  tabLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetTab = this.getAttribute('data-tab');

      tabLinks.forEach(l => l.classList.remove('active'));
      tabPanes.forEach(p => p.classList.remove('active'));

      this.classList.add('active');
      document.getElementById(targetTab).classList.add('active');

      if (targetTab === 'tabs-1') {
        banner.classList.add('banner-visible');
      } else {
        banner.classList.remove('banner-visible');
      }

      history.pushState(null, null, '#' + targetTab);
    });
  });

  const hash = window.location.hash.substring(1);
  if (hash) {
    const targetLink = document.querySelector(`[data-tab="${hash}"]`);
    if (targetLink) {
      if (hash !== 'tabs-1') {
        banner.classList.remove('banner-visible');
      }
      targetLink.click();
    }
  }
});

const cambiarTab = (tab) => {
  const targetLink = document.querySelector(`[data-tab="${tab}"]`);
  if (targetLink) {
    targetLink.click();

    const target = document.getElementById('tabs');
    if (target) {
      window.scrollTo({
        top: target.offsetTop - 100,
        behavior: 'smooth'
      });
    }
  }
}

(function() {
  if (window._perfAnimInit) return;
  window._perfAnimInit = true;
  function initPerfAnim() {
    var obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(e) {
        if (e.isIntersecting) {
          e.target.classList.add('perf-anim-in');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
    document.querySelectorAll('.perf-anim').forEach(function(el) { obs.observe(el); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initPerfAnim);
  else initPerfAnim();
})();
</script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          'itc': ['ITC Avant Garde', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
@endpush
