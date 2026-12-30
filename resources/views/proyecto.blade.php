@extends('layouts.apppage')
@section('title', \App\Support\Seo::texto($section1->content1, 70))
@section('description', \App\Support\Seo::texto($section2?->content1) ?: \App\Support\Seo::texto($section1->content1))
@section('og_image', $section1->img1 ? asset($section1->img1) : '')
@section('content')
<div class="hero" style="background-image: url({{ asset($section1->img1) }})">
  <div class="text-center text-white hero-text-block" style="width: 500px; font-size:45px">
    <div class="titulo f">{!! $section1->content1 !!}</div>
    <style>
      .f .h4{
        color: #FFF;
        text-align: center;
        font-size: 45px !important;
        font-style: normal;
        font-weight: 900 !important;
        line-height: normal;
      }
      .f p{
        color: #FFF !important;
        font-size: 40px !important;
        font-style: normal;
        font-weight: 300 !important;
        line-height: normal;
      }
    </style>
  </div>
</div>

<div class="px-[26px] mx-auto my-5 proyecto-section2-wrapper">
  <div class="flex justify-between section2-flex">
    <div class="col-sm-12 col-md-7 color-gray w-[608px] section2-left">
      @if($section2?->title1)<h1 class="text-black text-[48px] font-light leading-normal">{{ $section2->title1 }}</h1>@endif
      <p class="pt-[28px]">{!! $section2?->content1 !!}<p>
    </div>
    <style>

    </style>
    <div class="col-sm-12 col-md-5 section2-right">
      @if($section2?->img1)
      <img src="{{ asset($section2->img1) }}" alt="{{ $section2->title1 ?: trim(strip_tags($section1->content1)) }}" class="img-fluid section2-img w-full" style="height: 567px; border-radius:4px">
      @endif
    </div>
  </div>
</div>

<div class="bg-black py-[44px]">
  <div class="px-[26px] mx-auto px-4">
    <div class="flex flex-wrap text-white">

      <div class="w-full text-right">
        <div class="mb-12 ml-auto max-w-[350px] text-[48px] font-bold leading-tight section3-title-anim">
            {{ $section3->content1 ?? '' }}
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-[46px] w-full items-stretch section3-grid">
    @foreach ($section4s as $item)
    <div class="flex flex-col h-full overflow-hidden section3-card-anim">
        <img src="{{ asset($item->img1) }}" 
             class="w-full h-[348px] mb-4 rounded-[10px] object-cover" 
             alt="{{ trim(strip_tags($item->content1)) ?: trim(strip_tags($section1->content1)) }}">
        
        <div class="flex flex-col flex-grow">
            @if($item->title1)
                <h3 class="text-white text-[32px] font-semibold break-words">{{ $item->title1 }}</h3>
            @endif
            
            <div class="prose prose-invert max-w-none pb-[27px] text-white text-[20px] font-light leading-normal break-words">
                <div class="text-white">
                    {!! $item->content1 !!}
                </div>
            </div>

            <ul class="p-0 list-none flex flex-col mt-auto space-y-2">
                @if ($item->content2)
                <li>
                    <a href="{{ \App\Support\Enlace::web($item->content2) }}" target="_blank" rel="noopener" class="flex items-center no-underline text-white hover:text-gray-300 transition-colors">
                        <img src="/Icon1.svg" style="width: 16px !important; height: 16px !important; min-width: 16px !important; object-fit: contain !important;" class="mr-3" alt="icon"/>
                        <span class="text-[20px] font-light leading-normal break-all">{{ $item->content2 }}</span>
                    </a>
                </li>
                @endif

                @if ($item->content3)
                <li>
                    <a href="{{ \App\Support\Enlace::instagram($item->content3) }}" target="_blank" rel="noopener" class="flex items-center no-underline text-white hover:text-gray-300 transition-colors">
                                              <img src="/Icon5.svg" style="width: 16px !important; height: 16px !important; min-width: 16px !important; object-fit: contain !important;" class="mr-3" alt="icon"/>
  
                        <span class="text-[20px] font-light leading-normal break-all">{{ $item->content3 }}</span>
                    </a>
                </li>
                @endif

                @if ($item->content4)
                <li class="flex items-center text-white">
                                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 9 11" fill="none" class="mr-3">
  <path d="M4.33333 5.41667C4.63125 5.41667 4.88628 5.31059 5.09844 5.09844C5.31059 4.88629 5.41667 4.63125 5.41667 4.33333C5.41667 4.03542 5.31059 3.78038 5.09844 3.56823C4.88628 3.35608 4.63125 3.25 4.33333 3.25C4.03542 3.25 3.78038 3.35608 3.56823 3.56823C3.35608 3.78038 3.25 4.03542 3.25 4.33333C3.25 4.63125 3.35608 4.88629 3.56823 5.09844C3.78038 5.31059 4.03542 5.41667 4.33333 5.41667ZM4.33333 9.39792C5.43472 8.38681 6.25174 7.46823 6.78437 6.64219C7.31701 5.81615 7.58333 5.08264 7.58333 4.44167C7.58333 3.45764 7.26962 2.65191 6.64219 2.02448C6.01476 1.39705 5.24514 1.08333 4.33333 1.08333C3.42153 1.08333 2.65191 1.39705 2.02448 2.02448C1.39705 2.65191 1.08333 3.45764 1.08333 4.44167C1.08333 5.08264 1.34965 5.81615 1.88229 6.64219C2.41493 7.46823 3.23194 8.38681 4.33333 9.39792ZM4.33333 10.8333C2.87986 9.59653 1.79427 8.44774 1.07656 7.38698C0.358854 6.32622 0 5.34444 0 4.44167C0 3.0875 0.43559 2.00868 1.30677 1.20521C2.17795 0.401736 3.18681 0 4.33333 0C5.47986 0 6.48872 0.401736 7.3599 1.20521C8.23108 2.00868 8.66667 3.0875 8.66667 4.44167C8.66667 5.34444 8.30781 6.32622 7.5901 7.38698C6.8724 8.44774 5.78681 9.59653 4.33333 10.8333Z" fill="white"/>
