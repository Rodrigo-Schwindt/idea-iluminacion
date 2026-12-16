
<div class=" overflow-hidden">
  @include('components.page.producto.hero')
</div>

<div class="px-[26px] mx-auto max-[1199px]:px-4">
  @include('components.page.producto.carruselitem')
  <div class="row justify-content-between mb-4">
    <div>
      @include('components.page.producto.informacionTecnica')
    </div>
  </div>
  <div class="row">
    @include('components.page.producto.section9')
  </div>
  <div class="row">
    @include('components.page.producto.section10', [
      'conte' => 'text-end text-[35px]',
      'fonte' => 'text-black text-[35px] font-normal leading-normal mb-[30px]'
    ])
  </div>
</div>
  <div class="cortina-wrapper position-relative mt-[80px] max-[1199px]:mt-[40px] px-[26px] mx-auto max-[1199px]:px-4 prod-anim" id="cortinaRow" style="display: flex; gap: 16px; height: 600px; overflow: hidden;">
    <div class="img-nosotros d-block"
      onclick="fnCortina(event)"
      style="flex: 1; background-image: url({{ asset($category->buddy_image) }});">
      <div class="cortina position-absolute d-flex align-items-center justify-content-center"
        style="z-index: 20 !important;">
        <div class="img-content" style="background-image: url({{ asset($category->buddy_image2) }});"></div>
        <div class="mx-auto div-content" style="width: 90%">
          <div class="" style="max-width:600px">
            <h1 class=" mb-4" style="font-weight: bold; font-size:22px">{!! $category->buddy_title !!}</h1>
            {!! $category->buddy_description !!}
          </div>
        </div>
      </div>
      <button class="btn btn-nosotros text-white" style="font-size:22px">{!! $category->buddy_title2 !!}</button>
    </div>

    <div class="img-nosotros d-block"
      onclick="fnCortina(event)"
      style="flex: 1; background-image: url({{ asset($category->buddy2_image) }});">
      <div class="cortina position-absolute d-flex align-items-center justify-content-center"
        style="z-index: 19 !important;">
        <div class="img-content" style="background-image: url({{ asset($category->buddy2_image2) }});"></div>
        <div class="mx-auto div-content" style="width: 90%">
          <div class="" style="max-width:600px">
            <h1 class=" mb-4" style="font-weight: bold; font-size:22px">{!! $category->buddy2_title !!}</h1>
            {!! $category->buddy2_description !!}
          </div>
        </div>
      </div>
      <button class="btn btn-nosotros text-white" style="font-size:22px">{!! $category->buddy2_title2 !!}</button>
    </div>

    <div class="img-nosotros d-block"
      onclick="fnCortina(event)"
      style="flex: 1; background-image: url({{ asset($category->buddy3_image) }});">
      <div class="cortina position-absolute d-flex align-items-center justify-content-center"
        style="z-index: 18 !important;">
        <div class="img-content" style="background-image: url({{ asset($category->buddy3_image2) }});"></div>
        <div class="mx-auto div-content" style="width: 90%">
          <div class="" style="max-width:600px">
            <h1 class=" mb-4" style="font-weight: bold; font-size:22px">{!! $category->buddy3_title !!}</h1>
            {!! $category->buddy3_description !!}
          </div>
        </div>
      </div>
      <button class="btn btn-nosotros text-white" style="font-size:22px">{!! $category->buddy3_title2 !!}</button>
    </div>

  </div>
<div class="px-[26px] mx-auto max-[1199px]:px-4">
  @include('components.page.producto.comparalos')
  <div class="row mt-[119px] max-[1199px]:mt-[48px]">
    @include('components.page.producto.section7')
  </div>
    <div class="pt-[25px] ">
    @include('partials.product-downloads')
  </div>
  <div class="">
    @include('components.page.proyectos-producto')
    @include('components.page.articulos')
  </div>
  <div class="pt-[72px] mb-[16px]">
    @include('components.page.accesoriosobject')
  </div> 
   <div class="">
    @include('components.page.inspiracion')
  </div>
  <div class="">
    @include('components.page.producto.teInteresa')
  </div>
  @if(isset($categoryProducts) && $categoryProducts->count() > 0)
  <div class="mt-[53px] mb-[19px]">
    <h2 class="text-black text-[36px] max-[1199px]:text-[24px] font-light leading-normal mb-[19px]">Productos Relacionados</h2>
    @include('components.page.accesorios')
  </div>
@endif
</div>
@push('css')
<style>
  .btn-nosotros span {
    font-size: 20px
  }



  .img-nosotros{
    background-position: center;
    background-size: cover;
  }

  .btn-nosotros{
    text-align: left;
  }

  .cortina {
    background-size: 100%;
    background-position: center;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
    width: 100%;
    top: 0;
    bottom: 0;
    left: 0;
    pointer-events: none;
    overflow: hidden;
  }

  .cortina h1 {
    font-size: 40px !important
  }

  .cortina.expandir {
    transform: scaleX(1);
    pointer-events: auto;
  }

  .img-content{
    width: 45%;
    height: 100%;
  }

  .div-content{
    width: 90%;
    background-color: #E4E4E4;
    height: 100%;
    padding-left: 40px;
    padding-top: 50px;
  }

  @media (max-width: 1199px) {
    #cortinaRow {
      flex-direction: column !important;
      height: auto !important;
    }
    #cortinaRow .img-nosotros {
      height: 160px !important;
      min-height: 160px !important;
      flex-basis: 160px !important;
      flex-shrink: 0 !important;
      flex-grow: 0 !important;
    }
    .cortina h1 {
      font-size: 18px !important;
    }
    .div-content {
      padding-left: 20px !important;
      padding-top: 24px !important;
    }
  }

  @media (max-width: 767px) {
    .cortina {
      flex-direction: column !important;
      align-items: stretch !important;
      justify-content: flex-start !important;
    }
    .div-content {
      order: 1;
      width: 100% !important;
      height: 50% !important;
      flex: 0 0 50% !important;
      padding-left: 14px !important;
      padding-top: 14px !important;
      padding-right: 14px !important;
      padding-bottom: 10px !important;
      overflow-y: auto;
      box-sizing: border-box;
    }
    .img-content {
      order: 2;
      width: 100% !important;
      height: 50% !important;
      flex: 0 0 50% !important;
      background-size: cover !important;
      background-position: center !important;
    }
    .cortina h1 {
      font-size: 15px !important;
      margin-bottom: 6px !important;
    }
    .div-content p,
    .div-content li,
    .div-content span {
      font-size: 13px !important;
      line-height: 1.4 !important;
    }
  }
</style>
@endpush
@push('scripts')
<script>
  function fnCortina(event) {

  const node = event.target.closest('.img-nosotros')
  const cortina = node.querySelector('.cortina')  

  if (cortina.classList.contains('expandir')) 
    cortina.classList.remove('expandir')
  else
    cortina.classList.add('expandir')
}
</script>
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
@endpush