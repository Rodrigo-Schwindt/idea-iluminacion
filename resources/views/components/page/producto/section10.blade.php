@php
    $sectionTitle = $category->custom2_title ?? $product->custom2_title;
    $sectionDescription = $category->custom2_description ?? $product->custom2_description;
    $sectionImage = $category->custom2_image ?? $product->custom2_image;
    $sectionImagePosition = $category->custom2_image_position ?? 'center';
@endphp

<div class="{{ $seccClass ?? 'grid grid-cols-1 md:grid-cols-2 gap-[24px] max-[1199px]:gap-[28px] items-center pt-[80px] max-[1199px]:pt-[40px]'}} prod-anim">
    <div class="{{ $imgwClass ?? 'text-center'}} s10-img-col">
        @if($sectionImage)
            <a href="{{ asset($sectionImage) }}" data-lightbox="gallery-s10-{{ $category->id ?? 0 }}" style="display:inline-block;">
                <img src="{{ asset($sectionImage) }}"
                     class="{{ $imgClass ?? 'w-[486px] max-[1199px]:w-full h-[500px] max-[1199px]:h-[300px]  mx-auto object-cover'}}"
                     alt="Detalle de producto"
                     style="object-position: center {{ $sectionImagePosition }};">
            </a>
        @endif
    </div>

    <div class="{{$conte ?? $conta ??  ''}} s10-text-col" style="display: flex; flex-direction: column;">
        <h3 class="{{ $titleClass ?? $title2Class ?? 'font-bold mb-[30px]'}}">{{ $sectionTitle }}</h3>

        @if($sectionDescription)
         <div class="note-editable">
            <div class="{{ $fonte ?? $descClass ?? $desc2Class ?? 'text-black text-[25px] font-normal leading-normal mb-[30px] note-editable'}}">
                {!! $sectionDescription !!}
            </div>
          </div>
        @endif

        @if(($category->custom2_url ?? null))
          <div style="margin-top: auto; padding-top: 24px;">
            <a href="{{ $category->custom2_url }}"  class="text-white text-center text-[15px] font-semibold leading-normal rounded-[20px] bg-black/60 w-[107px] h-[44px] justify-center flex items-center" style="color: white; border:none; border-radius:20px; background-color:#00000099;">Más info</a>
          </div>
        @endif
    </div>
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
    <style>
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { margin: 0 0 10px !important; font-size: 20px !important; }

@media (min-width: 1200px) {
    .s10-img-col img { width: 100% !important; max-width: 100% !important; }
    .s10-text-col { text-align: right !important; align-items: flex-end !important; }
    .s10-text-col [style*="margin-top: auto"] { margin-left: auto !important; }
}

.s10-img-col a {
    display: block !important;
    width: 100% !important;
}

.s10-img-col img {
    width: 100% !important;
    max-width: 100% !important;
    height: 500px !important;
    max-height: 500px !important;
    object-fit: cover !important;
}

@media (max-width: 1199px) {
    .s10-img-col img {
        height: 300px !important;
        max-height: 300px !important;
    }
}
</style> 
</div>