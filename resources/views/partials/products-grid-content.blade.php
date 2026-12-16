@if($showParents)
  @forelse($products as $product)
    @php
      $hasHover = !is_null($product->inspirational_image_url);
    @endphp

    <div class="product-col-normal card-animate" style="--product-card-delay: {{ min($loop->index * 45, 360) }}ms;">
      <div class="card-image-wrapper relative {{ $hasHover ? 'has-hover' : '' }}">
        <a href="{{ $product->url_tarjeta ?? url('/producto/' . $product->first_child_id) }}" class="block">
          <div class="card-image flex justify-center items-center" style="overflow: hidden">
            @if($product->pimcore_image_url)
              <img src="{{ $product->pimcore_image_url }}" alt="{{ $product->display_title }}" class="category-image-full img-1">

              @if($hasHover)
                <img src="{{ $product->inspirational_image_url }}" alt="{{ $product->display_title }}" class="category-image-full img-2" loading="lazy">
              @endif
            @else
              <div class="no-image">Sin imagen</div>
            @endif
          </div>

          <div class="product-overlay"></div>
        </a>

        <div class="absolute" style="top: 20px; right: 20px; z-index: 2;">
          <x-favorite-heart type="product" :id="$product->id" class="z-index: 2;" />
        </div>
      </div>
      <p style="margin-top: 16px; font-size: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->display_title }}</p>
    </div>
  @empty
    <div class="w-full text-center py-5">
      <p class="text-muted">No hay productos disponibles.</p>
    </div>
  @endforelse
@else
  @forelse($products as $product)
    @php
      $hasHover = !is_null($product->inspirational_image_url);
    @endphp

    <div class="product-col-normal card-animate" style="--product-card-delay: {{ min($loop->index * 45, 360) }}ms;">
      <div class="card-image-wrapper relative {{ $hasHover ? 'has-hover' : '' }}">
        <a href="{{ $product->url_tarjeta ?? url('/producto/' . ($product->first_child_id ?? $product->id)) }}" class="block">
          <div class="card-image flex justify-center items-center" style="overflow: hidden">
            @if($product->pimcore_image_url)
              <img src="{{ $product->pimcore_image_url }}" class="category-image-full img-1" alt="{{ $product->display_title }}">

              @if($hasHover)
                <img src="{{ $product->inspirational_image_url }}" class="category-image-full img-2" alt="{{ $product->display_title }}" loading="lazy">
              @endif
            @else
              <div class="no-image">Sin imagen</div>
            @endif
          </div>

          <div class="product-overlay"></div>
        </a>

        <div class="absolute" style="top: 20px; right: 20px; z-index: 2;">
          <x-favorite-heart type="product" :id="$product->id" class="z-index: 2;" />
        </div>
      </div>
      <p style="margin-top: 16px; font-size: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->display_title }}</p>
    </div>
  @empty
    <div class="w-full text-center py-5">
      <p class="text-muted">No se encontraron productos.</p>
    </div>
  @endforelse
@endif
