@extends('layouts.apppage')
@section('title', isset($grupo) ? $grupo->display_title : 'Productos')
@if(isset($grupo) && \App\Support\Seo::texto($grupo->display_description) !== '')
@section('description', \App\Support\Seo::texto($grupo->display_description))
@endif

@section('content')
<div class="flex max-[770px]:flex-col py-5 fade-in px-6">

  <div class="products-sidebar">
    @isset($grupo)
      <nav class="mt-[60px] mb-3 text-[13px] leading-relaxed text-[#757575]" aria-label="Ruta de navegación">
        @foreach($migas as $miga)
          @if($miga['url'])
            <a href="{{ $miga['url'] }}" class="text-[#757575] no-underline hover:text-[#BC6935]">{{ $miga['titulo'] }}</a>
            <span class="mx-1">›</span>
          @else
            <span class="text-black">{{ $miga['titulo'] }}</span>
          @endif
        @endforeach
      </nav>
      <h1 class="mb-4 text-black text-[20px] font-semibold leading-normal">{{ mb_strtoupper($grupo->display_title) }}</h1>
      <a href="{{ $migas[$migas->count() - 2]['url'] }}" class="inline-flex items-center gap-2 mb-6 text-[14px] text-[#BC6935] no-underline hover:opacity-70">
        <span aria-hidden="true">←</span> Volver
      </a>
      @if(!empty($grupoFiltrado))
        <p class="mb-6 text-[13px] text-[#757575]">
          Mostrando solo los resultados de tu búsqueda.
          <a href="{{ $urlGrupoSinFiltros }}" class="text-[#BC6935] no-underline hover:opacity-70">Ver todos</a>
        </p>
      @endif
    @else
    <div class="flex justify-between items-center">
      <h4 class="mb-5 text-black mt-[60px] text-[20px] font-semibold leading-normal">PRODUCTOS</h4>
      <button class="filter-toggle-btn" id="filter-toggle-btn" type="button">
        Filtros <i class="fas fa-sliders-h" id="filter-toggle-icon"></i>
      </button>
    </div>

    <div id="filter-form-wrapper">
      @include('partials.products-filters', ['filters' => $filters, 'showParents' => $showParents, 'hasFilters' => $hasFilters])
    </div>
    @endisset
  </div>

  <div class="products-content" style="align-content: flex-start;">

    <ul class="w-full mb-6" style="display: flex; justify-content: end; background-color: transparent; border: none; gap: 8px; padding: 0; list-style: none;">
      <li class="tab-button active" data-tab="tecnico">
        <span>Técnico</span>
      </li>
      <li class="tab-button" data-tab="inspiracional">
        <span>Inspiracional</span>
      </li>
    </ul>

    <div class="w-full">
      <div id="products-container">
        @include('partials.products-grid-content', ['products' => $products, 'showParents' => $showParents])
      </div>

      <div id="products-pagination" class="w-full">
        @if($products->total() > 0)
          @include('partials.products-pagination', ['products' => $products])
        @endif
      </div>
    </div>

  </div>
</div>

<div id="loading-overlay" style="display: none;">
  <output aria-live="polite" class="w-5 h-5 border-2 border-[#BC6935] border-t-transparent rounded-full animate-spin"></output>
  <span class="loading-text">Cargando...</span>
</div>
@endsection

