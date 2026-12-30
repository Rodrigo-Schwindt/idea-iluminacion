@extends('layouts.apppage')
@section('title', 'Inspiración')

@section('content')
<div class="px-[26px] mx-auto  mt-5 mb-3 inspiracion-filter-wrapper">
  <form action="{{ route('inspiracion.index') }}" method="GET" class="row" id="filterForm">
    <div class="col-sm-12 col-md-4 mb-3 insp-filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer ">
                <span class="selected-text">{{ request('espacio') ?: 'Espacio' }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="espacio" value="{{ request('espacio') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none" data-searchable="true">
                <div class="search-box sticky top-0 bg-[#F7F7F7] p-2 border-b border-[#e5e7eb]">
                    <input type="text" class="search-input w-full px-2 py-1 text-[13px] bg-white border border-[#e5e7eb] rounded-[4px] outline-none focus:border-[#BC6935]" placeholder="Buscar...">
                </div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Espacio</div>
                @foreach($espacios as $espacio)
                    <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer {{ request('espacio') == $espacio->name ? 'bg-[#BC6935] text-white' : '' }}" data-value="{{ $espacio->name }}">{{ $espacio->name }}</div>
                @endforeach
                <div class="no-results hidden px-3 py-2 text-[#999] text-[13px]">No se encontraron resultados</div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-4 mb-3 insp-filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer ">
                <span class="selected-text">{{ request('producto') ? ($productos->firstWhere('id', request('producto'))->display_title ?? $productos->firstWhere('id', request('producto'))->name ?? 'Producto') : 'Producto' }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="producto" value="{{ request('producto') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none" data-searchable="true">
                <div class="search-box sticky top-0 bg-[#F7F7F7] p-2 border-b border-[#e5e7eb]">
                    <input type="text" class="search-input w-full px-2 py-1 text-[13px] bg-white border border-[#e5e7eb] rounded-[4px] outline-none focus:border-[#BC6935]" placeholder="Buscar...">
                </div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Producto</div>
                @foreach($productos as $producto)
                    <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer {{ request('producto') == $producto->id ? 'bg-[#BC6935] text-white' : '' }}" data-value="{{ $producto->id }}">{{ $producto->display_title ?? $producto->name }}</div>
                @endforeach
                <div class="no-results hidden px-3 py-2 text-[#999] text-[13px]">No se encontraron resultados</div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-4 mb-3 insp-filter-anim">
        <div class="relative custom-select-container">
            <div class="custom-select-trigger w-full h-[65px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer ">
                <span class="selected-text">{{ request('ordenar') == 'asc' ? 'Ascendente' : (request('ordenar') == 'desc' ? 'Descendente' : 'Ordenar') }}</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="ordenar" value="{{ request('ordenar') }}">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer border-none" data-value="">Ordenar</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer border-none {{ request('ordenar') == 'asc' ? 'bg-[#BC6935] text-white' : '' }}" data-value="asc">Ascendente</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer border-none {{ request('ordenar') == 'desc' ? 'bg-[#BC6935] text-white' : '' }}" data-value="desc">Descendente</div>
            </div>
        </div>
    </div>
</form>
</div>

<div class="grid-wrapper mx-auto mb-3 px-[26px] grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[365px] grid-flow-dense">
  @php
    // Definimos solo 3 tipos para evitar que alguna ocupe 4 espacios (2x2)
    $config = [
        'simple' => 'col-span-1 row-span-1', // 1x1
        'tall'   => 'col-span-1 row-span-2', // 1x2 (Vertical)
        'wide'   => 'col-span-2 row-span-1', // 2x1 (Horizontal)
    ];

    // Patrón optimizado para que encajen mejor sin dejar huecos
    $classes = ['simple', 'tall', 'simple', 'wide', 'simple', 'simple', 'tall', 'wide'];
    $index = 0;
  @endphp

  @forelse($inspiraciones as $inspiracion)
    @php
      $currentKey = $classes[$index % count($classes)];
      $gridClass = $config[$currentKey];
      $index++;
    @endphp
    
    <div class="position-relative d-block w-full h-full overflow-hidden insp-card-anim {{ $gridClass }}">
      <div class="position-absolute" style="top: 20px; right: 20px; z-index: 10;">
        <x-favorite-heart type="inspiration" :id="$inspiracion->id" />
      </div>

      <a href="{{ asset($inspiracion->image) }}"
         data-lightbox="inspiraciones"
         data-title="{!! $inspiracion->producto_padre_id ? '<a href=\'/producto/' . $inspiracion->producto_padre_id . '\'>' . e($inspiracion->producto_padre_nombre) . '</a>' : '' !!}"
         class="d-block w-full h-full">
        <img src="{{ asset($inspiracion->image) }}"
             class="w-full h-full object-cover transition-transform duration-700 "
             alt="Inspiración" />

        <div class="absolute inset-0 bg-black/5 hover:bg-black/0 transition-colors pointer-events-none"></div>
      </a>
      @if($inspiracion->producto_padre_id)
      <a href="/producto/{{ $inspiracion->producto_padre_id }}" class="insp-bottom-overlay">
        <span>{{ $inspiracion->producto_padre_nombre }}</span>
      </a>
      @endif
    </div>
  @empty
    <div class="col-span-full text-center py-10">
      <p class="text-muted fs-5">No se encontraron inspiraciones.</p>
    </div>
  @endforelse
</div>

@if($inspiraciones->total() > 0)
<div class="max-w-[1224px] mx-auto mb-10 inspiracion-pagination-wrapper">
    <div class="pagination-info text-center mb-3">
        Mostrando <strong>{{ $inspiraciones->firstItem() }}</strong> a <strong>{{ $inspiraciones->lastItem() }}</strong> de <strong>{{ $inspiraciones->total() }}</strong> inspiraciones
    </div>

    @if($inspiraciones->hasPages())
    <nav aria-label="Paginación de productos">
        <ul class="pagination-comparador">
            @if ($inspiraciones->onFirstPage())
                <li class="disabled"><span>‹</span></li>
            @else
                <li><a href="{{ $inspiraciones->previousPageUrl() }}" rel="prev">‹</a></li>
            @endif

            @php
                $currentPage = $inspiraciones->currentPage();
                $lastPage = $inspiraciones->lastPage();
                $showPages = [1];
                for ($i = max(2, $currentPage - 1); $i <= min($lastPage - 1, $currentPage + 1); $i++) {
                    $showPages[] = $i;
                }
                if ($lastPage > 1) $showPages[] = $lastPage;
                $showPages = array_unique($showPages);
                sort($showPages);
            @endphp

            @foreach($showPages as $idx => $page)
                @if($idx > 0 && $showPages[$idx - 1] != $page - 1)
                    <li class="dots"><span>...</span></li>
                @endif
                
                @if ($page == $currentPage)
                    <li class="active"><span>{{ $page }}</span></li>
                @else
                    <li><a href="{{ $inspiraciones->url($page) }}">{{ $page }}</a></li>
                @endif
            @endforeach

            @if ($inspiraciones->hasMorePages())
                <li><a href="{{ $inspiraciones->nextPageUrl() }}" rel="next">›</a></li>
            @else
                <li class="disabled"><span>›</span></li>
            @endif
        </ul>
    </nav>
    @endif
</div>
@endif
@endsection

@push('css')
<link href="{{ asset('/library/lightbox2/lightbox.css') }}" rel="stylesheet" />
<style>
  .lightboxOverlay {
    position: fixed !important;
    width: 100% !important;
    height: 100% !important;
  }

  .lightbox {
    position: fixed !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    margin-top: 0 !important;
  }

  .lb-outerContainer {
    height: 80vh !important;
    width: fit-content !important;
    max-width: 90vw !important;
    margin: 0 auto !important;
    overflow: visible !important;
  }

  .lb-container {
    height: 80vh !important;
  }

  .lb-dataContainer {
    background: transparent !important;
    border-top: none !important;
    box-sizing: border-box !important;
  }

  .lb-caption {
    color: #fff !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    text-align: left !important;
    display: block !important;
    text-shadow: 0 2px 8px rgba(0,0,0,0.9), 0 1px 3px rgba(0,0,0,0.8) !important;
  }

  .lb-caption a {
    color: #fff !important;
    text-decoration: none !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    text-shadow: 0 2px 8px rgba(0,0,0,0.9), 0 1px 3px rgba(0,0,0,0.8) !important;
  }

  .lb-caption a:hover {
    text-decoration: underline !important;
    color: #fff !important;
  }

  .lb-number {
    display: none !important;
  }

  .lb-image {
    height: 80vh !important;
    width: auto !important;
    max-width: 90vw !important;
    border: none !important;
    display: block !important;
  }

  .lb-nav {
    height: 80vh !important;
  }

  .lb-prev,
  .lb-next {
    height: 100% !important;
  }
  .custom-select-container { position: relative; }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }
  .custom-select-trigger .selected-text { color: #B1B1B1; }
  .custom-select-trigger.has-value .selected-text { color: #333; }

  /* Estilos de Paginación del Comparador */
  .pagination-comparador {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 0;
    list-style: none;
  }
  .pagination-comparador a, .pagination-comparador span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    color: #757575;
    text-decoration: none;
    font-size: 14px;
    border-radius: 50%;
    transition: all 0.2s ease;
    border: 1px solid transparent;
  }
  .pagination-comparador a:hover {
    color: #BC6935;
    background: rgba(188, 105, 53, 0.05);
    border-color: rgba(188, 105, 53, 0.2);
  }
  .pagination-comparador .active span {
    color: #FFFFFF;
    background: #BC6935;
    border-color: #BC6935;
  }
  .pagination-comparador .disabled span { color: #D9D9D9; }
  .pagination-info { color: #757575; font-size: 14px; }

  /* Grid Masonry */
  .grid-wrapper {
    display: grid;
    grid-gap: 25px;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    grid-auto-rows: 365px;
    grid-auto-flow: dense;
  }
  .grid-wrapper > div.tall { grid-row: span 2; height: calc(365px * 2 + 25px); }
  .grid-wrapper > div.wide { grid-column: span 2; height: 365px; }
  .grid-wrapper > div.big { grid-column: span 2; grid-row: span 2; height: calc(365px * 2 + 25px); }
  
  @media(max-width: 991px) {
    .grid-wrapper { grid-template-columns: 1fr; grid-auto-rows: auto; }
    .grid-wrapper > div { grid-column: span 1 !important; grid-row: span 1 !important; height: 365px !important; }
  }

  @keyframes insp-fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0);    }
  }
  @keyframes insp-fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }

  .insp-filter-anim { animation: insp-fadeIn 0.4s ease both; }
  .insp-filter-anim:nth-child(1) { animation-delay: 0.03s; }
  .insp-filter-anim:nth-child(2) { animation-delay: 0.06s; }
  .insp-filter-anim:nth-child(3) { animation-delay: 0.09s; }

  .insp-card-anim { animation: insp-fadeInUp 0.45s ease both; }
  .insp-card-anim:nth-child(1)  { animation-delay: 0.04s; }
  .insp-card-anim:nth-child(2)  { animation-delay: 0.08s; }
  .insp-card-anim:nth-child(3)  { animation-delay: 0.12s; }
  .insp-card-anim:nth-child(4)  { animation-delay: 0.16s; }
  .insp-card-anim:nth-child(5)  { animation-delay: 0.20s; }
  .insp-card-anim:nth-child(6)  { animation-delay: 0.24s; }
  .insp-card-anim:nth-child(7)  { animation-delay: 0.28s; }
  .insp-card-anim:nth-child(8)  { animation-delay: 0.32s; }

  .pagination-comparador li { animation: insp-fadeIn 0.35s ease both; }

  .inspiracion-filter-wrapper {
    position: relative;
    z-index: 200;
  }

  @media (max-width: 1199px) {
    .inspiracion-filter-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }

    .grid-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }

    .inspiracion-pagination-wrapper {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }
  }

  @media (max-width: 991px) and (min-width: 577px) {
    .grid-wrapper {
      grid-template-columns: repeat(2, 1fr) !important;
      grid-auto-rows: 280px !important;
    }

    .grid-wrapper > div {
      height: 280px !important;
    }
  }

  @media (max-width: 576px) {
    .grid-wrapper {
      grid-template-columns: 1fr !important;
      grid-auto-rows: 280px !important;
    }

    .grid-wrapper > div {
      height: 280px !important;
    }
  }

  .insp-bottom-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    min-height: 50px;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    padding: 12px 16px;
    z-index: 6;
    text-decoration: none;
    opacity: 0;
    transition: opacity 0.25s ease, background 0.25s ease;
  }

  .insp-bottom-overlay:hover {
    background: rgba(0, 0, 0, 0.6);
    text-decoration: none;
    opacity: 1;
  }

  .insp-card-anim:hover .insp-bottom-overlay {
    opacity: 1;
  }

  .insp-bottom-overlay span {
    color: #fff;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.3;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
  }

  @media (hover: none) {
    .insp-bottom-overlay {
      opacity: 1;
    }
  }
