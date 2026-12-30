@if($category && ($category->custom2_title || $category->custom2_description || $category->custom2_url || $category->custom2_image))
<div class="col-sm-12 col-md-6 d-flex s6-text-col prod-anim">
  <div class="flex flex-col">
    @if($category->custom2_title)
      <h2 class="s6-title mb-[22px]" style="font-size: 42px">
        {{ $category->custom2_title }}
      </h2>
    @endif
    @if($category->custom2_description)
      <div class="note-editable">
        <div style="font-size: 25px" class="custom-description note-editable s6-desc">
          {!! $category->custom2_description !!}
        </div>
      </div>
    @endif
    @if($category->custom2_url)
      <div class="mt-auto pt-[24px]">
        <a href="{{ $category->custom2_url }}"  class="text-white text-center text-[15px] font-semibold leading-normal rounded-[20px] bg-black/60 w-[107px] h-[44px] justify-center flex items-center" style="color: white; border:none; border-radius:20px; background-color:#00000099;">Más info</a>
      </div>
    @endif
  </div>
</div>

@if($category->custom2_image)
<div class="s6-img-col h-[500px] w-full  flex items-center justify-center prod-anim prod-anim-delay-1">
<a href="{{ asset($category->custom2_image) }}" 
   data-lightbox="gallery-s6-{{ $category->id }}" 
   data-title="{{ $category->custom2_title }}" 
   style="display:block;width:100%;height:100%;">
    <img src="{{ asset($category->custom2_image) }}"
         alt="{{ $category->custom2_title ?: $category->category_title }}"
         class="object-cover w-full h-full"
         style="object-position: center {{ $category->custom2_image_position ?? 'center' }};">
</a>
</div>
@endif
@endif

<style>
  .custom-description * {
    line-height: 2 !important;
    padding-left: 0 !important;
  }

@media (min-width: 1200px) {
    .s6-text-col {
        flex: 1 !important;
        text-align: right !important;
    }
    .s6-text-col > div {
        width: 100% !important;
        align-items: flex-end !important;
    }
    .s6-text-col .mt-auto {
        margin-left: auto !important;
    }
    .s6-img-col {
        flex: 1 !important;
        width: auto !important;
    }
}

@media (max-width: 1199px) {
    .s6-text-col {
        width: 100% !important;
        padding: 0 16px !important;
    }
    .s6-title {
        font-size: 26px !important;
        margin-bottom: 14px !important;
    }
    .s6-desc {
        font-size: 17px !important;
    }
    .s6-img-col {
        width: 100% !important;
        height: 300px !important;
    }
}
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { margin: 0 0 10px !important; font-size: 20px !important; }

.s6-img-col {
    height: 500px !important;
    max-height: 500px !important;
}

@media (min-width: 1200px) {
    .s6-img-col {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
}

.s6-img-col > a {
    height: 100% !important;
}

@media (max-width: 1199px) {
    .s6-img-col {
        height: 300px !important;
        max-height: 300px !important;
    }
}
</style>