</svg>
                    <span class="text-[20px] font-light leading-normal break-words">{{ $item->content4 }}</span>
                </li>
                @endif

                @if ($item->content6)
                <li>
                    <a href="tel:{{preg_replace('/\s+/', '', $item->content6)}}" class="flex items-center no-underline text-white hover:text-gray-300 transition-colors">
                                          <img src="/Icon3.svg" style="width: 16px !important; height: 16px !important; min-width: 16px !important; object-fit: contain !important;" class="mr-3" alt="icon"/> 
 
                        <span class="text-[20px] font-light leading-normal break-words">{{ $item->content6 }}</span>
                    </a>
                </li>
                @endif

                @if ($item->content7)
                <li>
                    <a href="mailto:{{ $item->content7 }}" class="flex items-center no-underline text-white hover:text-gray-300 transition-colors">
                                             <img src="/Icon4.svg" style="width: 16px !important; height: 16px !important; min-width: 16px !important; object-fit: contain !important;" class="mr-3" alt="icon"/>

                        <span class="text-[20px] font-light leading-normal break-all">{{ $item->content7 }}</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
    @endforeach
</div>

    </div>
  </div>
</div>
<div class="px-[26px] mx-auto py-5 proyecto-section5-wrapper">
  <div class="">
    <section class="card-carousel mb-5 carousel-anim-section" style="">
      @foreach ($section5s as $item)
      <img src="{{ asset($item->img1) }}" alt="{{ trim(strip_tags($section1->content1)) }}" class="img-fluid w-100 carousel-img" style="height: 784px">
      @endforeach
    </section>
  </div>

  @if(isset($productos) && $productos->count() > 0)
  @if($section6?->content1)
  <div class="mb-5 section6-title" style="font-size: 48px; line-height: 48px;">{!! $section6->content1 !!}</div>
  @endif

  <div class="relacionados-carousel proyecto-relacionados-carousel mb-10">
    @foreach($productos as $relatedProduct)
      @php
        $hasHover = !is_null($relatedProduct->inspirational_image_url);
      @endphp

      <div class="px-2 product-card-anim">
        <div class="card-image-wrapper position-relative {{ $hasHover ? 'has-hover' : '' }}" style="position: relative;">
          <a href="{{ url('/producto/' . $relatedProduct->first_child_id) }}" class="d-block text-decoration-none">
            <div class="card-image d-flex justify-content-center align-items-center" style="overflow: hidden; background: white !important;">
            @if($relatedProduct->pimcore_image_url)
              <img src="{{ $relatedProduct->pimcore_image_url }}" alt="{{ $relatedProduct->display_title }}" class="category-image-full img-1">

              @if($hasHover)
                <img src="{{ $relatedProduct->inspirational_image_url }}" alt="{{ $relatedProduct->display_title }}" class="category-image-full img-2" style="display: none;" loading="lazy">
              @endif
            @else
              <div class="no-image">Sin imagen</div>
            @endif
            </div>

            <div class="product-overlay"></div>
          </a>

          <div class="favorite-heart-wrapper" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
            <x-favorite-heart type="product" :id="$relatedProduct->id" />
          </div>
        </div>
        <p style="margin-top: 16px; font-size: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $relatedProduct->display_title }}</p>
      </div>
    @endforeach
  </div>
  @endif
