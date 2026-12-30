@extends('layouts.apppage')
@section('title', 'Proyectos')
@section('content')

<div class="position-relative" style="background-color: #D9D9D9;">
  <div class="flex justify-beetwen px-[26px] mx-auto hero-outer-container" style="height:505px">
    <div class=" flex items-center f ">
      <div class="hero letter-spacing pt-4 pl-[80px] hero-anim">
        @if($proyecto->title1)<h1 class="text-black text-[28px] lg:text-[42px] font-normal leading-normal tracking-100 pb-[24px]">{{ $proyecto->title1 }}</h1>@endif
        <p class="text-[#757575] text-[15px] font-light leading-normal w-[480px]">{!! nl2br(e(strip_tags(str_replace(['</p>', '<br>', '<br />'], "\n", $proyecto->content1)))) !!}</p>
      </div>
    </div>
 
    <div class="imagenPegada hero-img-anim">
      <img src="{{ asset($proyecto->img1) }}" alt="Proyectos Idea Iluminación"
        style="width: 100%; height: 100%; object-fit: cover; object-position: var(--hero-crop-x, 40%) center; display: block;">
    </div>
  </div>
</div>

<div class="px-[26px] mx-auto my-5 proyectos-content-wrapper">
<form method="GET" action="{{ route('proyectos') }}" id="filterForm" class="row" style="position: relative; z-index: 10;">
    <div class="col-sm-12 col-md-4 mb-3 filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">{{ request('tipo') ?: 'TIPO' }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="tipo" value="{{ request('tipo') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">TIPO</div>
                @foreach($tipos as $tipo)
                    <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer {{ request('tipo') == $tipo ? 'bg-[#BC6935] text-white' : '' }}" data-value="{{ $tipo }}">{{ $tipo }}</div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-4 mb-3 filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">{{ request('producto') ? ($productos->firstWhere('id', request('producto'))->display_title ?? 'PRODUCTO') : 'PRODUCTO' }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="producto" value="{{ request('producto') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none" data-searchable="true">
                <div class="search-box sticky top-0 bg-[#F7F7F7] p-2 border-b border-[#e5e7eb]">
                    <input type="text" class="search-input w-full px-2 py-1 text-[13px] bg-white border border-[#e5e7eb] rounded-[4px] outline-none focus:border-[#BC6935]" placeholder="Buscar...">
                </div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">PRODUCTO</div>
                @foreach($productos as $prod)
                    <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer {{ request('producto') == $prod->id ? 'bg-[#BC6935] text-white' : '' }}" data-value="{{ $prod->id }}">{{ $prod->display_title }}</div>
                @endforeach
                <div class="no-results hidden px-3 py-2 text-[#999] text-[13px]">No se encontraron resultados</div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-4 mb-3 filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">{{ request('orden') == 'desc' ? 'Más recientes' : (request('orden') == 'asc' ? 'Más antiguos' : 'ORDENAR') }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="orden" value="{{ request('orden') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] border-none rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white border-none cursor-pointer" data-value="">ORDENAR</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white border-none cursor-pointer {{ request('orden') == 'desc' ? 'bg-[#BC6935] text-white' : '' }}" data-value="desc">Más recientes</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white border-none cursor-pointer {{ request('orden') == 'asc' ? 'bg-[#BC6935] text-white' : '' }}" data-value="asc">Más antiguos</div>
            </div>
        </div>
    </div>
</form>

  <div class="row my-[84px] proyectos-row">
    @if (count($proyectoDestacados))
    <p class="text-black text-right pb-2 text-[22px] font-normal leading-normal">Proyecto Destacado</p>
    @foreach ($proyectoDestacados as $item)
    <div class="col-sm-12 mb-3 proyecto-featured-anim">
      <a href="/proyecto/{{$item->id}}" class="d-block text-decoration-none text-color-gray-3 proyecto">
        <img src="{{ asset($item->img1) }}" alt="{{ trim(strip_tags($item->content1)) }}" class="img-fluid w-100 proyecto-featured-img"
          style="height: 470px; object-fit:cover; border-radius:4px">
        <div class="mt-3">
          <div id="content" style="color: #757575; text-align:left " class="q">{!! $item->content1 !!}</div>
                  <style>
          .q h4{
            color: #757575;
font-size: 15px !important;
font-style: normal;
font-weight: 600;
line-height: normal;
          }
          .q p{
            color: #757575;
font-size: 14px !important;
font-style: normal;
font-weight: 300;
line-height: normal;
          }
        </style>
        </div>
      </a>
    </div>
    @endforeach
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-[43px] my-5">
    @forelse ($proyectos as $item)
        <div class="proyecto proyecto-anim">
            <a href="/proyecto/{{$item->id}}" class="d-block text-decoration-none">
                <img src="{{ asset($item->img1) }}" alt="{{ $item->title1 ?: trim(strip_tags($item->content1)) }}" class="w-full mb-2 object-cover h-[371px] rounded-[4px] proyecto-grid-img">
                <div class="text-[#757575] text-[20px] font-semibold q">
                    {!! $item->content1 !!}
        <style>
          .q h4{
            color: #757575;
font-size: 15px !important;
font-style: normal;
font-weight: 600;
line-height: normal;
          }
          .q p{
            color: #757575;
font-size: 14px !important;
font-style: normal;
font-weight: 300;
line-height: normal;
          }
        </style>
</div>
            </a>
        </div>
    @empty
        <div class="col-span-full text-center py-5">
            <p class="text-muted">No se encontraron proyectos.</p>
        </div>
    @endforelse
</div>
</div>
@endsection

@push('css')
<style>
  .imagenPegada {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 45%;
    overflow: hidden;
  }

  /* Para ajustar cuánto se ve por la izquierda, cambiá --hero-crop-x:
     0%   = muestra el borde izquierdo de la imagen
     50%  = centrada
     100% = muestra el borde derecho de la imagen */
  :root { --hero-crop-x: 40%; }

  .custom-select-container { position: relative; }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }
  .custom-select-trigger .selected-text { color: #B1B1B1; }
  .custom-select-trigger.has-value .selected-text { color: #333; }

  .proyecto div * {
    text-align: left !important
  }

  .proyecto #content {
    display: flex;
    flex-direction: column;
    flex-wrap: wrap;
    align-items: flex-start
  }


  @keyframes proyectos-fadeInUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0);    }
  }
  @keyframes proyectos-fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }
  @keyframes proyectos-fadeInLeft {
    from { opacity: 0; transform: translateX(-22px); }
    to   { opacity: 1; transform: translateX(0);     }
  }
  @keyframes proyectos-fadeInRight {
    from { opacity: 0; transform: translateX(22px); }
    to   { opacity: 1; transform: translateX(0);    }
  }

  .hero-anim       { animation: proyectos-fadeInLeft  0.55s ease both; }
  .hero-img-anim   { animation: proyectos-fadeInRight 0.55s ease both 0.15s; }

  .proyecto-featured-anim { animation: proyectos-fadeInUp 0.5s ease both 0.1s; }

  .proyecto-anim { animation: proyectos-fadeInUp 0.45s ease both; }
  .proyecto-anim:nth-child(1) { animation-delay: 0.05s; }
  .proyecto-anim:nth-child(2) { animation-delay: 0.10s; }
  .proyecto-anim:nth-child(3) { animation-delay: 0.15s; }
  .proyecto-anim:nth-child(4) { animation-delay: 0.20s; }
  .proyecto-anim:nth-child(5) { animation-delay: 0.25s; }
  .proyecto-anim:nth-child(6) { animation-delay: 0.30s; }

  .filter-anim { animation: proyectos-fadeIn 0.4s ease both; }
  .filter-anim:nth-child(1) { animation-delay: 0.03s; }
  .filter-anim:nth-child(2) { animation-delay: 0.06s; }
  .filter-anim:nth-child(3) { animation-delay: 0.09s; }

  @media (max-width: 1199px) {
    .hero-outer-container {
      height: 420px !important;
      position: relative;
      overflow: hidden;
      padding: 0 !important;
    }

    .hero-outer-container::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.40);
      z-index: 1;
      pointer-events: none;
    }

    .imagenPegada {
      position: absolute !important;
      inset: 0 !important;
      width: 100% !important;
      height: 100% !important;
      overflow: hidden;
    }

    .hero {
      position: relative;
      z-index: 2;
      padding: 32px 24px !important;
      width: 100% !important;
    }

    .hero h1 {
      color: #fff !important;
      font-size: 32px !important;
      padding-bottom: 12px !important;
    }

    .hero p {
      color: #fff !important;
      width: 100% !important;
      max-width: 100% !important;
    }

    .proyectos-content-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }

    .proyectos-row {
      margin-top: 40px !important;
      margin-bottom: 40px !important;
    }

    .proyecto-featured-img {
      height: 320px !important;
    }
  }

  @media (max-width: 576px) {
    .hero-outer-container {
      height: 340px !important;
    }

    .hero h1 {
      font-size: 26px !important;
    }

    .proyecto-featured-img {
      height: 220px !important;
    }

    .proyecto-grid-img {
      height: 200px !important;
    }
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const customSelects = document.querySelectorAll('.custom-select-container');

  customSelects.forEach(container => {
    const trigger = container.querySelector('.custom-select-trigger');
    const optionsMenu = container.querySelector('.custom-options');
    const arrow = container.querySelector('.arrow-icon');
    const hiddenInput = container.querySelector('input[type="hidden"]');
    const selectedText = container.querySelector('.selected-text');
    const searchInput = optionsMenu.querySelector('.search-input');
    const noResults = optionsMenu.querySelector('.no-results');

    if (hiddenInput.value) {
      trigger.classList.add('has-value');
    }

    trigger.addEventListener('click', () => {
      const isOpen = !optionsMenu.classList.contains('hidden');
      document.querySelectorAll('.custom-options').forEach(menu => menu.classList.add('hidden'));
      document.querySelectorAll('.arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));

      if (!isOpen) {
        optionsMenu.classList.remove('hidden');
        arrow.classList.add('rotate-180');
        if (searchInput) {
          searchInput.value = '';
          searchInput.focus();
          optionsMenu.querySelectorAll('.option').forEach(opt => opt.style.display = '');
          if (noResults) noResults.classList.add('hidden');
        }
      }
    });

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();
        let hasVisible = false;
        optionsMenu.querySelectorAll('.option').forEach(opt => {
          if (opt.dataset.value === '') {
            opt.style.display = query ? 'none' : '';
            return;
          }
          const match = opt.textContent.toLowerCase().includes(query);
          opt.style.display = match ? '' : 'none';
          if (match) hasVisible = true;
        });
        if (noResults) {
          noResults.classList.toggle('hidden', hasVisible || !query);
        }
      });
      searchInput.addEventListener('click', (e) => e.stopPropagation());
    }

    optionsMenu.querySelectorAll('.option').forEach(option => {
      option.addEventListener('click', () => {
        const val = option.dataset.value;
        const text = option.textContent.trim();
        selectedText.textContent = text;
        hiddenInput.value = val;
        optionsMenu.classList.add('hidden');
        arrow.classList.remove('rotate-180');

        if (val) {
          trigger.classList.add('has-value');
        } else {
          trigger.classList.remove('has-value');
        }

        document.getElementById('filterForm').submit();
      });
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.custom-select-container')) {
      document.querySelectorAll('.custom-options').forEach(menu => menu.classList.add('hidden'));
      document.querySelectorAll('.arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));
    }
  });
});
</script>
@endpush