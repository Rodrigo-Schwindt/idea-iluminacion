@extends('layouts.apppage')
@section('title', 'Comparador de productos')
@section('content')
<div class="flex justify-center items-center comparador-top-banner" style="background: linear-gradient(90deg, #D9D9D9 0%, #C5C5C5 100%); height:505px">
  <div class="hero">
    <div class="mx-auto conntt">
      @if($section1->title1)
        <h4 class="pb-[40px] w-[1020px] comparador-top-title">{{ $section1->title1 }}</h4>
      @endif
      <p class="text-center">{!! $section1->content1 !!}</p>
    </div>
    <style>
      .conntt h4{
        color: #000;
        text-align: center;
        font-size: 42px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        letter-spacing: 12.6px;
      }
      .conntt p {
        color: #757575;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        letter-spacing: 1.6px;
      }
    </style>
    <div class="mt-5 text-center">
      <a href="#comparador" class="inline-block px-5 py-2 text-white rounded-[30px]"
        style="background-color: #00000099;">Comparar</a>
    </div>
  </div>
</div>

<div class="px-[26px] mx-auto pt-[98px]" id="comparador">
  <div class="flex flex-wrap gap-x-20 comparador-columns">
    @for ($i = 1; $i <= 3; $i++)
    <div class="w-full md:w-1/3 md:flex-1 min-w-0 comparador-col comparador-col-{{ $i }}">
      <select name="uso_{{ $i }}" class="w-full mb-3 filter-uso h-[41px] px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
        <option value="" selected>USO</option>
        @foreach($filterOptions['uso'] as $uso)
          <option value="{{ $uso }}">{{ $uso }}</option>
        @endforeach
      </select>

      <select name="aplicaciones_{{ $i }}" class="w-full mb-3 h-[41px] filter-aplicaciones px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
        <option value="" selected>APLICACIONES</option>
        @foreach($filterOptions['aplicaciones'] as $aplicacion)
          <option value="{{ $aplicacion }}">{{ $aplicacion }}</option>
        @endforeach
      </select>

      <div class="flex flex-wrap -mx-1 mb-3 items-stretch">
        <div class="w-full md:w-1/3 px-1">
          <select name="power_{{ $i }}" class="w-full mb-3 h-[52px] filter-power px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
            <option value="" selected>Pot.</option>
            @foreach($filterOptions['power'] as $power)
              <option value="{{ $power }}">{{ $power }}W</option>
            @endforeach
          </select>
        </div>
        <div class="w-full md:w-1/3 px-1">
          <select name="ip_{{ $i }}" class="w-full mb-3 h-[52px] filter-ip px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
            <option value="" selected>IP</option>
            @foreach($filterOptions['ip'] as $ip)
              <option value="{{ $ip }}">IP{{ $ip }}</option>
            @endforeach
          </select>
        </div>
        <div class="w-full md:w-1/3 px-1">
          <div class="relative">
            <select name="colorK_{{ $i }}" class="w-full mb-3 h-[52px] filter-colorK colorK-select px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
              <option value="" selected class="text-transparent"> </option>
              @foreach($filterOptions['colorK'] as $k)
                <option value="{{ $k }}">{{ $k }}K</option>
              @endforeach
            </select>
            <span class="colorK-placeholder">Temp.<br>color</span>
          </div>
        </div>
      </div>

      <select name="morfologia_{{ $i }}" class="w-full mb-3 h-[41px] filter-morfologia px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7]" data-column="{{ $i }}">
        <option value="" selected>MORFOLOGÍA</option>
        @foreach($filterOptions['morfologia'] as $morfologia)
          <option value="{{ $morfologia }}">{{ $morfologia }}</option>
        @endforeach
      </select>

      <div class="relative custom-product-select min-w-0 mb-5" data-column="{{ $i }}">
        <div class="custom-product-trigger w-full h-[41px] flex justify-between items-center overflow-hidden px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7] cursor-pointer" data-column="{{ $i }}">
          <span class="selected-product-text flex-1 min-w-0 text-[14px] truncate pr-2">SELECCIONAR PRODUCTO</span>
          <svg width="12" height="6" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg" class="product-arrow flex-shrink-0 transition-transform duration-300">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </div>
        <div class="product-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg border border-[#757575]" style="max-height: 250px; overflow-y: auto;">
          <div class="sticky top-0 bg-[#F7F7F7] p-2 border-b border-[#e5e7eb]">
            <input type="text" class="product-search w-full px-2 py-1 text-[13px] bg-white border border-[#e5e7eb] rounded-[4px] outline-none" placeholder="Buscar...">
          </div>
          <div class="product-options-list"></div>
          <div class="no-results hidden px-3 py-2 text-[#999] text-[13px]">No se encontraron resultados</div>
        </div>
      </div>

      <div class="product-display-{{ $i }} mt-4 hidden">
        <div class="comparison-product-title-wrap">
          <h4 class="comparison-product-title"></h4>
        </div>
        <div class="text-center">
          <img alt="Imagen del producto" class="product-image block mx-auto" style="max-width: 354px; height:186px; object-fit:contain">
        </div>

        <div class="product-colors pt-6">
          <ul class="flex justify-center p-0 list-none"></ul>
        </div>
        <div class="text-center mt-3">
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">Potencia</div>
            <div class="product-power text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">Lm</div>
            <div class="product-flux text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">Lm/W</div>
            <div class="product-lmw text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">UGR</div>
            <div class="product-ugr text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">ÁNGULO</div>
            <div class="product-angle text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">CRI</div>
            <div class="product-cri text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">SDCM</div>
            <div class="product-sdcm text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">IK</div>
            <div class="product-ik text-black text-[25px] font-bold leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">VOLTAJE</div>
            <div class="product-voltage text-black text-[25px] font-bold leading-normal">-</div>
          </div>
        </div>
        <div class="text-center mt-4">
          <a href="#" class="product-link no-underline px-4 py-[5px] rounded-[20px] inline-block" style="color: #BC6935; border: 1px solid #BC6935;">Ver más</a>
        </div>
      </div>
    </div>
    @endfor
  </div>


 
  

  

  <div id="proyectos-relacionados-section" class="px-[26px] mx-auto pt-5 clear-both" style="display: none;">
    <h2 class="mb-[24px] text-black text-[36px] font-light leading-normal max-[1999px]:px-4">Proyectos Relacionados</h2>
    <div id="related-projects-carousel" class="card-carousel relative"></div>