@push('css')
<style>
  @media (prefers-reduced-motion: no-preference) {
    html {
      scroll-behavior: smooth;
    }
  }

  .products-sidebar {
    position: sticky;
    top: 34px;
    align-self: flex-start;
    max-height: calc(100vh - 54px);
    overflow-y: auto;
    overflow-x: hidden;
    padding-bottom: 16px;
    padding-left: 0;
    padding-right: 12px;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }

  .products-content {
    flex: 0 0 calc(75% - 22px) !important;
    max-width: calc(75% - 22px) !important;
    margin-left: 22px;
  }

  .products-sidebar::-webkit-scrollbar {
    display: none;
    width: 0;
    height: 0;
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

  .card-image .img-1,
  .card-image .img-2 {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 6px;
    object-fit: contain !important;
  }

  .card-image .img-2 {
    object-fit: cover !important;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
  }

  .card-image:has(.img-2):hover .img-2 {
    opacity: 1;
  }

  #products-container.mode-inspiracional .has-hover .card-image .img-2 {
    opacity: 1;
  }

  #products-container.mode-inspiracional .has-hover .card-image:hover .img-2 {
    opacity: 0;
  }

  #products-container.mode-inspiracional .has-hover .product-overlay {
    background: transparent;
  }

  #products-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    column-gap: 30px;
    row-gap: 30px;
    transition: opacity 0.25s ease;
  }

  #products-container.switching-mode .card-image .img-2 {
    transition: none;
  }

  .filter-title {
    padding: 10px 0;
    border-bottom: 1px solid #e0e0e0;
  }

  .filter-title:hover {
    color: #BC6935;
  }

  .filters-reset-slot {
    margin-bottom: 4px;
  }

  .active-filters-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    margin-bottom: 0;
    transition: max-height 0.3s ease, opacity 0.25s ease, margin-bottom 0.25s ease;
  }

  .active-filters-row.is-visible {
    max-height: 300px;
    opacity: 1;
    margin-bottom: 10px;
  }

  .clear-filters-link {
    flex-shrink: 0;
    padding: 0;
    border: none;
    background: transparent;
    color: #aaa;
    font-size: 11px;
    line-height: 1.4;
    text-decoration: underline;
    text-underline-offset: 2px;
    cursor: pointer;
    white-space: nowrap;
    transition: color 0.2s ease;
  }

  .clear-filters-link:hover {
    color: #BC6935;
  }

  .active-filter-tags-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    align-items: center;
  }

  .filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    border: 1px solid #ddd;
    border-radius: 3px;
    padding: 2px 5px 2px 8px;
    font-size: 11px;
    color: #666;
    white-space: nowrap;
    line-height: 1.4;
    transition: border-color 0.15s ease;
  }

  .filter-tag:hover {
    border-color: #BC6935;
  }

  .filter-tag-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: none;
    border: none;
    cursor: pointer;
    color: #bbb;
    font-size: 13px;
    padding: 0;
    line-height: 1;
    width: 14px;
    height: 14px;
    transition: color 0.15s ease;
  }

  .filter-tag:hover .filter-tag-remove {
    color: #BC6935;
  }

  .filter-options {
    max-height: 1200px;
    overflow: hidden;
    opacity: 1;
    transition: max-height 0.38s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease, margin-top 0.2s ease;
  }

  .filter-options.collapsed {
    max-height: 0;
    opacity: 0;
    margin-top: 0 !important;
  }

  .filter-options.families-scroll:not(.collapsed) {
    max-height: 320px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: none;
  }

  .filter-options.families-scroll:not(.collapsed)::-webkit-scrollbar {
    display: none;
  }

  .families-search-wrapper {
    overflow: hidden;
    max-height: 46px;
    opacity: 1;
    transition: max-height 0.38s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease;
  }

  .families-search-wrapper.collapsed {
    max-height: 0;
    opacity: 0;
  }

  .families-search-inner {
    position: relative;
    display: flex;
    align-items: center;
    padding: 8px 0 6px;
  }

  .families-search-icon {
    position: absolute;
    left: 2px;
    color: #ccc;
    font-size: 10px;
    pointer-events: none;
    transition: color 0.2s ease;
  }

  .families-search-inner:focus-within .families-search-icon {
    color: #BC6935;
  }

  .families-search-input {
    width: 100%;
    border: none;
    border-bottom: 1px solid #e8e8e8;
    background: transparent;
    padding: 3px 6px 3px 20px;
    font-size: 12px;
    color: #444;
    outline: none;
    transition: border-color 0.2s ease;
  }

  .families-search-input::placeholder {
    color: #ccc;
    font-size: 12px;
  }

  .families-search-input:focus {
    border-bottom-color: #BC6935;
  }

  .filter-options li {
    padding: 5px 0;
    font-size: 14px;
  }


  .no-image {
    color: #999;
    font-size: 14px;
  }

  .filter-choice {
    display: inline-flex;
    align-items: flex-start;
    margin: 0;
    cursor: pointer;
    line-height: 1.35;
  }

  .custom-checkbox {
    position: absolute;
    width: 1px;
    height: 1px;
    margin: 0;
    opacity: 0;
    pointer-events: none;
  }

  .filter-choice-text {
    display: inline-block;
    position: relative;
    padding-left: 18px;
  }

  .custom-checkbox:checked + .filter-choice-text::before {
    content: '-';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-54%);
    color: #BC6935;
    font-size: 22px;
    font-weight: 700;
    line-height: 1;
  }

  .custom-checkbox:focus-visible + .filter-choice-text {
    outline: 1px solid #BC6935;
    outline-offset: 3px;
  }

  .tab-button {
    width: 65px;
    height: 33px;
    border-radius: 5px;
    background: #F7F7F7;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .tab-button span {
    color: #757575;
    font-size: 10px;
  }

  .tab-button.active {
    background: #D9D9D9;
  }

  .tab-button.active span {
    color: #BC6935;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    font-weight: 300;
  }

  .category-card-link {
    position: relative;
    display: block;
  }

  .category-name-overlay {
    position: absolute;
    bottom: 15px;
    left: 15px;
    
    color: #fff;
    padding: 8px 15px;
    border-radius: 4px;
    font-size: 20px;
    font-weight: 600;
    z-index: 10;
  }

  .category-card-link:hover .category-name-overlay {
    color: rgba(188, 105, 53, 0.9);
  }

  .btn-show-categories {
    background-color: #BC6935;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-align: center;
    display: block;
  }

  .btn-show-categories:hover {
    background-color: #a35a2d;
    color: white;
    text-decoration: none;
  }

  .selected-category-badge {
    background-color: #F7F7F7;
    border: 1px solid #BC6935;
    border-radius: 5px;
    padding: 12px 15px;
    font-size: 14px;
    color: #BC6935;
    font-weight: 500;
  }

  .btn-close-category {
    background: none;
    border: none;
    color: #BC6935;
    cursor: pointer;
    font-size: 16px;
    padding: 0;
    transition: color 0.3s ease;
  }

  .btn-close-category:hover {
    color: #a35a2d;
  }

  .products-load-more {
    margin: 12px 0 36px;
  }

  .pagination-info { 
    color: #757575; 
    font-size: 14px; 
  }

  .load-more-products-btn {
    min-width: 176px;
    min-height: 42px;
    border: 1px solid #BC6935;
    border-radius: 6px;
    background: #BC6935;
    color: #fff;
    padding: 10px 22px;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0;
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }

  .load-more-products-btn:hover:not(:disabled) {
    background: #a35a2d;
    border-color: #a35a2d;
    box-shadow: 0 8px 20px rgba(188, 105, 53, 0.18);
    transform: translateY(-1px);
  }

  .load-more-products-btn:disabled {
    cursor: wait;
    opacity: 0.7;
  }

  .products-end-message {
    color: #757575;
    font-size: 13px;
    margin: 0;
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
  transition: background 0.5s ease-in-out;
}

