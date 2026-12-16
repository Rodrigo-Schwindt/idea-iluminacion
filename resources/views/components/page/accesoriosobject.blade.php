@php
    $sourceProduct = $product->isPadre()
        ? $product
        : (\App\Models\Product::withoutGlobalScopes()
            ->where('product_folder', $product->product_folder)
            ->whereNull('codigo_agrupa')
            ->first() ?? $product);

    $accesories = collect($sourceProduct->pimcore_data['accesories'] ?? [])
        ->map(fn($a) => $a['parent'] ?? null)
        ->filter(fn($p) => isset($p['name']))
        ->unique('name')
        ->values();
@endphp

@if($accesories->isNotEmpty())
    <h2 class="text-black text-[36px] font-light leading-normal pb-[16px]">Accesorios</h2>
<div class="accesoriosobject-carousel pb-3">
    @foreach ($accesories as $accesory)
        <div class="px-2">
            <div class="card-image-wrapper position-relative" style="position: relative;">
                <div class="acc-card-image" style="height: 365px; display: flex; justify-content: center; align-items: center; border-radius: 6px; overflow: hidden; position: relative; background: white;">
                    @if(isset($accesory['mainImage']['fullpath']))
                        @php $imgUrl = 'https://pim.ideailuminacion.com.ar' . $accesory['mainImage']['fullpath']; @endphp
                        <a href="{{ $imgUrl }}" data-lightbox="gallery-accesorios" data-title="{{ $accesory['name'] }}" style="display:block;width:100%;height:100%;">
                            <img src="{{ $imgUrl }}"
                                 class="block h-full w-full object-cover"
                                 alt="{{ $accesory['name'] }}"
                                 style="height: 100%; width: 100%; object-fit: cover; object-position: center;">
                        </a>
                    @else
                        <div class="flex items-center justify-center h-full text-gray-500">
                            Sin imagen
                        </div>
                    @endif
                    <div style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; border-radius: 6px; background: rgba(0,0,0,0.1); pointer-events: none; z-index: 1;"></div>
                </div>
                <p class="mt-[16px] text-[16px] text-gray-900" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $accesory['name'] }}</p>
            </div>
        </div>
    @endforeach
</div>

@include('components.page.codigos-accesorios')

@push('css')
<style>
.accesoriosobject-carousel .slick-dots {
    bottom: -40px !important;
}


.accesoriosobject-carousel .slick-dots li button {
    width: 10px !important;
    height: 10px !important;
    padding: 0 !important;
    border-radius: 50% !important;
    background-color: #D9D9D9 !important;
}

.accesoriosobject-carousel .slick-dots li button:before {
    content: '' !important;
}

.accesoriosobject-carousel .slick-dots li.slick-active button {
    background-color: #BC6935 !important;
}

.accesoriosobject-carousel .slick-slide {
    position: relative;
}

.accesoriosobject-carousel .slick-track {
    margin-left: 0 !important;
}

.accesoriosobject-carousel .card-image-wrapper {
    position: relative !important;
    overflow: visible !important;
}

@media (min-width: 1370px) {
    .accesoriosobject-carousel .acc-card-image { height: 530px !important; }
}
</style>
@endpush

@push('scripts')
<script>
function checkMobileDotsAccesorios() {
    if ($(window).width() < 768) {
        const dots = $('.accesoriosobject-carousel .slick-dots li').length;
        $('.accesoriosobject-carousel .slick-dots').toggle(dots <= 10);
    } else {
        $('.accesoriosobject-carousel .slick-dots').show();
    }
}

$(document).ready(function(){
    $('.accesoriosobject-carousel').on('init', function() {
        checkMobileDotsAccesorios();
    }).slick({
        slidesToShow: 4,
        slidesToScroll: 4,
        dots: true,
        arrows: true,
        infinite: false,
        responsive: [
            {
                breakpoint: 1200,
                settings: { slidesToShow: 3, slidesToScroll: 3 }
            },
            {
                breakpoint: 992,
                settings: { slidesToShow: 2, slidesToScroll: 2 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 1, slidesToScroll: 1 }
            }
        ]
    });

    $(window).on('resize', checkMobileDotsAccesorios);
});
</script>
@endpush
@endif
