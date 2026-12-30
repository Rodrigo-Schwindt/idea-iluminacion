<div class="mt-5" id="proyectos-section">
<div class="position-relative d-flex justify-content-center mb-5 proyectos-banner-wrap"
     style="background: linear-gradient(90deg, #D9D9D9 0%, #C5C5C5 100%); height:408px; overflow: hidden;">

    <div class="container-fluid p-0 proyectos-banner-text" style="padding-inline-start: 26px; width: 100%; z-index: 2;">
        <div class="h-100 d-flex align-items-center" style="padding-left: 73px;">
            <div style="max-width: 470px">
                @if($bannerProyectos->title1)
                <h1 class="text-black mb-3" style="font-size: 42px; font-weight: 300; line-height: 1.2;">
                  {{ $bannerProyectos->title1 }}
                </h1>
                @endif

                @if($bannerProyectos->content1)
                <div class="mb-4" style="color: #757575; font-size: 16px; font-weight: 300; line-height: 1.5;">
                  {!! $bannerProyectos->content1 !!}
                </div>
                @endif

                @if($bannerProyectos->content2)
                <a href="{{ $bannerProyectos->content3 ?? '#' }}"
                   target="_blank"
                   class="text-white px-4 py-2 text-decoration-none d-inline-block"
                   style="border-radius:20px; background-color: #00000099;">
                  {{ $bannerProyectos->content2 }}
                </a>
                @endif
            </div>
        </div>
    </div>

    @if($bannerProyectos->img1)
    <img alt="Mis proyectos" class="position-absolute object-fit-cover proyectos-banner-img"
         style="height: 408px; width: 50%; max-width: 600px; top: 0; right: 0; object-fit: cover; z-index: 1;"
         src="{{ asset($bannerProyectos->img1) }}"
         alt="">
    @endif
</div>

  @if ($misProyectos->count() > 0)
  <div class="px-[26px] mx-auto">
    <div class="mb-5 perf-anim">
      <h2 class="mb-3" style="font-size: 32px; font-weight: 500;">Último proyecto publicado</h2>
      <a href="/proyecto/{{ $misProyectos->first()->id }}" class="d-block text-decoration-none">
        <div style="height: 480px; 
                    background-image: url({{ asset($misProyectos->first()->img1) }}); 
                    background-repeat: no-repeat;
                    background-size: cover;
                    background-position: center;
                    border-radius: 4px;">
        </div>
        <div class="mt-3" style="color: #757575;">
          {!! $misProyectos->first()->content1 !!}
        </div>
      </a>
    </div>

    <div class="mb-5 perf-anim perf-anim-delay-1">
      <h2 class="mb-4" style="font-size: 32px; font-weight: 500;">Mis Proyectos</h2>
      <div class="row">
        @foreach ($misProyectos as $item)
        <div class="col-sm-12 col-md-6 mb-4 proyecto-item">
          <a href="/proyecto/{{ $item->id }}" class="d-block text-decoration-none">
            <img src="{{ asset($item->img1) }}" alt="{{ trim(strip_tags($item->content1)) }}"
                 class="img-fluid w-100 mb-2"
                 style="object-fit: cover; height: 371px; border-radius: 4px;">
            <div class="proyecto-content" style="color: #757575; text-align:left">
              {!! $item->content1 !!}
            </div>
            @if($item->tipo)
              <span class="badge bg-secondary mt-2">{{ $item->tipo }}</span>
            @endif
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </div>
  @else
  <div class="px-[26px] mx-auto">
    <div class="alert alert-info text-center py-5">
      <i class="fas fa-info-circle mb-3" style="font-size: 48px;"></i>
      <h3>No tienes proyectos asignados</h3>
      <p class="mb-0">Cuando te asignen proyectos, aparecerán aquí.</p>
    </div>
  </div>
  @endif
</div>

@push('css')
<style>
  @media (max-width: 1199px) {
    .proyectos-banner-wrap {
      height: 320px !important;
      position: relative;
    }
    .proyectos-banner-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.38);
      z-index: 3;
      pointer-events: none;
    }
    .proyectos-banner-img {
      width: 100% !important;
      max-width: 100% !important;
      height: 100% !important;
      top: 0 !important;
      right: 0 !important;
      left: 0 !important;
      object-fit: cover !important;
      z-index: 1 !important;
    }
    .proyectos-banner-text {
      position: absolute !important;
      inset: 0 !important;
      z-index: 4;
      display: flex !important;
      align-items: center !important;
      max-width: 100% !important;
    }
    .proyectos-banner-text .h-100 { padding-left: 24px !important; }
    .proyectos-banner-text h1 {
      font-size: 24px !important;
      color: #fff !important;
    }
    .proyectos-banner-text div[style*="color: #757575"] {
      color: rgba(255, 255, 255, 0.85) !important;
    }
    .proyectos-banner-text a { display: none !important; }

    #proyectos-section .max-w-\[1224px\] { padding: 0 12px; }

    #proyectos-section div[style*="height: 480px"] {
      height: 240px !important;
      background-size: cover !important;
    }
    #proyectos-section img[style*="height: 371px"] {
      height: 220px !important;
    }
  }
</style>
<style>
  /* Estilos para la sección de proyectos */
  .proyecto-item div * {
    text-align: left !important;
  }
  
  .proyecto-item .proyecto-content {
    display: flex;
    flex-direction: column;
    flex-wrap: wrap;
    align-items: flex-start;
  }
  
  .proyecto-item .proyecto-content h1,
  .proyecto-item .proyecto-content h2,
  .proyecto-item .proyecto-content h3,
  .proyecto-item .proyecto-content h4 {
    font-weight: bold;
  }
  
  .proyecto-item .proyecto-content * {
    font-size: 16px;
    margin-bottom: 0;
    margin-right: 5px;
  }
  
  /* Responsive para el banner */
  @media(max-width: 768px) {
    .position-relative.align-items-center > div {
      padding-left: 20px !important;
    }
    
    .position-relative.align-items-center img {
      max-width: 300px !important;
    }
    
    .position-relative.align-items-center h1 {
      font-size: 28px !important;
    }
  }
</style>
@endpush


@push('css')
    <style>
      .proyecto div *{
        text-align: left !important
      }
      .proyecto #content{
        display: flex
      }
      .proyecto #content *{
        margin-right: 5px;
      }
    </style>
@endpush