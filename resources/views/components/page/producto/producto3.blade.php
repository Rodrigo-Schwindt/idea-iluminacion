<div class="fade-in overflow-hidden overflow-x-hidden">
<div class=" overflow-hidden">
  @include('components.page.producto.hero')
</div>

<div class="px-[26px] mx-auto max-[1199px]:px-4">
  @include('components.page.producto.carruselitem')
  <div class="row justify-content-between">
    <div>
      @include('components.page.producto.informacionTecnica')
    </div>
  </div>
  <div class="row">
    @include('components.page.producto.section9')
  </div>
  <div class="row mt-[81px] max-[1199px]:mt-[40px]">
    @include('components.page.producto.section5', [
      'descClass' => 'text-black text-[20px] font-normal leading-normal w-[614px]',
      'titleClass' => 'text-black text-[35px] font-normal leading-normal',
      'contClass' => 'pt-[28px]',
      'conteClass' => 'col-sm-12 col-md-6 p-2 h-[354px] w-[489px] flex items-center justift-center'
    ])
  </div>
</div>
<div>
  <div>
    @include('components.page.producto.section8')
  </div>
</div>
@include('components.page.producto.comparalos')
<div class="row mt-[140px] max-[1199px]:mt-[56px]">
  @include('components.page.producto.section7')
</div>
<div class="px-[26px] mx-auto max-[1199px]:px-4">
    <div class="pt-[25px]  ">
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
</div>