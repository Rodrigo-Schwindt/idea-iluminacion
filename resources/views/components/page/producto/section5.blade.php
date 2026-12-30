@if($category && $category->custom1_image)
<div class="flex gap-[24px] max-[1199px]:flex-col-reverse max-[1199px]:gap-[32px] prod-anim">
<div class="{{ $conteClass ?? 'col-sm-12 col-md-6  h-[500px] w-full  flex items-center justift-center'}} s5-img-col">
  <div class="carousel-container-s5">
    <div class="carousel-track-s5" id="track5-{{ $category->id }}">
      <div class="carousel-slide-s5">
        <a href="{{ asset($category->custom1_image) }}" data-lightbox="gallery-s5-{{ $category->id }}" data-title="{{ $category->custom1_title ?? '' }}">
          <img src="{{ asset($category->custom1_image) }}" alt="{{ $category->custom1_title ?: $category->category_title }}" class="object-cover" style="object-position: center {{ $category->custom1_image_position ?? 'center' }};">
        </a>
      </div>
      @for($i = 1; $i <= 9; $i++)
        @php $field = "custom_imageca$i"; $posField = "custom_imageca{$i}_position"; @endphp
        @if($category->$field)
          <div class="carousel-slide-s5">
            <a href="{{ asset($category->$field) }}" data-lightbox="gallery-s5-{{ $category->id }}">
              <img src="{{ asset($category->$field) }}" alt="Slide {{ $i }}" class="object-cover" style="object-position: center {{ $category->$posField ?? 'center' }};">
            </a>
          </div>
        @endif
      @endfor
    </div>
    <div class="carousel-dots-s5" id="dots5-{{ $category->id }}"></div>
  </div>
</div>
<div class="col-sm-12 col-md-6 d-flex s5-text-col">
  <div class="{{ $contClass ?? 'w-[420px] mt-auto flex flex-col'}} s5-text-inner">
    @if($category && $category->custom1_title)
      <h2 class="{{ $titleClass ?? 'text-black text-[43px] font-light  mb-4'}}">{{ $category->custom1_title }}</h2>
    @endif

    @if($category && $category->custom1_description)
     <div class="note-editable">
    <p class="{{ $descClass ?? 'text-black text-[31px] font-light ' }} ">
      {!! $category->custom1_description !!}
    </p>
    </div>
  @endif
  @if($category->custom1_url)
    <div class="mt-auto pt-[24px]">
      <a href="{{ $category->custom1_url }}" class="text-white text-center text-[15px] font-semibold leading-normal rounded-[20px] bg-black/60 w-[107px] h-[44px] justify-center flex items-center" style="color: white; border:none; border-radius:20px; background-color:#00000099;">Más info</a>
    </div>
  @endif
  </div>
</div>
<style>
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { margin: 0 0 10px !important; font-size: 20px !important; }

.carousel-container-s5 {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.carousel-track-s5 {
    display: flex;
    width: 100%;
    height: 100%;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.carousel-track-s5::-webkit-scrollbar {
    display: none;
}

.carousel-slide-s5 {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
    scroll-snap-align: start;
    display: flex;
    align-items: center;
    justify-content: center;
}

.carousel-slide-s5 a {
    display: block;
    width: 100%;
    height: 100%;
}

.carousel-slide-s5 img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.carousel-dots-s5 {
    position: absolute;
    bottom: 25px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    z-index: 20;
}

.dot-s5 {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    border: none;
    cursor: pointer;
    transition: background 0.3s;
    padding: 0;
}

.dot-s5.active {
    background-color: #BC6935 !important;
}

@media (min-width: 1200px) {
    .s5-img-col {
        flex: 1 !important;
        width: auto !important;
    }
    .s5-text-col {
        flex: 1 !important;
    }
    .s5-text-inner {
        width: 100% !important;
        text-align: right !important;
        align-items: flex-end !important;
        margin-top: 0 !important;
        padding-top: 3rem !important;
    }
    .s5-text-inner .mt-auto {
        margin-left: auto !important;
    }
}

@media (max-width: 1199px) {
    .s5-img-col {
        width: 100% !important;
        height: 300px !important;
    }
    .s5-text-inner {
        width: 100% !important;
        margin-top: 0 !important;
        padding-left: 0 !important;
    }
    .s5-text-inner h2 {
        font-size: 28px !important;
    }
    .s5-text-inner p {
        font-size: 18px !important;
    }
}

.s5-img-col {
    height: 500px !important;
    max-height: 500px !important;
}

@media (min-width: 1200px) {
    .s5-img-col,
    .s5-text-col {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}

.s5-img-col .carousel-container-s5 {
    height: 100% !important;
}

@media (max-width: 1199px) {
    .s5-img-col {
        height: 300px !important;
        max-height: 300px !important;
    }
}
</style>

<script>
    (function() {
        const track = document.getElementById('track5-{{ $category->id }}');
        const dotsContainer = document.getElementById('dots5-{{ $category->id }}');
        const slides = track.querySelectorAll('.carousel-slide-s5');
        let currentIndex = 0;
        let autoPlayInterval;

        function goToSlide(index) {
            currentIndex = index;
            track.scrollLeft = track.offsetWidth * currentIndex;
            updateDots();
        }

        function updateDots() {
            const dots = dotsContainer.querySelectorAll('.dot-s5');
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
                dot.classList.add('dot-s5');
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
</div>
@endif
