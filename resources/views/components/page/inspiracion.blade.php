@if($inspirations->isNotEmpty())
<div class="mb-3">
    <h2 class="my-3 text-black text-[36px] font-light leading-normal">Inspiración</h2>
    <div class="inspiracion-carousel mb-10">
        @foreach($inspirations as $inspiration)
            <div class="px-2">
                <div class="card-image-wrapper position-relative" style="position: relative;">
                    <a href="{{ asset($inspiration->image) }}"
                       data-lightbox="inspiracion-{{ $inspiration->id }}"
                       class="d-block card-image"
                       style="overflow: hidden;">
                        <div style="height: 365px; overflow: hidden;">
                            <img src="{{ asset($inspiration->image) }}"
                                 class="img-1"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                 alt="{{ $inspiration->title }}">
                        </div>

                        <div class="card-overlay" style="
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

                    <div class="favorite-heart-wrapper" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
                        <x-favorite-heart type="inspiration" :id="$inspiration->id" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('css')
<style>
.inspiracion-carousel .slick-dots {
    bottom: -40px !important;
}

.inspiracion-carousel {
    margin-bottom: 60px !important;
}

.inspiracion-carousel .slick-dots li button:before {
    font-size: 10px;
    color: #D9D9D9;
    opacity: 1;
}

.inspiracion-carousel .slick-dots li.slick-active button:before {
    color: #BC6935 !important;
}

.inspiracion-carousel .slick-slide {
    position: relative;
}

.inspiracion-carousel .slick-track {
    margin-left: 0 !important;
}

.inspiracion-carousel .card-image-wrapper {
    position: relative !important;
    overflow: visible !important;
}

.inspiracion-carousel .card-image {
    height: 365px;
    display: block !important;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
    padding: 0 !important;
    margin: 0 !important;
}

.inspiracion-carousel .card-image img.img-1 {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Overlay hover effect */
.inspiracion-carousel .card-overlay {
    transition: background-color 0.3s ease !important;
}

.inspiracion-carousel .card-image:hover .card-overlay {
    background-color: transparent !important;
}

/* FIX PARA EL SVG DEL CORAZÓN */
.inspiracion-carousel .favorite-heart-wrapper {
    width: auto !important;
    height: auto !important;
    display: inline-block !important;
}

.inspiracion-carousel .favorite-heart-btn {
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

.inspiracion-carousel .favorite-heart-btn svg {
    display: block !important;
    width: 25px !important;
    height: 22px !important;
}

.inspiracion-carousel .favorite-heart-btn .heart-outline {
    width: 25px !important;
    height: 22px !important;
    display: block !important;
}

.inspiracion-carousel .favorite-heart-btn .heart-filled {
    width: 25px !important;
    height: 22px !important;
    display: none !important;
}

.inspiracion-carousel .favorite-heart-btn[data-favorited="true"] .heart-outline {
    display: none !important;
}

.inspiracion-carousel .favorite-heart-btn[data-favorited="true"] .heart-filled {
    display: block !important;
}

@media (min-width: 1370px) {
    .inspiracion-carousel .card-image { height: 530px; }
    .inspiracion-carousel .card-image > div { height: 530px !important; }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function(){
    $('.inspiracion-carousel').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        dots: true,
        arrows: true,
        infinite: false,
        responsive: [
            {
                breakpoint: 1200,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 992,
                settings: { slidesToShow: 2 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 1 }
            }
        ]
    });
});
</script>
@endpush
@endif
