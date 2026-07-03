@if($category && $category->custom4_image)
  <div class="w-full h-full">
    <a href="{{ asset($category->custom4_image) }}" data-lightbox="gallery-s7-{{ $category->id }}" style="display:block;width:100%;height:100%;">
      <img src="{{ asset($category->custom4_image) }}" alt="imagen" class="w-full h-full object-contain" style="object-position: center {{ $category->custom4_image_position ?? 'center' }};">
    </a>
  </div>
@endif