.card-image-wrapper.has-hover:hover .product-overlay {
  background: transparent;
}

.product-overlay-hover {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  border-radius: 6px;
  background: rgba(0,0,0,0.1);
  pointer-events: none;
  z-index: 1;
  transition: background 0.3s ease;
}

.card-image-wrapper:hover .product-overlay-hover {
  background: transparent;
}

  #loading-overlay {
    position: fixed;
    top: 20px;
    right: 20px;
    width: auto;
    height: auto;
    background-color: rgba(255, 255, 255, 0.95);
    border-radius: 8px;
    padding: 15px 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  #loading-overlay .loading-text {
    color: #757575;
    font-size: 14px;
    font-weight: 500;
  }

  .favorite-heart-btn {
    position: relative;
    z-index: 30;
    pointer-events: auto;
    cursor: pointer;
  }

  .card-image-wrapper .absolute {
    pointer-events: none;
  }

  .card-image-wrapper .absolute > * {
    pointer-events: auto;
  }

  @keyframes productos-cardReveal {
    from {
      opacity: 0;
      transform: translateY(18px) scale(0.985);
      filter: blur(3px);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
      filter: blur(0);
    }
  }

  @keyframes productos-fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }

  .fade-in {
    animation: productos-fadeIn 0.5s ease both;
  }

  .card-animate {
    animation: productos-cardReveal 0.56s cubic-bezier(0.22, 1, 0.36, 1) both;
    animation-delay: var(--product-card-delay, 0ms);
    will-change: opacity, transform, filter;
  }

  @media (min-width: 1225px) {
    .products-sidebar {
      flex: 0 0 260px !important;
      max-width: 260px !important;
      overflow-x: visible;
    }

    .products-content {
      flex: 0 0 calc(100% - 316px) !important;
      max-width: calc(100% - 316px) !important;
      margin-left: 56px;
    }

    #products-container {
      column-gap: 120px;
      row-gap: 52px;
    }

 
  }

    @media (min-width: 1225px) {
          #products-container {
      column-gap: 24px;
      row-gap: 52px;
    }


    }
    @media (min-width: 1425px) {
    #products-container {
      column-gap: 40px;
      row-gap: 52px;
    }

    .card-image {
      height: 490px;
    }
    }
    @media (min-width: 1625px) {
    #products-container {
      column-gap: 60px;
      row-gap: 52px;
    }

    .card-image {
      height: 490px;
    }
    }
    @media (min-width: 1805px) {
    #products-container {
      column-gap: 120px;
      row-gap: 52px;
    }

    .card-image {
      height: 590px;
    }
    }

  @media (prefers-reduced-motion: reduce) {
    .card-animate,
    .fade-in,
    .filter-section,
    .products-load-more {
      animation: none !important;
    }
  }

  .filter-section {
    animation: productos-fadeIn 0.4s ease both;
  }
  .filter-section:nth-child(1) { animation-delay: 0.05s; }
  .filter-section:nth-child(2) { animation-delay: 0.10s; }
  .filter-section:nth-child(3) { animation-delay: 0.15s; }
  .filter-section:nth-child(4) { animation-delay: 0.20s; }
  .filter-section:nth-child(5) { animation-delay: 0.25s; }
  .filter-section:nth-child(6) { animation-delay: 0.30s; }

  .products-load-more {
    animation: productos-fadeIn 0.35s ease both;
  }

  .filter-toggle-btn {
    display: none;
    background: none;
    border: 1px solid #BC6935;
    color: #BC6935;
    border-radius: 5px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    align-items: center;
    gap: 6px;
    transition: background 0.2s ease, color 0.2s ease;
    white-space: nowrap;
  }

  @media (min-width: 771px) and (max-width: 1200px) {
    #products-container {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (min-width: 771px) and (max-width: 1019px) {
    .products-sidebar {
      flex: 0 0 24% !important;
      max-width: 24% !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
      overflow-y: auto;
      overflow-x: hidden;
    }

    .products-content {
      flex: 0 0 calc(76% - 14px) !important;
      max-width: calc(76% - 14px) !important;
      margin-left: 14px;
    }

    .products-sidebar h4 {
      margin-top: 36px !important;
      margin-bottom: 24px !important;
      font-size: 17px !important;
    }

    .filter-title {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-start !important;
      gap: 6px;
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
      padding: 8px 0;
      font-size: 12px;
      line-height: 1.3;
      overflow: hidden;
    }

    .filter-title i {
      font-size: 10px;
      margin-left: auto;
      flex-shrink: 0;
      position: relative;
      right: 0;
    }

    .filter-options li {
      padding: 4px 0;
      font-size: 12px;
      line-height: 1.35;
    }

    .btn-show-categories {
      padding: 9px 12px;
      font-size: 12px;
    }

    .selected-category-badge {
      padding: 10px 12px;
      font-size: 12px;
    }
  }

  @media (max-width: 770px) {
    .filter-toggle-btn {
      display: flex;
    }
    .tab-content {
      margin-left: 13px;
    }

    .products-sidebar {
      flex: 0 0 100% !important;
      max-width: 100% !important;
      position: static;
      top: auto;
      max-height: none;
      overflow: visible;
      border-bottom: 1px solid #f0f0f0;
      padding-bottom: 16px;
      margin-bottom: 20px;
    }

    .products-sidebar h4 {
      margin-top: 20px !important;
      margin-bottom: 8px !important;
    }

    .products-content {
      flex: 0 0 100% !important;
      max-width: 100% !important;
      margin-left: 0;
    }

    #filter-form-wrapper {
      max-height: 0;
      overflow: hidden;
      opacity: 0;
      transition: max-height 0.45s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }

    #filter-form-wrapper.filter-open {
      max-height: 4000px;
      opacity: 1;
    }

    .subtitles {
      width: 100% !important;
    }

    .check {
      width: 100% !important;
    }

    #products-container {
      grid-template-columns: repeat(2, 1fr);
    }

    .card-image {
      height: 220px !important;
    }

    .card-image img,
    .card-image .img-1,
    .card-image .img-2 {
      height: 220px !important;
    }
  }

  @media (max-width: 576px) {
    #products-container {
      grid-template-columns: 1fr;
    }

    .card-image {
      height: 260px !important;
    }

    .card-image img,
    .card-image .img-1,
    .card-image .img-2 {
      height: 260px !important;
    }

    .tab-button {
      width: 80px !important;
      height: 38px !important;
    }

    .tab-button span {
      font-size: 11px !important;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  let currentTab = 'tecnico';
  let currentPage = {{ (int) $products->currentPage() }};
  let isLoading = false;
  const productsUrl = @json(url('/productos'));

  function toggleFilter(filterName) {
    const options = document.getElementById(filterName + '-options');
    const icon = document.getElementById(filterName + '-icon');
    const searchWrapper = document.getElementById(filterName + '-search-wrapper');

    options.classList.toggle('collapsed');

    if (searchWrapper) {
      searchWrapper.classList.toggle('collapsed');
    }

    if (options.classList.contains('collapsed')) {
      icon.classList.remove('fa-chevron-down');
      icon.classList.add('fa-chevron-up');
    } else {
      icon.classList.remove('fa-chevron-up');
      icon.classList.add('fa-chevron-down');
    }
  }

  function getFormData() {
    const form = document.getElementById('filter-form');

    if (!form) {
      throw new Error('No se encontro el formulario de filtros');
    }

    const formData = new FormData(form);
    const params = new URLSearchParams();
    
    for (let [key, value] of formData.entries()) {
      params.append(key, value);
    }
    
    return params;
  }

  function buildProductsUrl(params, page = 1) {
    const urlParams = new URLSearchParams(params);

    if (page > 1) {
      urlParams.set('page', page);
    } else {
      urlParams.delete('page');
    }

    const queryString = urlParams.toString();

    return {
      url: `${productsUrl}${queryString ? `?${queryString}` : ''}`,
      params: urlParams
    };
  }

  function updateBrowserUrl(params, replace = false) {
    const urlParams = new URLSearchParams(params);
    urlParams.delete('page');

    const queryString = urlParams.toString();
    const url = `${productsUrl}${queryString ? `?${queryString}` : ''}`;
    const currentUrl = `${window.location.pathname}${window.location.search}`;
    const nextUrl = url.replace(window.location.origin, '');

    if (currentUrl === nextUrl) return;

    const method = replace ? 'replaceState' : 'pushState';
    window.history[method]({ page: 1 }, '', url);
  }

  function setLoadingState(loading) {
    isLoading = loading;

    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
      loadingOverlay.style.display = loading ? 'flex' : 'none';
    }

    document.querySelectorAll('.load-more-products-btn').forEach(button => {
      button.disabled = loading;

      if (loading) {
        if (!button.dataset.originalText) {
          button.dataset.originalText = button.textContent;
        }
        button.textContent = 'Cargando...';
      } else if (button.dataset.originalText) {
        button.textContent = button.dataset.originalText;
        delete button.dataset.originalText;
      }
    });
  }

  function scrollToElement(element) {
    if (!element) return;

    const offset = window.innerWidth <= 770 ? 76 : 104;
    const top = element.getBoundingClientRect().top + window.pageYOffset - offset;

    window.scrollTo({
      top: Math.max(top, 0),
      behavior: 'smooth'
    });
  }

  function scrollToProductsStart() {
    scrollToElement(document.querySelector('.products-content'));
  }

  function hasActiveFilters() {
    return Array.from(document.querySelectorAll('.filter-checkbox')).some(checkbox => checkbox.checked);
  }

  function updateActiveFilters() {
    const row = document.getElementById('active-filters-row');
    const tagsWrap = document.getElementById('active-filter-tags');
    if (!row || !tagsWrap) return;

    const checked = Array.from(document.querySelectorAll('.filter-checkbox:checked'));
    const buscarInput = document.getElementById('buscar-input');
    const busqueda = buscarInput ? buscarInput.value.trim() : '';
    row.classList.toggle('is-visible', checked.length > 0 || busqueda !== '');

    tagsWrap.innerHTML = '';

    if (busqueda !== '') {
      const tag = document.createElement('span');
      tag.className = 'filter-tag';
      tag.appendChild(document.createTextNode('Búsqueda: ' + busqueda));

      const removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.className = 'filter-tag-remove';
      removeBtn.setAttribute('aria-label', 'Quitar búsqueda');
      removeBtn.textContent = '×';
      removeBtn.addEventListener('click', function () {
        buscarInput.value = '';
        currentPage = 1;
        updateActiveFilters();
        loadContent(1);
      });

      tag.appendChild(removeBtn);
      tagsWrap.appendChild(tag);
    }

    checked.forEach(checkbox => {
      const label = checkbox.dataset.label || checkbox.value;

      const tag = document.createElement('span');
      tag.className = 'filter-tag';

      const labelNode = document.createTextNode(label);
      tag.appendChild(labelNode);

      const removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.className = 'filter-tag-remove';
      removeBtn.setAttribute('aria-label', 'Quitar ' + label);
      removeBtn.textContent = '×';
      removeBtn.dataset.name = checkbox.name;
      removeBtn.dataset.value = checkbox.value;

      removeBtn.addEventListener('click', function () {
        const cb = document.querySelector(`.filter-checkbox[name="${this.dataset.name}"][value="${CSS.escape(this.dataset.value)}"]`)
          || Array.from(document.querySelectorAll(`.filter-checkbox[name="${this.dataset.name}"]`))
               .find(el => el.value === this.dataset.value);
        if (cb) {
          cb.checked = false;
          currentPage = 1;
          updateActiveFilters();
          loadContent(1);
        }
      });

      tag.appendChild(removeBtn);
      tagsWrap.appendChild(tag);
    });
  }

  function getFilterOpenState() {
    const state = {};

    document.querySelectorAll('.filter-options[id]').forEach(options => {
      state[options.id] = !options.classList.contains('collapsed');
    });

    return state;
  }

  function applyFilterOpenState(state) {
    Object.entries(state || {}).forEach(([optionsId, isOpen]) => {
      const options = document.getElementById(optionsId);
      if (!options) return;

      const filterName = optionsId.replace('-options', '');
      const icon = document.getElementById(`${filterName}-icon`);
      const searchWrapper = document.getElementById(`${filterName}-search-wrapper`);

      options.classList.toggle('collapsed', !isOpen);

      if (searchWrapper) {
        searchWrapper.classList.toggle('collapsed', !isOpen);
      }

      if (icon) {
        icon.classList.toggle('fa-chevron-down', isOpen);
        icon.classList.toggle('fa-chevron-up', !isOpen);
      }
    });
  }

  function initFamiliesSearch() {
    const searchInput = document.getElementById('familias-search-input');
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
      const query = this.value.toLowerCase().trim();
      const items = document.querySelectorAll('#familias-options li.check');
      let visibleCount = 0;

      items.forEach(li => {
        const text = li.querySelector('.filter-choice-text');
        if (!text) return;
        const match = !query || text.textContent.toLowerCase().includes(query);
        li.style.display = match ? '' : 'none';
        if (match) visibleCount++;
      });

      const emptyMsg = document.getElementById('familias-no-results');
      if (emptyMsg) {
        emptyMsg.style.display = visibleCount === 0 ? '' : 'none';
      }
    });
  }

  function bindFilterControls() {
    document.querySelectorAll('.filter-checkbox').forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        currentPage = 1;
        updateActiveFilters();
        loadContent(1);
      });
    });

    const clearFiltersBtn = document.getElementById('clear-filters-btn');
    if (clearFiltersBtn) {
      clearFiltersBtn.addEventListener('click', function() {
        document.querySelectorAll('.filter-checkbox:checked').forEach(checkbox => {
          checkbox.checked = false;
        });

        const buscarInput = document.getElementById('buscar-input');
        if (buscarInput) {
          buscarInput.value = '';
        }

        currentPage = 1;
        updateActiveFilters();
        loadContent(1);
      });
    }

    updateActiveFilters();
    initFamiliesSearch();
  }

  function updateSidebarUI(data, filterState = {}) {
    const filterFormWrapper = document.getElementById('filter-form-wrapper');
    if (filterFormWrapper && typeof data.filters_html === 'string') {
      filterFormWrapper.innerHTML = data.filters_html;
      applyFilterOpenState(filterState);
      bindFilterControls();
    }
  }

  function loadContent(page = 1, append = false) {
    if (isLoading) return;

    setLoadingState(true);

    let params;
    try {
      params = getFormData();
    } catch (error) {
      console.error('Error preparando filtros:', error);
      setLoadingState(false);
      return;
    }

    const requestData = buildProductsUrl(params, page);

    fetch(requestData.url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`Error HTTP ${response.status}`);
      }

      return response.json();
    })
    .then(data => {
      const container = document.getElementById('products-container');
      const wasInspiracional = container.classList.contains('mode-inspiracional');
      const filterState = getFilterOpenState();
      const previousItemsCount = container.querySelectorAll('.card-animate').length;

      if (append) {
        container.insertAdjacentHTML('beforeend', data.products_html);
      } else {
        container.innerHTML = data.products_html;
      }

      document.getElementById('products-pagination').innerHTML = data.products_pagination_html;

      if (wasInspiracional) {
        container.classList.add('mode-inspiracional');
      }

      if (!append) {
        updateSidebarUI(data, filterState);
        updateBrowserUrl(requestData.params);
      }

      currentPage = page;

      window.requestAnimationFrame(() => {
        if (append) {
          const newItems = container.querySelectorAll('.card-animate');
          scrollToElement(newItems[previousItemsCount] || document.getElementById('products-pagination'));
        } else {
          scrollToProductsStart();
        }
      });
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Hubo un error al cargar el contenido');
    })
    .finally(() => {
      setLoadingState(false);
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    const filterToggleBtn = document.getElementById('filter-toggle-btn');
    const filterFormWrapper = document.getElementById('filter-form-wrapper');
    const filterToggleIcon = document.getElementById('filter-toggle-icon');

    if (filterToggleBtn && filterFormWrapper) {
      filterToggleBtn.addEventListener('click', function() {
        const isOpen = filterFormWrapper.classList.toggle('filter-open');
        filterToggleIcon.className = isOpen ? 'fas fa-times' : 'fas fa-sliders-h';
      });
    }

    const tabButtons = document.querySelectorAll('.tab-button');
    tabButtons.forEach(button => {
      button.addEventListener('click', function() {
        const targetTab = this.getAttribute('data-tab');

        if (targetTab === currentTab) return;

        tabButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');

        const container = document.getElementById('products-container');

        container.style.opacity = '0';
        setTimeout(() => {
          container.classList.add('switching-mode');
          container.classList.toggle('mode-inspiracional', targetTab === 'inspiracional');
          container.offsetHeight;
          container.classList.remove('switching-mode');
          container.style.opacity = '1';
        }, 250);

        currentTab = targetTab;
      });
    });

    bindFilterControls();

    document.addEventListener('click', function(e) {
      if (e.target.closest('.load-more-products-btn')) {
        e.preventDefault();
        const button = e.target.closest('.load-more-products-btn');
        const page = parseInt(button.getAttribute('data-page'), 10);

        if (!Number.isNaN(page)) {
          loadContent(page, true);
        }
      }
    });

  });
</script>

<script src="https://cdn.tailwindcss.com"></script>

<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          montserrat: ['Montserrat', 'sans-serif'],
          inter: ['Inter', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
@endpush