</div>
  
  <div id="inspiraciones-section" class="max-[1999px]:px-4" style="display: none;">
    <h2 class="my-3 text-black text-[36px] font-light leading-normal">Inspiración</h2>
    <div id="inspiraciones-carousel" class="inspiracion-carousel mb-10"></div>
  </div>
</div>

<div class="mt-5 relative comparador-cta-banner" style="background-color: #D9D9D9; height: 360px;">
  <div class="px-[26px] mx-auto flex flex-wrap  comparador-cta-row">
    <div class="w-full md:w-7/12 comparador-cta-text-col">
      <div class="w-3/4 mt-5 comparador-cta-text">
        @if($section2->title1)
          <h3 class="text-black text-[48px] font-normal  mb-3">{{ $section2->title1 }}</h3>
        @endif
        {!! $section2->content1 !!}
        <div class="mt-6 comparador-cta-button-wrap">
          <a href="/donde-comprar" class="px-4 py-2 text-white text-decoration-none w-fit comparador-cta-button"
             style="background-color: #00000099; border-radius:20px; display:inline-block;">
            IR
          </a>
        </div>
      </div>
    </div>
    <div class="w-full md:w-5/12 p-0 imagenPegada comparador-cta-media-wrap">
      <img src="{{ asset($section2->img1) }}" alt="Comparador de productos Idea Iluminación" style="height: 361px" class="w-full comparador-cta-media">
    </div>
  </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick-theme.css') }}" />
<link href="{{ asset('/library/lightbox2/lightbox.css') }}" rel="stylesheet" />
<style>
  .imagenPegada{
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
  }
  #proyectos-relacionados-section {
    z-index: 10;
    position: relative;
    margin-top: 50px;
}

.proyecto-card {
    position: relative; /* Vital para que el título no flote por cualquier lado */
    width: 284px;
    margin-bottom: 20px;
}

