@if(isset($proyectosRelacionados) && $proyectosRelacionados->isNotEmpty())
<div class="proyectos-producto-section prod-anim">
  <h2 class="text-black text-[36px] max-[1199px]:text-[24px] font-light leading-normal pb-[16px]">Proyectos</h2>

  <div class="proyectos-producto-wrap">
    <div class="proyectos-producto-carousel">
      @foreach($proyectosRelacionados as $proyectoRelacionado)
        @php
          $lineasProyecto = collect(preg_split('/\R/', html_entity_decode(strip_tags(preg_replace('#<br\s*/?>|</(p|div|h[1-6])>#i', "\n", $proyectoRelacionado->content1 ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8')))
              ->map(fn ($linea) => trim(preg_replace('/\s+/u', ' ', $linea)))
              ->filter()
              ->values();
          $nombreProyecto = $lineasProyecto->first() ?? '';
          $autorProyecto = $lineasProyecto->slice(1)->implode(' · ');
        @endphp
        <div>
          <a href="/proyecto/{{ $proyectoRelacionado->id }}" class="proyectos-producto-slide">
            <img src="{{ asset($proyectoRelacionado->img1) }}" alt="{{ $nombreProyecto }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
            @if($nombreProyecto !== '')
              <span class="proyectos-producto-nombre">
                {{ $nombreProyecto }}
                @if($autorProyecto !== '')
                  <span class="proyectos-producto-autor">{{ $autorProyecto }}</span>
                @endif
              </span>
            @endif
          </a>
        </div>
      @endforeach
    </div>

    @if($proyectosRelacionados->count() > 1)
      <button type="button" class="proyectos-producto-flecha proyectos-producto-prev" aria-label="Proyecto anterior">
        <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L2 10L10 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <button type="button" class="proyectos-producto-flecha proyectos-producto-next" aria-label="Proyecto siguiente">
        <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 2L10 10L2 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    @endif
  </div>
</div>

@push('css')
<style>
  .proyectos-producto-section {
    margin-top: 40px;
    margin-bottom: 60px;
  }

  .proyectos-producto-wrap {
    position: relative;
    border-radius: 6px;
    overflow: hidden;
  }

  .proyectos-producto-carousel:not(.slick-initialized) > div:not(:first-child) {
    display: none;
  }

  .proyectos-producto-slide {
    position: relative;
    display: block;
    height: clamp(280px, 42vw, 640px);
    text-decoration: none;
  }

  .proyectos-producto-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .proyectos-producto-slide::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0.15) 30%, rgba(0, 0, 0, 0) 55%);
    pointer-events: none;
  }

  .proyectos-producto-nombre {
    position: absolute;
    left: 30px;
    bottom: 24px;
    right: 30px;
    z-index: 1;
    color: #fff;
    font-size: 22px;
    font-weight: 600;
    line-height: 1.2;
  }

  .proyectos-producto-autor {
    display: block;
    margin-top: 4px;
    font-size: 15px;
    font-weight: 400;
    opacity: 0.9;
  }

  .proyectos-producto-flecha {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
    width: 44px;
    height: 44px;
    border: none;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.85);
    color: #111;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.2s ease, background 0.2s ease;
  }

  .proyectos-producto-flecha:hover {
    background: #fff;
  }

  .proyectos-producto-prev {
    left: 20px;
  }

  .proyectos-producto-next {
    right: 20px;
  }

  .proyectos-producto-wrap:hover .proyectos-producto-flecha,
  .proyectos-producto-flecha:focus-visible {
    opacity: 1;
  }

  @media (hover: none) {
    .proyectos-producto-flecha {
      opacity: 1;
      width: 36px;
      height: 36px;
    }
  }

  @media (max-width: 767px) {
    .proyectos-producto-section {
      margin-top: 30px;
      margin-bottom: 40px;
    }

    .proyectos-producto-nombre {
      left: 16px;
      bottom: 14px;
      font-size: 17px;
    }

    .proyectos-producto-autor {
      font-size: 13px;
    }

    .proyectos-producto-prev {
      left: 10px;
    }

    .proyectos-producto-next {
      right: 10px;
    }
  }
</style>
@endpush

@if($proyectosRelacionados->count() > 1)
@push('scripts')
<script>
  $(document).ready(function () {
    const $carrusel = $('.proyectos-producto-carousel');
    const $contenedor = $carrusel.closest('.proyectos-producto-wrap');

    $carrusel.slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 5000,
      speed: 600,
      infinite: true,
      dots: false,
      arrows: true,
      prevArrow: $contenedor.find('.proyectos-producto-prev'),
      nextArrow: $contenedor.find('.proyectos-producto-next'),
      pauseOnHover: true,
      swipe: true,
      draggable: true,
    });
  });
</script>
@endpush
@endif
@endif
