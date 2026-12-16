
<div class="prod2-hero-wrap overflow-hidden">
  @include('components.page.producto.hero')
</div>
<style>
@media (max-width: 1199px) {
    .prod2-hero-wrap {
        height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}
</style>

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
      'title2Class' => 'text-black text-right text-[35px] font-bold leading-normal pt-[20px] pb-[18px]',
      'desc2Class' => 'text-black text-right text-[22px] font-normal leading-normal',
    ])
  </div>
  @include('components.page.producto.comparalos')
  <div class="row pt-[112px] max-[1199px]:pt-[48px]">
    @include('components.page.producto.section7')
  </div>
    <div class="pt-[25px]">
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
</div>