.proyecto-title {
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px; /* Evita que el texto largo se estire infinitamente */
    color: #FFF;
    text-shadow: 0px 0px 8px rgba(0,0,0,0.8);
    font-size: 18px; /* Reducido para evitar que se vea "gigante" */
    font-weight: 400;
    line-height: 1.2;
    pointer-events: none;
}

  select {
    background-color: #F7F7F7 !important;
    border: 1px solid #757575;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url('/img/vectorselect.svg');
    background-repeat: no-repeat;
    background-position: right 8px center;
    background-size: 12px;
    padding-right: 40px;
  }

  select:focus {
    border: 1px solid #757575;
    outline: none;
  }

  .custom-product-select .product-options::-webkit-scrollbar { width: 5px; }
  .custom-product-select .product-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .custom-product-select .product-search:focus { border-color: #BC6935 !important; outline: none; }
  .product-arrow.rotate-180 { transform: rotate(180deg); }

  .colorK-placeholder {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-75%);
    pointer-events: none;
    font-size: 14px;
    line-height: 1.2;
  }

  .colorK-select.has-value + .colorK-placeholder {
    display: none;
  }

  .product-colors {
    min-height: 70px;
  }

  .card-image {
    height: 365px;
    background-color: #DEDEDE;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px
  }

  .card-image img {
    height: 200px;
  }

  .card-image:hover .img-1 {
    display: none;
  }

  .card-image:hover .img-2 {
    display: block !important;
    height: 100%;
  }

  .slick-slide {
    margin: 0 5px;
  }

  /* Grid mode (4 o menos) */
  #related-projects-carousel.grid-mode {
    display: grid;
    grid-template-columns: repeat(auto-fill, 284px);
    gap: 24px;
    margin-bottom: 50px;
  }

  /* Carousel mode (más de 4) */
  #related-projects-carousel.carousel-mode {
    margin-bottom: 100px;
  }

  #related-projects-carousel.carousel-mode .proyecto-card {
    margin: 0 12px;
  }

  .proyecto-card {
    width: 284px;
  }

  .proyecto-img {
    width: 100%;
    height: 466px;
    object-fit: cover;
    border-radius: 5px;
    display: block;
  }

  .proyecto-title {
    position: absolute;
    bottom: 20px;
    left: 30px;
    color: #FFF;
    text-shadow: 0 0 8.1px #000;
    font-size: 22px;
    font-weight: 400;
    line-height: normal;
  }

  .proyecto-badge {
    position: absolute;
    top: 20px;
    right: 20px;
  }

  .color-selector-comparador {
    box-sizing: border-box;
  }

  .product-colors ul {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 0;
    list-style: none;
    margin: 0;
  }

  .product-colors ul li {
    flex-shrink: 0;
  }

  .comparison-product-title-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 56px;
    margin-bottom: 20px;
    padding: 0 12px;
    text-align: center;
  }

  .comparison-product-title {
    width: 100%;
    margin: 0;
    color: #000;
    font-size: 26px;
    font-weight: 400;
    line-height: 1.15;
    word-break: break-word;
  }

 

/* Si viene dentro de un div con clase específica */
.hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between {
  display: none !important;
}

/* Ocultar texto "Showing X to Y of Z results" */
.text-sm.text-gray-700.leading-5 {
  display: none !important;
}

/* MANTENER visible solo el nuestro */
nav[aria-label="Paginación de productos"] {
  display: block !important;
}

