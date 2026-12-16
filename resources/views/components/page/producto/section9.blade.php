@if($category && $category->custom_image)
<section class="w-full bg-white pt-[128px] max-[1199px]:pt-[56px] prod-anim">
    <div class="flex items-start gap-[24px] max-[1199px]:flex-col max-[1199px]:gap-[28px]">
        <div class="w-full flex flex-col s9-text-col">
            @if($category->custom_title)
                <h2 class="text-black text-[48px] max-[1199px]:text-[28px] font-normal leading-normal mb-[20px] max-[1199px]:mb-[20px]">
                    {{ $category->custom_title }}
                </h2>
            @endif

            @if($category->custom_description)
            <div class="note-editable">
                <h3 class="  mb-[20px] max-w-[400px] note-editable">
                    {!! $category->custom_description !!}
                </h3>
            </div>
            @endif

            @if($category->custom_url)
              <div class="mt-auto pt-[24px]">
                <a href="{{ $category->custom_url }}"  class="text-white text-center text-[15px] font-semibold leading-normal rounded-[20px] bg-black/60 w-[107px] h-[44px] justify-center flex items-center" style="color: white; border:none; border-radius:20px; background-color:#00000099;">Más info</a>
              </div>
            @endif

        </div>

        <div class="w-full s9-img-col">
            {{-- Contenedor del Carrusel --}}
            <div class="carousel-container-custom">
                <div class="carousel-track-custom" id="track-{{ $category->id }}">
                    {{-- Imagen principal --}}
                    <div class="carousel-slide-custom">
                        <a href="{{ asset($category->custom_image) }}" data-lightbox="gallery-s9-{{ $category->id }}">
                            <img src="{{ asset($category->custom_image) }}" alt="Slide 0" class="object-cover" style="object-position: center {{ $category->custom_image_position ?? 'center' }};">
                        </a>
                    </div>

                    {{-- Imágenes adicionales --}}
                    @for($i = 1; $i <= 9; $i++)
                        @php $field = "custom_imageca$i"; $posField = "custom_imageca{$i}_position"; @endphp
                        @if($category->$field)
                            <div class="carousel-slide-custom">
                                <a href="{{ asset($category->$field) }}" data-lightbox="gallery-s9-{{ $category->id }}">
                                    <img src="{{ asset($category->$field) }}" alt="Slide {{ $i }}" class="object-cover" style="object-position: center {{ $category->$posField ?? 'center' }};">
                                </a>
                            </div>
                        @endif
                    @endfor
                </div>

                {{-- Dots Dinámicos --}}
                <div class="carousel-dots-custom" id="dots-{{ $category->id }}"></div>
            </div>
        </div>
    </div>
</section>

<style>

.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { margin: 0 0 10px !important; font-size: 20px !important; }

@media (min-width: 1200px) {
    .s9-text-col {
        flex: 1 !important;
        text-align: right !important;
        align-items: flex-end !important;
    }
    .s9-text-col .mt-auto {
        margin-left: auto !important;
    }
    .s9-img-col {
        flex: 1 !important;
    }
    .s9-img-col .carousel-container-custom {
        width: 100% !important;
    }
    .s9-img-col .carousel-slide-custom img {
        width: 100% !important;
    }
}

.carousel-container-custom {
        position: relative;
        width: 648px;
        height: 500px;
        overflow: hidden;
        background: #f5f5f5;
    }

    @media (max-width: 1199px) {
        .carousel-container-custom {
            width: 100% !important;
            height: 300px !important;
        }
        .carousel-slide-custom img {
            width: 100% !important;
            height: 300px !important;
        }
    }

    /* El track que hace el scroll */
    .carousel-track-custom {
        display: flex;
        width: 100%;
        height: 100%;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        -ms-overflow-style: none; /* Ocultar scrollbar IE */
        scrollbar-width: none;    /* Ocultar scrollbar Firefox */
    }

    .carousel-track-custom::-webkit-scrollbar {
        display: none; /* Ocultar scrollbar Chrome/Safari */
    }

    /* Cada Slide */
    .carousel-slide-custom {
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        scroll-snap-align: start;
    }

    .carousel-slide-custom a {
        display: block;
        width: 100%;
        height: 100%;
    }

    .carousel-slide-custom img {
        width: 648px;
        height: 500px;
        object-fit: cover;
        display: block;
    }

    /* Estilo de los Dots igual a los que tenías */
    .carousel-dots-custom {
        position: absolute;
        bottom: 25px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        gap: 10px;
        z-index: 20;
    }

    .dot-custom {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.5);
        border: none;
        cursor: pointer;
        transition: background 0.3s;
        padding: 0;
    }

    .dot-custom.active {
        background-color: #BC6935 !important;
    }

.s9-img-col .carousel-container-custom {
    width: 100% !important;
    height: 500px !important;
    max-height: 500px !important;
}

.s9-img-col .carousel-slide-custom img {
    width: 100% !important;
    height: 100% !important;
}

@media (max-width: 1199px) {
    .s9-img-col .carousel-container-custom {
        height: 300px !important;
        max-height: 300px !important;
    }
}
</style>

<script>
    (function() {
        const track = document.getElementById('track-{{ $category->id }}');
        const dotsContainer = document.getElementById('dots-{{ $category->id }}');
        const slides = track.querySelectorAll('.carousel-slide-custom');
        let currentIndex = 0;
        let autoPlayInterval;

        function goToSlide(index) {
            currentIndex = index;
            track.scrollLeft = track.offsetWidth * currentIndex;
            updateDots();
        }

        function updateDots() {
            const dots = dotsContainer.querySelectorAll('.dot-custom');
            dots.forEach((d, i) => {
                d.classList.toggle('active', i === currentIndex);
            });
        }

      
        function resetAutoPlay() {
            clearInterval(autoPlayInterval);
            startAutoPlay();
        }

        function startAutoPlay() {
            autoPlayInterval = setInterval(() => {
                currentIndex = (currentIndex + 1) % slides.length;
                goToSlide(currentIndex);
            }, 6000);
        }

        if (slides.length > 1) {
            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.classList.add('dot-custom');
                if (i === 0) dot.classList.add('active');
                
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goToSlide(i);
                    resetAutoPlay();
                });
                dotsContainer.appendChild(dot);
            });

            track.addEventListener('click', (e) => {
                if (e.target.closest('a[data-lightbox]')) return;
                currentIndex = (currentIndex + 1) % slides.length;
                goToSlide(currentIndex);
                resetAutoPlay();
            });

            track.addEventListener('scroll', () => {
                const newIndex = Math.round(track.scrollLeft / track.offsetWidth);
                if (newIndex !== currentIndex) {
                    currentIndex = newIndex;
                    updateDots();
                  
                }
            });

            startAutoPlay();
        }
    })();
</script>
@endif