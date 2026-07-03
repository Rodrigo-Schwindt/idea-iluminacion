@if($showParents)
  @forelse($products as $index => $product)
    @php
      $isLarge = ($index === 3 || $index === 9);
      $hasInspirationalImage = !is_null($product->inspirational_image_url);
      $hasTechnicalImage = !is_null($product->pimcore_image_url);
    @endphp

    <div class="col-sm-12 {{ $isLarge ? 'col-md-8 product-col-large' : 'col-md-4 product-col-normal' }} card-animate" style="margin-bottom: 30px;">
      <div class="card-image-wrapper position-relative {{ ($hasInspirationalImage && $hasTechnicalImage) ? 'has-hover' : '' }}">
        <a href="{{ url('/producto/' . $product->first_child_id) }}" class="card-image inspirational-hover d-block" style="overflow: hidden;">
          @if($hasInspirationalImage)
            <img src="{{ $product->inspirational_image_url }}" alt="{{ $product->display_title }}" class="category-image-full img-1" style="object-fit: cover !important;">

            @if($hasTechnicalImage)
              <img src="{{ $product->pimcore_image_url }}" alt="{{ $product->display_title }}" class="category-image-full img-2" style="display: none;">
            @endif
          @elseif($hasTechnicalImage)
            <img src="{{ $product->pimcore_image_url }}" alt="{{ $product->display_title }}" class="category-image-full img-1" style="object-fit: contain !important;">
          @else
            <div class="no-image">Sin imagen</div>
          @endif

          @if($hasInspirationalImage && $hasTechnicalImage)
            <div class="inspirational-overlay"></div>
          @endif
        </a>

        @if(!$hasInspirationalImage)
        <div style="
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            border-radius: 6px;
            background: rgba(0,0,0,0.1);
            pointer-events: none;
            z-index: 1;">
        </div>
        @endif

        <div class="position-absolute" style="top: 20px; right: 20px; z-index: 30;">
          <x-favorite-heart type="product" :id="$product->id" />
        </div>
      </div>
    </div>
  @empty
    <div class="col-12 text-center py-5">
      <p class="text-muted">No hay productos disponibles.</p>
    </div>
  @endforelse
@else
  @forelse($products as $index => $product)
    @php
      $isLarge = ($index === 3 || $index === 9);
      $hasGallery = $product->galleryImages->count() > 0;
      $hasTechnical = !is_null($product->pimcore_image_url);
    @endphp

    <div class="col-sm-12 {{ $isLarge ? 'col-md-8 product-col-large' : 'col-md-4 product-col-normal' }} card-animate" style="margin-bottom: 30px;">
      <div class="card-image-wrapper position-relative">
        <a href="{{ url('/producto/' . $product->id) }}" class="card-image card-image21 inspirational-hover d-block" style="overflow: hidden; padding: 0">
          @if($hasGallery)
            <img src="{{ $product->galleryImages->first()->image_url }}" alt="{{ $product->display_title }}" class="img-1" style="width: 100%; height: 365px; object-fit: cover !important;">

            @if($hasTechnical)
              <img src="{{ $product->pimcore_image_url }}" alt="{{ $product->display_title }}" class="img-2" style="display: none;">
            @endif

            @if($hasTechnical)
              <div class="inspirational-overlay"></div>
            @endif
          @elseif($hasTechnical)
            <img src="{{ $product->pimcore_image_url }}" alt="{{ $product->display_title }}" class="img-1" style="width: 100%; height: 365px; object-fit: contain !important;">
          @else
            <div class="no-image">Sin imagen</div>
          @endif
        </a>

        <div class="position-absolute" style="top: 20px; right: 20px; z-index: 30;">
          <x-favorite-heart type="product" :id="$product->id" />
        </div>
      </div>
    </div>
  @empty
    <div class="col-12 text-center py-5">
      <p class="text-muted">No se encontraron productos.</p>
    </div>
  @endforelse
@endif