</style>
@endpush

@push('scripts')
<script src="{{ asset('/library/lightbox2/lightbox-plus-jquery.js') }}"></script>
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

  lightbox.option({ 'resizeDuration': 200, 'wrapAround': true });

function fixLightboxWidth() {
    var lbImg = document.querySelector('.lb-image');
    var lbOuter = document.querySelector('.lb-outerContainer');
    var lbData = document.querySelector('.lb-dataContainer');
    if (!lbImg || !lbOuter) return;

    var targetH = Math.floor(window.innerHeight * 0.8);
    var maxW = Math.floor(window.innerWidth * 0.9);
    var w;

    if (lbImg.naturalWidth && lbImg.naturalHeight) {
      w = Math.min(Math.floor(targetH * (lbImg.naturalWidth / lbImg.naturalHeight)), maxW);
    } else {
      w = maxW;
    }

    lbOuter.style.setProperty('width', w + 'px', 'important');
    if (lbData) {
      lbData.style.setProperty('box-sizing', 'border-box', 'important');
      lbData.style.setProperty('width', w + 'px', 'important');
    }
  }

  var bodyObserver = new MutationObserver(function(mutations, obs) {
    var lbImg = document.querySelector('.lb-image');
    if (!lbImg) return;
    obs.disconnect();
    new MutationObserver(function(mutations) {
      mutations.forEach(function(m) {
        if (m.attributeName === 'src') {
          if (m.target.complete && m.target.naturalWidth) {
            fixLightboxWidth();
          } else {
            m.target.addEventListener('load', fixLightboxWidth, { once: true });
          }
        }
      });
    }).observe(lbImg, { attributes: true, attributeFilter: ['src'] });
  });
  bodyObserver.observe(document.body, { childList: true, subtree: true });
});
</script>
@endpush