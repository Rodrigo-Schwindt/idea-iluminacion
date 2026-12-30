<div class="px-[26px] mx-auto pt-[73px]">
  <a href="#" class="p-4 d-flex flex-column justify-content-between text-decoration-none mb-[42px] relative mi-perfil-hero-link perf-anim"
    style="background-image: url({{$section1->img1}}); height:482px; background-repeat: no-repeat; background-size: cover;">
    <div class="text-white text-white text-[36px] font-medium leading-normal z-1">
      <h3>{{ $section1->content1 }}</h3>
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/30"></div>

    <div class="text-white fuego  z-1">
      @if($section1->title1)
        <h4 class="text-white mb-2" style="font-weight: 600;">{{ $section1->title1 }}</h4>
      @endif
      {!! $section1->content2 !!}
    </div>
  </a>
  <style>
    .fuego :first-child {
      color: #FFF;
font-size: 36px;
font-style: normal;
font-weight: 600;
line-height: normal;
    }
    .fuego :last-child {
      color: #FFF;
font-size: 16px;
font-style: normal;
font-weight: 400;
line-height: normal;
    }
    </style>
  <div class="mb-4 perf-anim">
    @if (false)
    <h1 class="mb-4">Mis Proyectos</h1>
    @endif
    <div class="row">
      <div class="col-sm-12 col-md-6 mb-5 proyecto" style="cursor:pointer;" role="button" tabindex="0" onclick="cambiarTab('tabs-2')" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); cambiarTab('tabs-2'); }">
        @if (count($misProyectos))
          <img src="{{ asset($misProyectos[0]->img1) }}" alt="Mis proyectos" style="height: 370px; border-radius: 10px; "
            class="img-fluid w-100">
          <div id="content" class="tituloProyecto" style="display: flex; align-items:center; color: #757575; margin-top: 10px;">{!!
            $misProyectos[0]->content1 !!}</div>
        @elseif($section2->img1)
          <img src="{{ asset($section2->img1) }}" alt="Mis proyectos" style="height: 370px; border-radius: 10px; object-fit: cover;"
            class="img-fluid w-100">
        @endif
      </div>
      <div class="col-sm-12 col-md-6 mb-5">
<div class="mx-auto">
    <div class="py-5 min-h-[370px] flex flex-col" style="background-color: #F7F7F7; padding: 20px; border-radius: 10px;">
        
        @if($section2->title1)
            <h4 class="mb-2 text-black text-[40px] font-normal leading-normal">{{ $section2->title1 }}</h4>
        @endif

        <div class="mb-4">
            {!! $section2->content1 !!}
        </div>

        <a href="/comparador" class="mt-auto px-4 py-2 text-white text-decoration-none w-fit"
           style="background-color: #00000099; border-radius:20px;">
            Ver más
        </a>
        
    </div>
</div>
      </div>
      @if (false)
      <div class="col-sm-12 col-md-6 offset-md-6">
        <h1 class="mb-4">Mis Tableros</h1>
      </div>
      @endif
      <div class="col-sm-12 col-md-6">
<div class="py-5 min-h-[370px] flex flex-col" style="background-color: #F7F7F7; padding: 20px; border-radius: 10px;">
  
  <div class="flex-1 flex flex-col" style="max-width: 450px">
    
    @if($section3->title1)
      <h4 class="mb-2 text-black text-[40px] font-normal leading-normal" style="font-weight: 600;">{{ $section3->title1 }}</h4>
    @endif
    
    <div class="mb-4">
      {!! $section3->content1 !!}
    </div>

    <a href="#tabs-4" onclick="cambiarTab('tabs-4'); return false;" class="mt-auto px-4 py-2 text-white text-decoration-none w-fit"
      style="background-color: #00000099; border-radius:20px;">
      Ver más
    </a>

  </div>
</div>
      </div>
      @php
        $firstFolder = $folders->first();
        $firstFolderImages = $firstFolder ? $firstFolder->getFolderImages() : [];
      @endphp

      @if($firstFolder)
      <div class="col-sm-12 col-md-6">
        <button type="button" class="mi-perfil-folder-contain w-100 border-0 p-0 text-start" onclick="cambiarTab('tabs-4')" aria-label="Ver mis tableros">
          @if(count($firstFolderImages) === 1)
            <div class="mi-perfil-folder-cell w-100 h-100">
              <img src="{{ $firstFolderImages[0] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
            </div>
          @elseif(count($firstFolderImages) === 2)
            <div class="mi-perfil-folder-grid mi-perfil-folder-grid-2 grid grid-cols-2 gap-0 h-100">
              <div class="mi-perfil-folder-cell">
                <img src="{{ $firstFolderImages[0] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
              </div>
              <div class="mi-perfil-folder-cell">
                <img src="{{ $firstFolderImages[1] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
              </div>
            </div>
          @elseif(count($firstFolderImages) >= 3)
            <div class="mi-perfil-folder-grid mi-perfil-folder-grid-3 grid grid-cols-2 grid-rows-2 gap-0 h-100">
              <div class="mi-perfil-folder-cell row-span-2">
                <img src="{{ $firstFolderImages[0] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
              </div>
              <div class="mi-perfil-folder-cell">
                <img src="{{ $firstFolderImages[1] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
              </div>
              <div class="mi-perfil-folder-cell">
                <img src="{{ $firstFolderImages[2] }}" class="w-100 h-100 object-contain" alt="{{ $firstFolder->name }}">
              </div>
            </div>
          @else
            <div class="w-100 h-100 flex items-center justify-center">
              <i class="fa-solid fa-folder text-[80px] text-[#BC6935]"></i>
            </div>
          @endif
        </button>
      </div>
      @elseif($section3->img1)
      <div class="col-sm-12 col-md-6">
        <button type="button" class="mi-perfil-folder-contain w-100 border-0 p-0 text-start" onclick="cambiarTab('tabs-4')" aria-label="Ver mis tableros">
          <div class="mi-perfil-folder-cell w-100 h-100">
            <img src="{{ asset($section3->img1) }}" alt="Idea Iluminación" class="img-fluid w-100 h-100">
          </div>
        </button>
      </div>
      @endif

    </div>
  </div>

