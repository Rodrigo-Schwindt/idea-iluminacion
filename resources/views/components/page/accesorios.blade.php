<div class="relacionados-carousel mb-10">
    @foreach ($categoryProducts as $relatedProduct)
        @php
            $hasHover = !is_null($relatedProduct->inspirational_image_url);
        @endphp

        <div class="px-2">
            <div class="card-image-wrapper position-relative {{ $hasHover ? 'has-hover' : '' }}" style="position: relative;">
                <a href="{{ url('/producto/' . $relatedProduct->id) }}"
                   class="d-block text-decoration-none">
                    <div class="card-image d-flex justify-content-center align-items-center" style="overflow: hidden; background: white !important;">
                        @if($relatedProduct->pimcore_image_url)
                            <img src="{{ $relatedProduct->pimcore_image_url }}" 
                                 class="category-image-full img-1" 
                                 alt="{{ $relatedProduct->display_title }}">

                            @if($hasHover)
                                <img src="{{ $relatedProduct->inspirational_image_url }}"
                                     class="category-image-full img-2"
                                     alt="{{ $relatedProduct->display_title }}"
                                     style="display: none;"
                                     loading="lazy">
                            @endif
                        @else
                            <div class="no-image">Sin imagen</div>
                        @endif
                    </div>

                    <div class="product-overlay" style="
                        position: absolute; 
                        top: 0; 
                        right: 0; 
                        bottom: 0; 
                        left: 0; 
                        border-radius: 6px; 
                        background: rgba(0,0,0,0.1); 
                        pointer-events: none; 
                        z-index: 1;
                        transition: background-color 0.3s ease;">
                    </div>
                </a>

                {{-- Corazón de favoritos - FUERA del link --}}
                <div class="favorite-heart-wrapper" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
                    <x-favorite-heart type="product" :id="$relatedProduct->id" />
                </div>
            </div>
            <p style="margin-top: 16px; font-size: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $relatedProduct->display_title }}</p>
        </div>
    @endforeach
</div>

@push('css')
<style>
.relacionados-carousel .slick-dots {
    bottom: -40px !important; 
}

.relacionados-carousel {
    margin-bottom: 60px !important;
}

.relacionados-carousel .slick-dots li button {
    width: 10px !important;
    height: 10px !important;
    padding: 0 !important;
    border-radius: 50% !important;
    background-color: #D9D9D9 !important;
}

.relacionados-carousel .slick-dots li button:before {
    content: '' !important;
}

.relacionados-carousel .slick-dots li.slick-active button {
    background-color: #BC6935 !important;
}

.relacionados-carousel .slick-slide {
    position: relative;
}

.relacionados-carousel .slick-track {
    margin-left: 0 !important;
}

.relacionados-carousel .card-image-wrapper {
    position: relative !important;
    overflow: visible !important;
}

.relacionados-carousel .card-image {
    height: 365px;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
}

.relacionados-carousel .card-image img.img-1 {
    display: block !important;
    opacity: 1;
}

.relacionados-carousel .card-image img {
    width: auto;
    height: 365px;
    object-fit: contain !important;
}

.relacionados-carousel .category-image-full {
    width: 100%;
    height: auto;
    object-fit: contain;
}

.relacionados-carousel .category-image-full.img-2 {
    object-fit: cover !important;
}

.relacionados-carousel .card-image:has(.img-2):hover .img-1 {
    display: none !important;
}

.relacionados-carousel .card-image:has(.img-2):hover .img-2 {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover !important;
}

.relacionados-carousel .card-image:not(:has(.img-2)):hover img.img-1 {
    display: block !important;
}

.relacionados-carousel .no-image {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #999;
}

.relacionados-carousel .product-overlay {
    transition: background-color 0.3s ease !important;
}

.relacionados-carousel .card-image-wrapper.has-hover:hover .product-overlay {
    background: transparent !important;
}



/* FIX PARA EL SVG DEL CORAZÓN */
.relacionados-carousel .favorite-heart-wrapper {
    width: auto !important;
    height: auto !important;
    display: inline-block !important;
}

.relacionados-carousel .favorite-heart-btn {
    position: relative;
    z-index: 100 !important;
    border: none !important;
    background: none !important;
    padding: 0 !important;
    cursor: pointer !important;
    display: inline-block !important;
    width: auto !important;
    height: auto !important;
}

.relacionados-carousel .favorite-heart-btn svg {
    display: block !important;
    width: 25px !important;
    height: 22px !important;
}

.relacionados-carousel .favorite-heart-btn .heart-outline {
    width: 25px !important;
    height: 22px !important;
    display: block !important;
}

.relacionados-carousel .favorite-heart-btn .heart-filled {
    width: 25px !important;
    height: 22px !important;
    display: none !important;
}

.relacionados-carousel .favorite-heart-btn[data-favorited="true"] .heart-outline {
    display: none !important;
}

.relacionados-carousel .favorite-heart-btn[data-favorited="true"] .heart-filled {
    display: block !important;
}

@media (min-width: 1370px) {
    .relacionados-carousel .card-image { height: 530px; }
    .relacionados-carousel .card-image img { height: 530px; }
}
</style>
@endpush

@push('scripts')
<script>
function checkMobileDotsRelacionados() {
    if ($(window).width() < 768) {
        const dots = $('.relacionados-carousel .slick-dots li').length;
        $('.relacionados-carousel .slick-dots').toggle(dots <= 10);
    } else {
        $('.relacionados-carousel .slick-dots').show();
    }
}

$(document).ready(function(){
    $('.relacionados-carousel').on('init', function() {
        checkMobileDotsRelacionados();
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

    $(window).on('resize', checkMobileDotsRelacionados);
});
</script>
@endpush
