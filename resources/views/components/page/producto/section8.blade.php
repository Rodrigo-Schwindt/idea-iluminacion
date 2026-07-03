@if($category && $category->custom5_image)
  <div class=" w-auto overflow-hidden" style="margin-top: 54px;">
    
    <a href="{{ asset($category->custom5_image) }}" data-lightbox="gallery-s8-{{ $category->id }}" style="display:block;width:100%;height:100%;">
      <img src="{{ asset($category->custom5_image) }}"
           alt="{{ $category->name }}"
           class="w-full h-full object-contain"
           style="object-position: center {{ $category->custom5_image_position ?? 'center' }};">
    </a>
        </div>

  </div>
@endif