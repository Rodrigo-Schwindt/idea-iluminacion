@extends('layouts.apppage')
@section('title', 'Quiénes somos')
@section('content')
<div class="relative quienes-hero-section" style="background-color: #D9D9D9;">
  <div class="flex justify-between justify-beetwen px-[26px] mx-auto hero-outer-container quienes-hero-outer" style="height:505px">
    <div class="flex f quienes-hero-copy-wrap">
      <div class="hero quienes-hero mt-[157px] hero-anim" style="max-width: 470px;color: #757575;
font-size: 16px;
font-style: normal;
font-weight: 300;
line-height: normal; ">
        @if($section1->icon)
          <img src="{{ asset($section1->icon) }}" alt="Icono" class="mb-[35px]" style="width: 337px; height: 42px;">
        @endif

        {!! $section1->content1 !!}
      </div>
    </div>

    <div class="imagenPegada hero-img-anim">
      <img src="{{ asset($section1->img1) }}" alt="Quiénes somos Idea Iluminación"
        style="width: 100%; height: 100%; object-fit: cover; object-position: var(--hero-crop-x, 40%) center; display: block;">
    </div>
  </div>
</div>
<div class="flex flex-wrap overflow-hidden cortina-wrapper quienes-cortina-wrapper relative h-[600px]" id="cortinaRow">
  @foreach ($section2s as $k => $item)
  <div class="w-full md:w-1/4 img-nosotros flex justify-center items-center"
    onclick="fnCortina(event)" style="background-image: url({{asset($item->img1)}});">
    <div class="cortina absolute items-center justify-center flex"
      style="background-image: url({{asset($item->img1)}}); z-index: {{20 - $k }} !important;">
      <div class="cortina-content mx-auto w-[90%]">
        <div class="cortina-text text-white max-w-[600px]">
          <h1 class="text-white mb-4 font-bold text-[22px]">{{ $item->content1 }}</h1>
          {!! $item->content2 !!}
        </div>
      </div>
    </div>
    <button class="btn-nosotros border-0 bg-transparent p-0 text-[22px]" type="button">{{ $item->content1 }}</button>
  </div>
  @endforeach
</div>
<div class="flex  px-[26px] mx-auto py-[63px] gap-[87px] quienes-section3">
  <div class="w-full md:w-1/2">
    <img src="{{ asset($section3->img1) }}" alt="Idea Iluminación" class="max-w-full w-full h-full rounded-[3px] quienes-section3-img" style="object-fit: cover">
  </div>
  <div class="w-full md:w-1/2">
    <div class="mx-auto quienes-section3-content" >
      @if($section3->title1)
        <h2 class="section3-title">
          @foreach(explode('[icono]', $section3->title1) as $index => $titlePart)
            @if($index > 0 && $section1->icon)
              <img src="{{ asset($section1->icon) }}" alt="IDEA" class="section3-title-icon">
            @elseif($index > 0)
              <span>IDEA</span>
            @endif
            {{ $titlePart }}
          @endforeach
        </h2>
      @endif
      <div class="quienes-section3-text" style="width:456px;">{!! $section3->content1 !!}</div>
    </div>
  </div>
</div>
<div class="py-12 vision" style="background-color: #F7F7F7">
  <div class="flex flex-wrap px-[26px] mx-auto text-center vision-grid">
    <div class="w-full md:w-1/2">
      <div class="mx-auto vision-card" style="max-width: 400px">
        @if($section4->title1)
          <h3 class="vision-title">{{ $section4->title1 }}</h3>
        @endif
        <p class="text-[16px]">{!! $section4->content1 !!}</p>
      </div>
    </div>
    <div class="w-full md:w-1/2">
      <div class="mx-auto vision-card" style="max-width: 400px">
        @if($section4->title2)
          <h3 class="vision-title">{{ $section4->title2 }}</h3>
        @endif
        <p class="text-[16px]">{!! $section4->content2 !!}</p>
      </div>
    </div>
  </div>