</div>
<div class="mt-5 position-relative h-[362px] mi-perfil-bottom-banner" style="background-color: #D9D9D9;">
  <div class="px-[26px] mx-auto row p-0">
    <div class="col-sm-12 col-md-7 mi-perfil-bottom-text">
      <div class=" mt-5 agua">
        @if($section4->title1)
          <h4 class="mb-2 text-black text-[48px] font-normal leading-normal" style="">{{ $section4->title1 }}</h4>
        @endif
        <div class="text-[#757575] text-[20px] font-normal leading-normal">{!! $section4->content1 !!}</div>
        <div class="mt-12">
          <a href="#tabs-5" onclick="cambiarTab('tabs-5'); return false;" class="px-4 py-2 text-white text-decoration-none w-fit"
             style="background-color: #00000099; border-radius:20px; display:inline-block;">
            IR
          </a>
        </div>
      </div>
    </div>
    <div class="col-sm-12 col-md-5 p-0 imagenPegada mi-perfil-bottom-img" style="overflow: hidden">
      <img src="{{ asset($section4->img1) }}" alt="Idea Iluminación" style="height: 361px" class="w-100 img-fluid">
    </div>
  </div>
</div>
<style>
  .agua p{
    color: #757575;
font-size: 20px;
font-style: normal;
font-weight: 400;
line-height: normal;}
    </style>

@push('css')
<style>
  @media (max-width: 1199px) {
    .mi-perfil-hero-link { height: 240px !important; }

    .mi-perfil-bottom-banner {
      height: 320px !important;
      position: relative;
      overflow: hidden;
    }
    .mi-perfil-bottom-banner::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.38);
      z-index: 2;
      pointer-events: none;
    }
    .mi-perfil-bottom-banner > .row {
      position: absolute !important;
      inset: 0 !important;
      margin: 0 !important;
      max-width: 100% !important;
      width: 100% !important;
    }
    .mi-perfil-bottom-img {
      position: absolute !important;
      inset: 0 !important;
      width: 100% !important;
      height: 100% !important;
      z-index: 1;
      padding: 0 !important;
      overflow: visible !important;
    }
    .mi-perfil-bottom-img img {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
    }
    .mi-perfil-bottom-text {
      position: absolute !important;
      inset: 0 !important;
      z-index: 3;
      width: 100% !important;
      max-width: 100% !important;
      padding: 24px !important;
      display: flex !important;
      align-items: center !important;
    }
    .mi-perfil-bottom-text .agua { margin-top: 0 !important; }
    .mi-perfil-bottom-text .agua h4 {
      font-size: 22px !important;
      color: #fff !important;
    }
    .mi-perfil-bottom-text .agua p,
    .mi-perfil-bottom-text .agua > div {
      color: rgba(255, 255, 255, 0.85) !important;
      font-size: 15px !important;
    }

    #tabs .tab-pane.active { padding: 0 12px; }

    .mi-perfil-hero-link .text-white.text-\[36px\] { font-size: 22px !important; }

    .col-sm-12.col-md-6.mb-5 .py-5 { padding-top: 28px !important; padding-bottom: 28px !important; }
    .col-sm-12.col-md-6.mb-5 .py-5 h4 { font-size: 26px !important; }
  }
</style>
<style>
  .tituloProyecto>p {
    margin-right: 3px;
    margin-bottom: 0;
  }

  #content * {
    margin-bottom: 0;
    font-size: 16px !important
  }

  .mi-perfil-folder-cover,
  .mi-perfil-folder-contain {
    height: 370px;
    border-radius: 10px;
    overflow: hidden;
    background-color: transparent;
    cursor: pointer;
    display: block;
  }

  .mi-perfil-folder-cover img {
    object-fit: cover !important;
  }

  .mi-perfil-folder-contain img {
    object-fit: contain !important;
    object-position: center center !important;
    display: block;
    margin: auto;
    transition: transform 0.3s ease;
  }

  .mi-perfil-folder-cell {
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .mi-perfil-folder-cell:hover img {
    transform: scale(1.1);
  }

  .mi-perfil-folder-grid {
    position: relative;
  }

  .mi-perfil-folder-grid::before,
  .mi-perfil-folder-grid-3::after {
    content: '';
    position: absolute;
    background-color: #c4c4c4;
    pointer-events: none;
    z-index: 2;
  }

  .mi-perfil-folder-grid::before {
    top: 0;
    bottom: 0;
    left: 50%;
    width: 4px;
    transform: translateX(-50%);
  }

  .mi-perfil-folder-grid-3::after {
    top: 50%;
    right: 0;
    left: 50%;
    height: 4px;
    transform: translateY(-50%);
  }
</style>

@endpush