.pagination-comparador {
  display: flex !important;
}

  .pagination-comparador .dots {
    color: #757575;
    pointer-events: none;
    font-weight: 300;
  }

  .pagination-info {
    text-align: center;
    color: #757575;
    font-size: 14px;
    font-weight: 300;
    letter-spacing: 0.5px;
    margin-bottom: 20px;
  }

  .pagination-info strong {
    color: #000000;
    font-weight: 400;
  }

  /* Dots del carrusel */
  #related-projects-carousel.carousel-mode.slick-slider .slick-dots {
    bottom: -80px !important;
  }

  #related-projects-carousel.carousel-mode.slick-slider .slick-dots li button:before {
    content: '' !important;
    width: 21.524px !important;
    height: 21.524px !important;
    border: 1px solid #FFF !important;
    background: #D9D9D9 !important;
    border-radius: 50% !important;
    opacity: 1 !important;
  }

  #related-projects-carousel.carousel-mode.slick-slider .slick-dots li.slick-active button:before {
    background: #BC6935 ;
    border: 1px solid #FFF !important;
  }

  #related-projects-carousel.carousel-mode.slick-slider .slick-dots li button {
    width: 21.524px !important;
    height: 21.524px !important;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .pagination-comparador {
      gap: 4px;
      margin: 40px 0 30px 0;
    }
    
    .pagination-comparador a,
    .pagination-comparador span {
      min-width: 32px;
      height: 32px;
      font-size: 13px;
      padding: 0 8px;
    }
    
    .pagination-comparador li:not(.active):not(:first-child):not(:last-child):not(:nth-child(2)):not(:nth-last-child(2)) {
      display: none;
    }

    #related-projects-carousel.grid-mode {
      grid-template-columns: 1fr;
      justify-items: center;
    }
  }

  .inspiracion-carousel .slick-dots {
    bottom: -40px !important;
  }

  .inspiracion-carousel {
    margin-bottom: 60px !important;
  }

  .inspiracion-carousel .slick-dots li button:before {
    font-size: 10px;
    color: #D9D9D9;
    opacity: 1;
  }

  .inspiracion-carousel .slick-dots li.slick-active button:before {
    color: #BC6935 !important;
  }

  .inspiracion-carousel .slick-slide {
    position: relative;
  }

  .inspiracion-carousel .slick-track {
    margin-left: 0 !important;
  }

  .inspiracion-carousel .card-image {
    height: 365px;
    width: 272px !important;
    display: block !important;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }

  .inspiracion-carousel .card-image img {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .comparador-cta-button {
    transition: background-color 0.3s ease;
  }

  .comparador-cta-button:hover {
    background-color: #000 !important;
  }

  @media(max-width:992px) {
    .hero {
      width: 90%;
      margin: auto;
    }

    .imagenPegada{
      position: static
    }
  }

  @media (max-width: 767px) {
    .comparador-top-title {
      width: 100% !important;
      font-size: 30px !important;
      letter-spacing: 4px !important;
      padding-bottom: 16px !important;
    }

    .comparador-top-banner .conntt p {
      letter-spacing: 0.5px !important;
      font-size: 14px !important;
    }

    .comparador-columns {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px !important;
      padding-left: 10px;
      padding-right: 10px;
    }

    .comparador-col {
      width: 100% !important;
      min-width: 0 !important;
      flex: none !important;
    }

    .comparador-col-3 {
      display: none !important;
    }

    .comparador-col .text-\[25px\] {
      font-size: 18px !important;
    }

    .comparador-col .comparison-product-title-wrap {
      margin-bottom: 14px !important;
      padding: 0 4px !important;
    }

    .comparador-col .comparison-product-title {
      font-size: 18px !important;
      line-height: 1.2 !important;
    }

    .comparador-col .product-image {
      width: 140px !important;
      height: 140px !important;
    }

    .comparador-col .px-3 {
      padding-left: 8px !important;
      padding-right: 8px !important;
    }

    .comparador-cta-banner {
      height: 320px !important;
      margin-top: 20px !important;
      overflow: hidden;
    }

    .comparador-cta-row {
      position: relative;
      height: 320px;
      margin: 0 !important;
    }

    .comparador-cta-text-col {
      position: absolute;
      inset: 0;
      z-index: 3;
      width: 100% !important;
      display: flex;
      align-items: flex-end;
    }

    .comparador-cta-text {
      width: 100% !important;
      margin: 0 !important;
      padding: 20px !important;
    }

    .comparador-cta-button-wrap {
      margin-top: 16px !important;
    }

    .comparador-cta-text h3,
    .comparador-cta-text,
    .comparador-cta-text * {
      color: #fff !important;
    }

    .comparador-cta-text h3 {
      font-size: 32px !important;
      margin-bottom: 8px !important;
    }

    .comparador-cta-media-wrap {
      position: absolute !important;
      inset: 0;
      width: 100% !important;
      z-index: 1;
    }

    .comparador-cta-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    .comparador-cta-media {
      width: 100% !important;
      height: 320px !important;
      object-fit: cover !important;
    }
  }
</style>
@endpush

@push('scripts')
<script src="{{ asset('/library/lightbox2/lightbox-plus-jquery.js') }}"></script>
<script type="text/javascript" src="{{ asset('/library/slick/slick.min.js') }}"></script>

<script>
    // Variables Globales
    let selectedProducts = {1: null, 2: null, 3: null};
    let colorVariantsByColumn = {1: [], 2: [], 3: []};
    let productDataByColumn = {1: {}, 2: {}, 3: {}};
    let allProductsCache = null;
    const allProyectos = @json($proyectos);
    const initialRandomProducts = @json($randomProducts);

    function isTwoColumnMobile() {
        return window.innerWidth <= 767;
    }

    $(document).ready(function() {
        // Inicializar Carrusel de Proyectos
        $('.card-carousel').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            dots: true,
            responsive: [
                { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } }
            ]
        });

        // Configuración Lightbox
        lightbox.option({ 'resizeDuration': 200, 'wrapAround': true });

        // Ocultar paginadores extraños de otros componentes
        $('nav[role="navigation"]').each(function() {
            if ($(this).attr('aria-label') !== 'Paginación de productos') {
                $(this).closest('.mt-5').hide();
            }
        });

        $.ajax({
            url: '{{ route("filter.products.ajax") }}',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                allProductsCache = response.products;
                for (let i = 1; i <= 3; i++) {
                    updateProductSelect(i, allProductsCache);
                }
            }
        });

        // Cargar 3 productos aleatorios al inicio
        if (initialRandomProducts && initialRandomProducts.length > 0) {
            initialRandomProducts.forEach(function(product, index) {
                const column = index + 1;
                if (isTwoColumnMobile() && column === 3) return;
                selectedProducts[column] = product;
                displayProduct(column, product);
                loadColorVariants(column, product.id);
            });
            updateComparisonSection();
        }

        // Scroll suave en paginación
        $('.pagination-comparador a').on('click', function(e) {
            const href = $(this).attr('href');
            if (href && !href.startsWith('#')) {
                $('html, body').animate({
                    scrollTop: $('#comparador').offset().top - 100
                }, 400);
            }
        });
    });

    // --- FUNCIONES DEL COMPARADOR ---

    const originalFilterOptions = @json($filterOptions);

    function filterProducts(column, changedFilter) {
        const filters = {
            uso: $(`select[name="uso_${column}"]`).val(),
            aplicaciones: $(`select[name="aplicaciones_${column}"]`).val(),
            power: $(`select[name="power_${column}"]`).val(),
            ip: $(`select[name="ip_${column}"]`).val(),
            colorK: $(`select[name="colorK_${column}"]`).val(),
            morfologia: $(`select[name="morfologia_${column}"]`).val()
        };

        const cleanFilters = Object.fromEntries(
            Object.entries(filters).filter(([_, v]) => v != null && v !== '')
        );

        if (Object.keys(cleanFilters).length === 0) {
            resetFilterOptions(column);
            if (allProductsCache) {
                updateProductSelect(column, allProductsCache);
            } else {
                $.ajax({
                    url: '{{ route("filter.products.ajax") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        allProductsCache = response.products;
                        updateProductSelect(column, allProductsCache);
                    }
                });
            }
            return;
        }

        $.ajax({
            url: '{{ route("filter.products.ajax") }}',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', ...cleanFilters },
            beforeSend: function() {
                const $list = $(`.custom-product-select[data-column="${column}"] .product-options-list`);
                $list.html('<div class="px-3 py-2 text-[14px] text-[#999]">Cargando...</div>');
            },
            success: function(response) {
                updateProductSelect(column, response.products);
                updateAvailableFilters(column, response.availableFilters, changedFilter);
            },
            error: function() {
                const $list = $(`.custom-product-select[data-column="${column}"] .product-options-list`);
                $list.html('<div class="px-3 py-2 text-[14px] text-[#999]">Error al cargar</div>');
            }
        });
    }

    function updateAvailableFilters(column, available, changedFilter) {
        const filterMap = {
            uso: { selector: `select[name="uso_${column}"]`, label: 'USO' },
            aplicaciones: { selector: `select[name="aplicaciones_${column}"]`, label: 'APLICACIONES' },
            power: { selector: `select[name="power_${column}"]`, label: 'W', suffix: 'W' },
            ip: { selector: `select[name="ip_${column}"]`, label: 'IP', prefix: 'IP' },
            colorK: { selector: `select[name="colorK_${column}"]`, label: 'K', suffix: 'K' },
            morfologia: { selector: `select[name="morfologia_${column}"]`, label: 'MORFOLOGÍA' },
        };

        Object.keys(filterMap).forEach(function(key) {
            if (key === changedFilter) return;
            const conf = filterMap[key];
            const $sel = $(conf.selector);
            const currentVal = $sel.val();
            $sel.find('option:not(:first)').each(function() {
                const optVal = $(this).val();
                if (available[key] && available[key].map(String).includes(String(optVal))) {
                    $(this).prop('disabled', false).css('color', '');
                } else {
                    $(this).prop('disabled', true).css('color', '#ccc');
                }
            });
        });
    }

    function resetFilterOptions(column) {
        $(`select[data-column="${column}"]`).not(`select[name="product_${column}"]`).find('option').prop('disabled', false).css('color', '');
    }

    const PRODUCT_SELECT_TEXT_LIMIT = 38;

    function formatSelectedProductName(name) {
        const safeName = (name || '').trim();
        if (safeName.length <= PRODUCT_SELECT_TEXT_LIMIT) return safeName;
        return safeName.slice(0, PRODUCT_SELECT_TEXT_LIMIT).trimEnd() + '...';
    }

    function getComparadorProductTitle(product) {
        if (!product) return '';
        const data = product.pimcore_data || {};
        return (product.name || data.name || product.code || data.code || '').trim();
    }

    function syncComparadorTitleHeights() {
        const $allTitles = $('#comparador .comparador-columns .comparison-product-title-wrap');

        if (!$allTitles.length) return;

        $allTitles.css('height', 'auto');

        const $visibleTitles = $allTitles.filter(':visible');
        if (!$visibleTitles.length) return;

        let maxHeight = 0;

        $visibleTitles.each(function() {
            maxHeight = Math.max(maxHeight, $(this).outerHeight());
        });

        if (maxHeight > 0) {
            $visibleTitles.css('height', `${maxHeight}px`);
        }
    }

    let comparadorTitleResizeTimer = null;
    $(window).on('resize', function() {
        clearTimeout(comparadorTitleResizeTimer);
        comparadorTitleResizeTimer = setTimeout(syncComparadorTitleHeights, 120);
    });

    function updateProductSelect(column, products) {
        const $list = $(`.custom-product-select[data-column="${column}"] .product-options-list`);
        const $trigger = $(`.custom-product-select[data-column="${column}"] .selected-product-text`);
        productDataByColumn[column] = {};
        $list.empty();
        $trigger.text('SELECCIONAR PRODUCTO').css('color', '#9ca3af');
        if (!products || products.length === 0) {
            $list.append('<div class="px-3 py-2 text-[14px] text-[#999]">Sin productos</div>');
            return;
        }
        products.forEach(function(product) {
            productDataByColumn[column][product.id] = product;
            $list.append(`<div class="product-option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer text-[14px]" data-column="${column}" data-id="${product.id}">${product.name || ''}</div>`);
        });
    }

    function displayProduct(column, product) {
        const data = product.pimcore_data || {};
        const $display = $(`.product-display-${column}`);
        const imageUrl = product.pimcore_image_url || '/img/placeholder.png';
        const productTitle = getComparadorProductTitle(product);

        $display.find('.product-image').attr('src', imageUrl);
        $display.find('.comparison-product-title').text(productTitle);
        $display.find('.product-power').text(data.power ? data.power + 'W' : '-');
        $display.find('.product-flux').text(data.flux || '-');
        $display.find('.product-lmw').text(data.lmW ? (isNaN(parseFloat(data.lmW)) ? data.lmW : Math.round(parseFloat(data.lmW))) : '-');
        $display.find('.product-ugr').text(data.ugrValue || '-');
        $display.find('.product-angle').text(data.angle || '-');
        $display.find('.product-cri').text(data.criValue || '-');
        $display.find('.product-sdcm').text(data.sdcmValue || '-');
        $display.find('.product-ik').text(data.ikValue || '-');
        $display.find('.product-voltage').text(data.voltage || '-');
        $display.find('.product-link').attr('href', '/producto/' + product.id);

        $display.removeClass('hidden').show();
        syncComparadorTitleHeights();
        updateRelatedProjects();
        loadInspirations();
    }

    function loadColorVariants(column, productId) {
        $.ajax({
            url: `/api/comparador/color-variants/${productId}`,
            method: 'GET',
            success: function(response) {
                colorVariantsByColumn[column] = response.variants;
                displayColorDots(column, response.variants, productId);
                const activeVariant = response.variants.find(v => v.id == productId);
                if (activeVariant) {
                    const imageUrl = activeVariant.color_image || activeVariant.image;
                    if (imageUrl) {
                        $(`.product-display-${column} .product-image`).attr('src', imageUrl);
                        if (selectedProducts[column]) {
                            selectedProducts[column].pimcore_image_url = imageUrl;
                        }
                    }
                }
            }
        });
    }

    function displayColorDots(column, variants, currentProductId) {
        const $colorList = $(`.product-display-${column} .product-colors ul`);
        $colorList.empty();
        $(`.color-name-display-${column}`).remove();
        
        if (!variants || variants.length === 0) return;
        
        variants.forEach(variant => {
            const colorName = variant.color || 'N/A';
            const colorHex = getColorHex(colorName);
            const isActive = variant.id == currentProductId;
            
            $colorList.append(`
                <li class="inline-block mx-2">
                    <button onclick="changeProductColor(${column}, ${variant.id})" 
                            data-product-id="${variant.id}" 
                            class="color-selector-col-${column} w-[31px] h-[31px] rounded-full border-[3px]" 
                            style="background-color: ${colorHex}; border-color: ${isActive ? '#BC6935' : '#fff'};"
                            title="${colorName}">
                    </button>
                </li>
            `);
        });

        const activeVariant = variants.find(v => v.id == currentProductId);
        $(`.product-display-${column} .product-colors`).append(
            `<div class="color-name-display-${column} text-center mt-3 text-[14px] text-gray-700">${activeVariant ? activeVariant.color : 'N/A'}</div>`
        );
    }

    window.changeProductColor = function(column, variantId) {
        const variant = colorVariantsByColumn[column].find(v => v.id == variantId);
        if (!variant) return;

        const imageUrl = variant.color_image || variant.image || '/img/placeholder.png';
        selectedProducts[column] = {
            id: variant.id,
            pimcore_image_url: imageUrl,
            pimcore_data: variant.data
        };

        $(`.product-display-${column} .product-image`).attr('src', imageUrl);
        const variantTitle = getComparadorProductTitle({
            name: (variant.data && variant.data.name) || '',
            code: (variant.data && variant.data.code) || '',
            pimcore_data: variant.data || {}
        });
        if (variantTitle) {
            $(`.product-display-${column} .comparison-product-title`).text(variantTitle);
            syncComparadorTitleHeights();
        }
        updateComparisonSection();
        displayColorDots(column, colorVariantsByColumn[column], variantId);
    };

    function updateComparisonSection() {
        const products = Object.entries(selectedProducts)
            .filter(([col, p]) => p !== null && !(isTwoColumnMobile() && Number(col) === 3))
            .map(([_, p]) => p);
        let html = '';
        products.forEach((product, index) => {
            const data = product.pimcore_data || {};
            const imageUrl = product.pimcore_image_url || '/img/placeholder.png';
            const layout = (index % 2 === 0) ? 'order-first' : 'order-last';
            
            html += `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-[24px] mb-8">
                    <div class="text-center ${layout}">
                        <div class="p-4 h-[500px] bg-[#fff] rounded-lg">
                            <img src="${imageUrl}" alt="${String(product.name || 'Producto').replace(/"/g, '&quot;')}" class="h-full w-full object-contain">
                        </div>
                    </div>
                    <div>
                        ${getProductTables(data)}
                        <a href="/producto/${product.id}" class="inline-block mt-4 px-5 py-2 rounded-[30px]" style="color: #BC6935; border: 1px solid #BC6935;">Ver más</a>
                    </div>
                </div>`;
        });
        $('#productos-comparados').html(html);
    }

    function getProductTables(data) {
        return `
            <table class="w-full mb-4 text-[14px] border-collapse">
                <thead class="border-b-2 border-black"><tr><th colspan="2" class="text-left py-2">INFORMACIÓN TÉCNICA</th></tr></thead>
                <tbody>
                    <tr><td class="border-b py-1">CRI</td><td class="text-right border-b font-bold">${data.criValue || '-'}</td></tr>
                    <tr><td class="border-b py-1">IP</td><td class="text-right border-b font-bold">${data.ipValue || '-'}</td></tr>
                    <tr><td class="border-b py-1">IK</td><td class="text-right border-b font-bold">${data.ikValue || '-'}</td></tr>
                    <tr><td class="border-b py-1">SDCM</td><td class="text-right border-b font-bold">${data.sdcmValue || '-'}</td></tr>
                    <tr><td class="border-b py-1">VOLTAJE</td><td class="text-right border-b font-bold">${data.voltage || '-'}</td></tr>
                    <tr><td class="border-b py-1">LED</td><td class="text-right border-b font-bold">${data.Tech || '-'}</td></tr>
                </tbody>
            </table>
            <table class="w-full text-[14px] border-collapse">
                <thead class="border-b-2 border-black"><tr><th colspan="2" class="text-left py-2">INFORMACIÓN GENERAL</th></tr></thead>
                <tbody>
                    <tr><td class="border-b py-1">USO</td><td class="text-right border-b font-bold">${data.use || '-'}</td></tr>
                    <tr><td class="border-b py-1">MEDIDAS</td><td class="text-right border-b font-bold">${data.dimensions || '-'}</td></tr>
                    <tr><td class="border-b py-1">COLOR</td><td class="text-right border-b font-bold">${data.color || '-'}</td></tr>
                </tbody>
            </table>`;
    }

    function updateRelatedProjects() {
        const categoryIds = new Set();
        Object.values(selectedProducts).forEach(p => { if (p && p.product_category_id) categoryIds.add(p.product_category_id); });
        
        const related = allProyectos.filter(proy => proy.product_category_ids.some(id => categoryIds.has(id)));
        
        if (related.length > 0) {
            $('#proyectos-relacionados-section').show();
            renderRelatedProjects(related);
        } else {
            $('#proyectos-relacionados-section').hide();
        }
    }

    function renderRelatedProjects(proyectos) {
    const $container = $('#related-projects-carousel');
    if ($container.hasClass('slick-initialized')) $container.slick('unslick');
    $container.empty().removeClass('grid-mode carousel-mode');

    proyectos.forEach(p => {
        // Limpiamos el título de etiquetas HTML por si viene con <h4> o similar
        let rawTitle = p.nombre || '';
        let cleanTitle = rawTitle.replace(/<\/?[^>]+(>|$)/g, ""); 

        $container.append(`
            <div class="proyecto-card relative">
                <a href="/proyecto/${p.id}" class="block w-full h-full">
                    ${p.img1 ? `<img src="${p.img1}" alt="${cleanTitle}" class="proyecto-img w-full h-[466px] object-cover rounded-md">` : ''}
                    <div class="proyecto-title">${cleanTitle}</div>
                </a>
            </div>`);
    });

    if (proyectos.length > 4) {
        $container.addClass('carousel-mode').slick({ 
            slidesToShow: 4, 
            dots: true,
            arrows: true,
            responsive: [{ breakpoint: 1024, settings: { slidesToShow: 1 } }]
        });
    } else {
        $container.addClass('grid-mode flex flex-wrap gap-6 justify-center');
    }
}

    function getColorHex(name) {
        const colors = @json(\App\Models\ColorConfig::getMap());
        const defaultColorHex = '#CCCCCC';
        return colors[name] || defaultColorHex;
    }

    function loadInspirations() {
        const productIds = Object.values(selectedProducts).filter(p => p !== null).map(p => p.id);
        if (productIds.length === 0) {
            $('#inspiraciones-section').hide();
            return;
        }

        $.ajax({
            url: '/api/comparador/inspirations',
            method: 'GET',
            data: { product_ids: productIds },
            success: function(response) {
                const inspirations = response.inspirations || [];
                if (inspirations.length === 0) {
                    $('#inspiraciones-section').hide();
                    return;
                }

                const $carousel = $('#inspiraciones-carousel');
                if ($carousel.hasClass('slick-initialized')) {
                    $carousel.slick('unslick');
                }
                $carousel.empty().removeClass('inspiracion-grid-mode');

                if (inspirations.length < 4) {
                    inspirations.forEach(function(insp) {
                        $carousel.append(`
                            <div class="inspiracion-grid-item">
                                <a href="/${insp.image}" data-lightbox="inspiracion-comparador" class="d-block card-image" style="overflow: hidden;">
                                    <div style="height: 365px; overflow: hidden;">
                                        <img src="/${insp.image}" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="${insp.title || 'Inspiración Idea Iluminación'}">
                                    </div>
                                </a>
                            </div>
                        `);
                    });
                    $carousel.addClass('inspiracion-grid-mode');
                } else {
                    inspirations.forEach(function(insp) {
                        $carousel.append(`
                            <div class="inspiracion-slide-item">
                                <a href="/${insp.image}" data-lightbox="inspiracion-comparador" class="d-block card-image" style="overflow: hidden;">
                                    <div style="height: 365px; overflow: hidden;">
                                        <img src="/${insp.image}" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="${insp.title || 'Inspiración Idea Iluminación'}">
                                    </div>
                                </a>
                            </div>
                        `);
                    });

                    $carousel.slick({
                        slidesToShow: 4,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true,
                        infinite: false,
                        responsive: [
                            { breakpoint: 1200, settings: { slidesToShow: 3 } },
                            { breakpoint: 992, settings: { slidesToShow: 2 } },
                            { breakpoint: 768, settings: { slidesToShow: 1 } }
                        ]
                    });
                }

                $('#inspiraciones-section').show();
            }
        });
    }

    // Listeners
    $('.filter-uso').on('change', function() { filterProducts($(this).data('column'), 'uso'); });
    $('.filter-aplicaciones').on('change', function() { filterProducts($(this).data('column'), 'aplicaciones'); });
    $('.filter-power').on('change', function() { filterProducts($(this).data('column'), 'power'); });
    $('.filter-ip').on('change', function() { filterProducts($(this).data('column'), 'ip'); });
    $('.filter-colorK').on('change', function() {
        if ($(this).val()) {
            $(this).addClass('has-value');
        } else {
            $(this).removeClass('has-value');
        }
        filterProducts($(this).data('column'), 'colorK');
    });
    $('.filter-morfologia').on('change', function() { filterProducts($(this).data('column'), 'morfologia'); });

    $(document).on('click', '.custom-product-trigger', function(e) {
        e.stopPropagation();
        const col = $(this).data('column');
        const $dropdown = $(`.custom-product-select[data-column="${col}"] .product-options`);
        const $arrow = $(`.custom-product-select[data-column="${col}"] .product-arrow`);
        const isOpen = !$dropdown.hasClass('hidden');
        $('.product-options').addClass('hidden');
        $('.product-arrow').removeClass('rotate-180');
        if (!isOpen) {
            $dropdown.removeClass('hidden');
            $arrow.addClass('rotate-180');
            const $search = $dropdown.find('.product-search');
            $search.val('').focus();
            $dropdown.find('.product-option').show();
            $dropdown.find('.no-results').addClass('hidden');
        }
    });

    $(document).on('input', '.product-search', function() {
        const query = $(this).val().toLowerCase();
        const $container = $(this).closest('.product-options');
        let hasVisible = false;
        $container.find('.product-option').each(function() {
            const match = $(this).text().toLowerCase().includes(query);
            $(this).toggle(match);
            if (match) hasVisible = true;
        });
        $container.find('.no-results').toggleClass('hidden', hasVisible || !query);
    });

    $(document).on('click', '.product-search', function(e) { e.stopPropagation(); });

    $(document).on('click', '.product-option', function(e) {
        e.stopPropagation();
        const col = $(this).data('column');
        const productId = $(this).data('id');
        const product = productDataByColumn[col] && productDataByColumn[col][productId];
        if (!product) return;
        const selectedName = $(this).text().trim();
        $(`.custom-product-select[data-column="${col}"] .selected-product-text`).text(formatSelectedProductName(selectedName)).css('color', '#333');
        $(`.custom-product-select[data-column="${col}"] .product-options`).addClass('hidden');
        $(`.custom-product-select[data-column="${col}"] .product-arrow`).removeClass('rotate-180');
        if (isTwoColumnMobile() && Number(col) === 3) return;
        selectedProducts[col] = product;
        displayProduct(col, product);
        loadColorVariants(col, product.id);
        updateComparisonSection();
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.custom-product-select').length) {
            $('.product-options').addClass('hidden');
            $('.product-arrow').removeClass('rotate-180');
        }
    });

</script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: { montserrat: ['Montserrat', 'sans-serif'], inter: ['Inter', 'sans-serif'] }
            }
        }
    }
</script>
@endpush