</div>
<div class="py-12 quienes-section5-block">
  <div class="flex  px-[26px] mx-auto section5 quienes-section5-grid gap-[24px]">
    <div class="w-full md:w-1/2">
      @if($section5->title1)
        <h2 class="section5-title">{{ $section5->title1 }}</h2>
      @endif
      {!! $section5->content1 !!}
    </div>
    <div class="w-full md:w-1/2">
      <img src="{{ asset($section5->img1) }}" alt="Idea Iluminación" class="w-full max-w-full h-auto quienes-section5-img" style="max-height: 370px; object-fit: cover;">
    </div>
  </div>
</div>
<div class="premios-section px-[26px] mx-auto">
  @php
    $premiosSection1 = $section6s
      ->filter(fn($item) => (string) $item->content2 === '1' || (blank($item->content2) && (string) $item->order === '1'))
      ->sortBy('order');
    $premiosSection2 = $section6s
      ->filter(fn($item) => (string) $item->content2 === '2' || (blank($item->content2) && (string) $item->order === '2'))
      ->sortBy('order');
  @endphp

  <div class="w-full text-center">
    <h2 class="mb-6 premios-title" style="font-size: 48px; letter-spacing:20px">Premios</h2>
    <div class="mb-6" style="border-bottom: 1px solid black"></div>
  </div>

  <div class="premios-grid pt-3 pb-[38px]">
    <div class="premio-card">
      <section class="card-carousel premio-carousel">
        @foreach ($premiosSection1 as $item)
        <div class="premio-slide">
          <div class="premio-logo-wrap">
            <img src="{{ asset($item->img1) }}" alt="{{ $item->title1 ?: 'Premio' }}" class="premio-logo">
          </div>
          @if($item->title1)
            <h3 class="premio-title">{{ $item->title1 }}</h3>
          @endif
          <div class="premio-content mx-auto">{!! $item->content1 !!}</div>
        </div>
        @endforeach
      </section>
    </div>

    <div class="premio-card">
      <section class="card-carousel premio-carousel">
        @foreach ($premiosSection2 as $item)
        <div class="premio-slide">
          <div class="premio-logo-wrap">
            <img src="{{ asset($item->img1) }}" alt="{{ $item->title1 ?: 'Premio' }}" class="premio-logo">
          </div>
          @if($item->title1)
            <h3 class="premio-title">{{ $item->title1 }}</h3>
          @endif
          <div class="premio-content mx-auto">{!! $item->content1 !!}</div>
        </div>
        @endforeach
      </section>
    </div>
  </div>
</div>
<div class="py-12 mb-12 quienes-closing-image" style="background-image: url({{asset($section7->img1)}}); min-height:472px; background-size: contain;
    background-position: center;
    background-repeat: no-repeat;"></div>
