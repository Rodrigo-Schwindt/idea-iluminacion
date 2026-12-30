<div class="flex gap-[24px] max-[1199px]:flex-col max-[1199px]:gap-[28px] items-center prod-anim">
    <div class="w-full md:w-1/2 flex s11-text-col">
        <div class="pl-[65px] max-[1199px]:pl-0 max-[1199px]:px-4">
          <h2 class="{{ $titleClass3 ?? 'mb-[22px] text-[48px] max-[1199px]:text-[28px] mt-[52px] max-[1199px]:mt-[8px]'}}">
            {{ $category->custom3_title }}
          </h2>
          @if($category && $category->custom3_description)
           <div class="note-editable">
            <div class="{{ $fonte2 ?? 'text-[20px] custom-description'}} note-editable">
              {!! $category->custom3_description !!}
            </div>
            </div>
          @endif
        </div>
    </div>

    <div class="{{ $imgClass3 ?? 'h-[500px] w-full max-[1199px]:h-[300px]'}} s11-img-col">
        <a href="{{ asset($category->custom3_image) }}" data-lightbox="gallery-s11-{{ $category->id }}" data-title="{{ $category->custom3_title ?? '' }}" style="display:block;width:100%;height:100%;">
            <img src="{{ asset($category->custom3_image) }}"
                 alt="{{ $category->custom3_title ?: $category->category_title }}"
                 class="object-cover w-full h-full"
                 style="object-position: center {{ $category->custom3_image_position ?? 'center' }};">
        </a>
    </div>
  </div>
  
  <style>
    .custom-description * {
      line-height: 2 !important;
      padding-left: 0 !important;
    }

@media (min-width: 1200px) {
    .s11-text-col {
        flex: 1 !important;
        width: auto !important;
        text-align: right !important;
    }
    .s11-text-col > div {
        width: 100% !important;
        text-align: right !important;
    }
    .s11-img-col {
        flex: 1 !important;
        width: auto !important;
    }
}

@media (max-width: 1199px) {
    .note-editable h1, .note-editable h1 span { font-size: 26px !important; }
    .note-editable h2, .note-editable h2 span { font-size: 22px !important; }
    .note-editable h3, .note-editable h3 span { font-size: 20px !important; }
    .note-editable p, .note-editable p span { font-size: 16px !important; }
}
    
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { margin: 0 0 10px !important; font-size: 20px !important; }

  
.s11-img-col {
    height: 500px !important;
    max-height: 500px !important;
}

.s11-img-col > a {
    height: 100% !important;
}

@media (max-width: 1199px) {
    .s11-img-col {
        height: 300px !important;
        max-height: 300px !important;
    }
}
</style>