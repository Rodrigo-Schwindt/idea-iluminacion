@php
  $shownCount = min($products->currentPage() * $products->perPage(), $products->total());
@endphp

<div class="products-load-more text-center">
  <div class="pagination-info mb-3">
    Mostrando <strong>{{ $shownCount }}</strong> de <strong>{{ $products->total() }}</strong> productos
  </div>

  @if($products->hasMorePages())
    <button
      type="button"
      class="load-more-products-btn"
      data-page="{{ $products->currentPage() + 1 }}"
    >
      Cargar m&aacute;s
    </button>
  @else
    <p class="products-end-message">Ya est&aacute;s viendo todos los productos</p>
  @endif
</div>