@endsection
@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('library/slick/slick.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('library/slick/slick-theme.css') }}">
<style>
  :root { --hero-crop-x: 40%; }

  .quienes-hero-outer .imagenPegada {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 45%;
    overflow: hidden;
  }

  @keyframes quienes-fadeInLeft {
    from { opacity: 0; transform: translateX(-22px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  @keyframes quienes-fadeInRight {
    from { opacity: 0; transform: translateX(22px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  .quienes-hero-outer .hero-anim { animation: quienes-fadeInLeft 0.55s ease both; }
  .quienes-hero-outer .hero-img-anim { animation: quienes-fadeInRight 0.55s ease both 0.15s; }

  .section5 h1{
    font-weight: bold !important
  }

  .section5-title {
    color: #000;
    font-size: 48px;
    font-weight: 900;
    line-height: normal;
    margin: 0 0 28px;
  }

  .section3-title {
    color: #000;
    font-size: 32px;
    font-weight: 400;
    line-height: normal;
    margin: 33px 0 41px;
  }

  .section3-title-icon {
    display: inline-block;
    width: 280px;
    height: 40px;

    object-fit: contain;
    vertical-align: -0.22em;
  }

  .vision-title,
  .vision h3{
    text-align: center;
    font-size: 48px;
    letter-spacing: 20px;
    margin-bottom: 20px;
  }

  .premios-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 64px;
  }

  .premio-card {
    min-height: 576px;
    background-color: #F7F7F7;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
  }

  .premio-carousel,
  .premio-carousel .slick-list,
  .premio-carousel .slick-track {
    min-height: 676px;
  }

  .premio-carousel .slick-slide > div {
    min-height: 500px;
  }

  .premio-slide {
    min-height: 500px;
    padding: 72px 28px 10px;
    display: flex !important;
    flex-direction: column;
  }

  .premio-logo-wrap {
    min-height: 180px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    margin-bottom: 36px;
  }

  .premio-logo {
    max-width: min(260px, 82%);
    max-height: 140px;
    width: auto;
    height: auto;
    object-fit: contain;
  }

  .premio-content {
    width: 90%;
    color: #757575;
    font-size: 16px;
    font-weight: 300;
    line-height: 1.25;
  }

  .premio-title {
    width: 90%;
    margin: 0 auto 8px;
    color: #757575;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.2;
    text-transform: uppercase;
  }

  .premio-content strong,
  .premio-content b {
    font-weight: 700;
  }

  .premio-carousel .slick-dots {
    bottom: 18px;
    display: flex !important;
    justify-content: center;
    align-items: center;
    gap: 8px;
  }

  .premio-carousel .slick-dots li {
    width: 12px !important;
    height: 12px !important;
    margin: 0;
  }

  .premio-carousel .slick-dots li button {
    width: 12px !important;
    height: 12px !important;
    padding: 0 !important;
    border: 1px solid #FFF !important;
    border-radius: 999px !important;
    background: #D9D9D9 !important;
    font-size: 0 !important;
    line-height: 0 !important;
    appearance: none;
    transition: background-color 0.25s ease;
  }

  .premio-carousel .slick-dots li button:before {
    content: none !important;
    display: none !important;
  }

  .premio-carousel .slick-dots li.slick-active button {
    border: 1px solid #FFF !important;
    background: #BC6935 !important;
  }

  .premio-carousel .slick-dots li button:hover,
  .premio-carousel .slick-dots li button:focus {
    background: #D9D9D9 !important;
  }

  .premio-carousel .slick-dots li.slick-active button:hover,
  .premio-carousel .slick-dots li.slick-active button:focus {
    background: #BC6935 !important;
  }

  .img-nosotros {
    background-size: cover;
    background-position: center;
    background-color: #ffffffa1;
    background-blend-mode: overlay;
    cursor: pointer;
    overflow: hidden;
    transition: background-color 0.45s ease, filter 0.45s ease;
  }

  .img-nosotros:hover {
    background-color: #ffffff55;
  }

  .img-nosotros span {
    font-size: 20px;
  }

  .img-nosotros:hover span {
    background-color: #00000099;
    color: white;
    padding: 7px 15px;
    border-radius: 20px;
  }

  .btn-nosotros {
    transition: background-color 0.35s ease, color 0.35s ease, transform 0.35s ease, text-shadow 0.35s ease;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
  }
  .cortina h1{
    font-size: 40px !important;
  }

  .cortina {
    background-size: cover;
    background-position: center;
    transform: scaleX(0);
    /* Comienza escalado a 0 en el eje X */
    transform-origin: left;
    /* Se expande desde la izquierda */
    transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease, visibility 0s linear 0.7s;
    width: 100%;
    /* Tiene el 100% de ancho pero escalado a 0 */
    left: 0;
    top: 0;
    bottom: 0;
    opacity: 0;
    visibility: hidden;
    overflow: hidden;
    pointer-events: none;
  }

  .cortina::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(0, 0, 0, 0.42) 0%, rgba(0, 0, 0, 0.22) 48%, rgba(0, 0, 0, 0.15) 100%);
    z-index: 0;
    pointer-events: none;
  }

  .cortina > .cortina-content {
    position: relative;
    z-index: 1;
  }

  .cortina .cortina-text,
  .cortina h1,
  .cortina p {
    text-shadow: 0 3px 16px rgba(0, 0, 0, 0.85);
  }

  .cortina.expandir {
    transform: scaleX(1);
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease;
  }

  @media (max-width: 1199px) {
    .quienes-hero-outer {
      height: auto !important;
      min-height: 420px;
      max-width: 100% !important;
      position: relative;
      overflow: hidden;
      padding: 0 !important;
      align-items: center;
    }

    .quienes-hero-outer::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.40);
      z-index: 1;
      pointer-events: none;
    }

    .quienes-hero-outer .imagenPegada {
      position: absolute !important;
      inset: 0 !important;
      width: 100% !important;
      height: 100% !important;
      overflow: hidden;
    }

    .quienes-hero-outer .quienes-hero-copy-wrap {
      width: 100%;
      min-height: 420px;
      align-items: center;
    }

    .quienes-hero-outer .hero {
      position: relative;
      z-index: 2;
      margin: 0 !important;
      max-width: min(560px, 100%) !important;
      padding: 32px 24px !important;
      width: 100% !important;
      color: #fff !important;
      line-height: 1.45 !important;
    }

    .quienes-hero-outer .hero :where(p, span, strong, em, li, a, h1, h2, h3, h4, h5, h6) {
      color: inherit !important;
    }

    .quienes-hero-outer .hero :where(p, h1, h2, h3, h4, h5, h6) {
      font-size: inherit !important;
      line-height: inherit !important;
      margin: 0;
    }

    .quienes-hero > img {
      width: min(337px, 100%) !important;
      height: auto !important;
      max-width: 100%;
      margin-bottom: 24px !important;
      object-fit: contain !important;
      filter: brightness(0) invert(1);
    }

    .quienes-cortina-wrapper {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      height: auto !important;
      overflow: visible !important;
    }

    .quienes-cortina-wrapper .img-nosotros {
      width: 100% !important;
      min-height: 280px;
      position: relative;
      background-color: rgba(0, 0, 0, 0.28);
      background-blend-mode: multiply;
    }

    .quienes-cortina-wrapper .cortina {
      position: absolute !important;
      inset: 0 !important;
      height: 100%;
    }

    .quienes-cortina-wrapper .cortina-content {
      width: 100% !important;
      padding: 28px;
    }

    .quienes-cortina-wrapper .cortina-text {
      max-width: 100% !important;
    }

    .quienes-cortina-wrapper .cortina-text * {
      color: #fff !important;
    }

    .quienes-cortina-wrapper .btn-nosotros {
      color: #fff;
      font-size: 20px !important;
      font-weight: 700;
      line-height: 1.2;
      max-width: 100%;
      padding: 0 18px !important;
    }

    .quienes-cortina-wrapper .cortina h1 {
      font-size: 30px !important;
      line-height: 1.15;
    }

    .quienes-cortina-wrapper .cortina p {
      font-size: 15px;
      line-height: 1.45;
    }

    .quienes-section3 {
      flex-direction: column;
      gap: 32px !important;
      max-width: 760px !important;
      padding: 52px 24px !important;
    }

    .quienes-section3 > div {
      width: 100% !important;
    }

    .quienes-section3-img {
      height: 360px !important;
      object-fit: cover !important;
    }

    .quienes-section3-content,
    .quienes-section3-text {
      width: 100% !important;
      max-width: 100%;
    }

    .section3-title {
      font-size: 30px;
      line-height: 1.15;
      margin: 0 0 26px;
      overflow-wrap: anywhere;
    }

    .section3-title-icon {
      width: min(240px, 100%);
      height: auto;
      max-height: 36px;
      object-fit: contain !important;
      vertical-align: -0.18em;
    }

    .quienes-section3-text,
    .quienes-section3-text :where(p, li) {
      color: #757575;
      line-height: 1.55;
    }

    .vision {
      padding: 48px 24px !important;
    }

    .vision-grid {
      gap: 40px;
    }

    .vision-grid > div {
      width: 100% !important;
    }

    .vision-card {
      max-width: 560px !important;
    }

    .vision-title,
    .vision h3 {
      font-size: 38px;
      letter-spacing: 12px;
      line-height: 1.15;
      overflow-wrap: anywhere;
    }

    .vision p {
      line-height: 1.55;
    }

    .quienes-section5-block {
      padding: 52px 24px !important;
    }

    .quienes-section5-grid {
      flex-direction: column;
      gap: 32px !important;
      max-width: 760px !important;
    }

    .quienes-section5-grid > div {
      width: 100% !important;
    }

    .section5-title {
      font-size: 38px;
      line-height: 1.1;
      margin-bottom: 22px;
    }

    .section5 :where(p, li) {
      line-height: 1.55;
    }

    .quienes-section5-img {
      height: 360px !important;
      max-height: none !important;
      object-fit: cover !important;
    }

    .premios-section {
      padding: 0 24px;
    }

    .premios-title {
      font-size: 40px !important;
      letter-spacing: 14px !important;
    }

    .premios-grid {
      gap: 32px;
    }

    .premio-logo {
      object-fit: contain !important;
    }

    .quienes-closing-image {
      min-height: 320px !important;
      margin-bottom: 32px !important;
      background-size: cover !important;
    }
  }

  @media (max-width: 576px) {
    .quienes-hero-outer {
      min-height: 340px;
    }

    .quienes-hero-outer .quienes-hero-copy-wrap {
      min-height: 340px;
    }

    .quienes-hero-outer .hero {
      padding: 28px 20px !important;
      font-size: 15px !important;
    }

    .quienes-hero > img {
      width: min(280px, 100%) !important;
      margin-bottom: 20px !important;
    }

    .quienes-cortina-wrapper {
      grid-template-columns: 1fr;
    }

    .quienes-cortina-wrapper .img-nosotros {
      min-height: 230px;
    }

    .quienes-cortina-wrapper .cortina-content {
      padding: 22px 20px;
    }

    .quienes-cortina-wrapper .cortina h1 {
      font-size: 25px !important;
    }

    .quienes-cortina-wrapper .cortina p {
      font-size: 14px;
    }

    .quienes-section3 {
      padding: 40px 18px !important;
    }

    .quienes-section3-img,
    .quienes-section5-img {
      height: 240px !important;
    }

    .section3-title {
      font-size: 24px;
      margin-bottom: 20px;
    }

    .section3-title-icon {
      width: min(180px, 100%);
      max-height: 28px;
    }

    .vision {
      padding: 40px 18px !important;
    }

    .vision-grid {
      gap: 32px;
    }

    .vision-title,
    .vision h3 {
      font-size: 30px;
      letter-spacing: 7px;
    }

    .quienes-section5-block {
      padding: 40px 18px !important;
    }

    .section5-title {
      font-size: 32px;
      margin-bottom: 18px;
    }

    .premios-section {
      padding: 0 18px;
    }

    .premios-title {
      font-size: 32px !important;
      letter-spacing: 10px !important;
    }

    .premios-grid {
      grid-template-columns: 1fr;
    }

    .premio-card,
    .premio-carousel,
    .premio-carousel .slick-list,
    .premio-carousel .slick-track,
    .premio-carousel .slick-slide > div,
    .premio-slide {
      min-height: 560px;
    }

    .premio-slide {
      padding: 48px 20px 68px;
    }

    .premio-logo-wrap {
      min-height: 140px;
      margin-bottom: 28px;
    }

    .premio-content {
      width: 100%;
    }

    .premio-title {
      width: 100%;
    }

    .quienes-closing-image {
      min-height: 220px !important;
    }
  }
</style>
@endpush
@push('scripts')
<script src="{{ asset('library/slick/slick.js') }}" type="text/javascript" charset="utf-8"></script>
<script>
  $('.card-carousel').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    dots: true
});

function fnCortina(event) {

  const node = event.target.closest('.img-nosotros')
  const cortina = node.querySelector('.cortina')  

  if (cortina.classList.contains('expandir')) 
    cortina.classList.remove('expandir')
  else
    cortina.classList.add('expandir')
}
</script>

@endpush