</div>

@if ($proyecto)
<a href="/proyectos" class="d-flex align-items-center justify-content-center text-decoration-none" style="background-image: url({{ asset($proyecto->img2) }}); height:255px; background-size: cover; background-position: center; background-repeat: no-repeat;">
  <div class="text-center text-white">
    <div class="titulo text-[#fff] text-[48px]  leading-normal">{!! $proyecto->content2 !!}</div>
  </div>
</a>
@endif

@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('library/slick/slick.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('library/slick/slick-theme.css') }}">
<style>
  .hero {
    height: 505px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center
  }

  .proyecto-product-col {
    width: 272px;
    max-width: 272px;
    flex: 0 0 272px;
  }

  .card-image-wrapper {
    position: relative;
  }

  .card-image {
    height: 365px;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    position: relative;
    z-index: 1;
  }

  .card-image img {
    width: auto;
    height: 365px;
    object-fit: contain !important;
  }

  .card-image-wrapper.has-hover .card-image:hover img.img-1 { display: none !important; }
  .card-image-wrapper.has-hover .card-image:hover img.img-2 {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover !important;
  }

  .product-overlay {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    border-radius: 6px;
    background: rgba(0,0,0,0.1);
    pointer-events: none;
    z-index: 1;
  }

  .card-image-wrapper.has-hover:hover .product-overlay {
    background: transparent;
  }

  .category-image-full {
    width: 100%;
    height: auto;
    object-fit: contain;
  }

  .category-image-full.img-2 {
    object-fit: cover !important;
  }

  .no-image {
    color: #999;
    font-size: 14px;
  }

  .titulo p { font-size: 30px; line-height: 30px; }
  .titulo>* { color: white !important }

  .favorite-heart-btn {
    position: relative;
    z-index: 30;
    pointer-events: auto;
    cursor: pointer;
  }

  @keyframes proyecto-fadeInUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0);    }
  }
  @keyframes proyecto-fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }
  @keyframes proyecto-fadeInLeft {
    from { opacity: 0; transform: translateX(-22px); }
    to   { opacity: 1; transform: translateX(0);     }
  }
  @keyframes proyecto-fadeInRight {
    from { opacity: 0; transform: translateX(22px); }
    to   { opacity: 1; transform: translateX(0);    }
  }

  .hero-text-block     { animation: proyecto-fadeIn      0.6s ease both 0.1s;  }
  .section2-left       { animation: proyecto-fadeInLeft  0.55s ease both;       }
  .section2-right      { animation: proyecto-fadeInRight 0.55s ease both 0.15s; }
  .section3-title-anim { animation: proyecto-fadeIn      0.5s ease both 0.1s;  }
  .carousel-anim-section { animation: proyecto-fadeIn   0.5s ease both 0.2s;  }
  .section6-title      { animation: proyecto-fadeInUp   0.5s ease both 0.1s;  }

  .section3-card-anim { animation: proyecto-fadeInUp 0.45s ease both; }
  .section3-card-anim:nth-child(1) { animation-delay: 0.05s; }
  .section3-card-anim:nth-child(2) { animation-delay: 0.15s; }
  .section3-card-anim:nth-child(3) { animation-delay: 0.25s; }

  .product-card-anim { animation: proyecto-fadeInUp 0.4s ease both; }
  .product-card-anim:nth-child(1) { animation-delay: 0.04s; }
  .product-card-anim:nth-child(2) { animation-delay: 0.08s; }
  .product-card-anim:nth-child(3) { animation-delay: 0.12s; }
  .product-card-anim:nth-child(4) { animation-delay: 0.16s; }
  .product-card-anim:nth-child(5) { animation-delay: 0.20s; }
  .product-card-anim:nth-child(6) { animation-delay: 0.24s; }

  .proyecto-relacionados-carousel .slick-dots {
    bottom: -40px !important;
  }

  .proyecto-relacionados-carousel {
    margin-bottom: 60px !important;
  }

  .proyecto-relacionados-carousel .slick-dots li button {
    width: 10px !important;
    height: 10px !important;
    padding: 0 !important;
    border-radius: 50% !important;
    background-color: #D9D9D9 !important;
  }

  .proyecto-relacionados-carousel .slick-dots li button:before {
    content: '' !important;
  }

  .proyecto-relacionados-carousel .slick-dots li.slick-active button {
    background-color: #BC6935 !important;
  }

  .proyecto-relacionados-carousel .slick-slide {
    position: relative;
  }

  .proyecto-relacionados-carousel .slick-track {
    margin-left: 0 !important;
  }

  .proyecto-relacionados-carousel .card-image-wrapper {
    position: relative !important;
    overflow: visible !important;
  }

  .proyecto-relacionados-carousel .card-image {
    height: 365px;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }

  .proyecto-relacionados-carousel .card-image img.img-1 {
    display: block !important;
    opacity: 1;
  }

  .proyecto-relacionados-carousel .card-image-wrapper.has-hover .card-image:hover img.img-1 {
    display: none !important;
  }

  .proyecto-relacionados-carousel .card-image-wrapper.has-hover .card-image:hover img.img-2 {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover !important;
  }

  .proyecto-relacionados-carousel .card-image-wrapper:not(.has-hover) .card-image:hover img.img-1 {
    display: block !important;
  }

  .proyecto-relacionados-carousel .product-overlay {
    transition: background-color 0.3s ease !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-wrapper {
    width: auto !important;
    height: auto !important;
    display: inline-block !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn {
    position: relative;
    z-index: 100 !important;
    border: none !important;
    background: none !important;
    padding: 0 !important;
    cursor: pointer !important;
    display: inline-block !important;
    width: auto !important;
    height: auto !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn svg {
    display: block !important;
    width: 25px !important;
    height: 22px !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn .heart-outline {
    width: 25px !important;
    height: 22px !important;
    display: block !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn .heart-filled {
    width: 25px !important;
    height: 22px !important;
    display: none !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn[data-favorited="true"] .heart-outline {
    display: none !important;
  }

  .proyecto-relacionados-carousel .favorite-heart-btn[data-favorited="true"] .heart-filled {
    display: block !important;
  }

  @media (min-width: 1370px) {
    .card-image { height: 530px; }
    .card-image img { height: 530px; }
    .proyecto-relacionados-carousel .card-image { height: 530px; }
  }

  @media (max-width: 1199px) {
    .hero {
      height: 320px !important;
    }

    .hero-text-block {
      width: 100% !important;
      padding: 0 20px !important;
      font-size: 32px !important;
    }

    .proyecto-section2-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }

    .section2-flex {
      flex-direction: column !important;
    }

    .section2-left {
      width: 100% !important;
      max-width: 100% !important;
    }

    .section2-right {
      width: 100% !important;
      max-width: 100% !important;
      margin-top: 24px !important;
    }

    .section2-img {
      width: 100% !important;
      height: 340px !important;
      object-fit: cover !important;
    }

    .section3-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }

    .proyecto-section5-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }

    .carousel-img {
      height: 420px !important;
      object-fit: cover !important;
    }

    .section6-title {
      font-size: 36px !important;
      line-height: 40px !important;
    }

  }

  @media (max-width: 576px) {
    .hero {
      height: 240px !important;
    }

    .hero-text-block {
      font-size: 22px !important;
    }

    .section3-grid {
      grid-template-columns: repeat(1, 1fr) !important;
    }

    .section2-img {
      height: 240px !important;
    }

    .carousel-img {
      height: 260px !important;
    }

    .section6-title {
      font-size: 28px !important;
      line-height: 34px !important;
    }

  }
</style>
@endpush

@push('scripts')
<script src="{{ asset('library/slick/slick.js') }}" type="text/javascript" charset="utf-8"></script>
<script>
  $(document).ready(function(){
    $('.card-carousel').slick({
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      dots: true
    });

    $('.proyecto-relacionados-carousel').on('init', function() {
      checkMobileDotsProyecto();
    }).slick({
      slidesToShow: 4,
      slidesToScroll: 4,
      dots: true,
      arrows: true,
      infinite: false,
      responsive: [
        {
          breakpoint: 1200,
          settings: { slidesToShow: 3, slidesToScroll: 3 }
        },
        {
          breakpoint: 992,
          settings: { slidesToShow: 2, slidesToScroll: 2 }
        },
        {
          breakpoint: 768,
          settings: { slidesToShow: 1, slidesToScroll: 1 }
        }
      ]
    });

    function checkMobileDotsProyecto() {
      if ($(window).width() < 768) {
        const dots = $('.proyecto-relacionados-carousel .slick-dots li').length;
        $('.proyecto-relacionados-carousel .slick-dots').toggle(dots <= 10);
      } else {
        $('.proyecto-relacionados-carousel .slick-dots').show();
      }
    }

    $(window).on('resize', checkMobileDotsProyecto);
  });
</script>
@endpush
