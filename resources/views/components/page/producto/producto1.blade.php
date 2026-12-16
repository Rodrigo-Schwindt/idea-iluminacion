<div class="fade-in">
<div class="overflow-hidden">
@include('components.page.producto.hero')
</div>

<div class="px-[26px] mx-auto items-end max-[1199px]:px-4">
    @include('components.page.producto.carruselitem')
  <div class="row justify-content-between mb-4">
    <div>
      @include('components.page.producto.informacionTecnica')
    </div>
  </div>
  <div class="mt-[112px] max-[1199px]:mt-[56px]">
    @include('components.page.producto.section5')
  </div>
  <div class="row mt-[112px] max-[1199px]:mt-[56px]">
    @include('components.page.producto.section6')
  </div>
</div>

  <div class="px-[26px] mx-auto ">
    @include('components.page.producto.section8')
  </div>
    <div class="pt-[25px] px-[26px] mx-auto max-[1199px]:px-4">
    @include('partials.product-downloads')
  </div>
  <div class="px-[26px] mx-auto max-[1199px]:px-4">
    @include('components.page.proyectos-producto')
    @include('components.page.articulos')
  </div>
  
  <div class="pt-[72px] mb-[16px] px-[26px] mx-auto max-[1199px]:px-4">
    @include('components.page.accesoriosobject')
  </div>
   <div class="px-[26px] mx-auto max-[1199px]:px-4">
    @include('components.page.inspiracion')
  </div>
   <div class="mb-5 px-[26px] mx-auto max-[1199px]:px-4">
    @include('components.page.producto.teInteresa')
  </div>
  @if(isset($categoryProducts) && $categoryProducts->count() > 0)
  <div class="mt-[53px] mb-[19px] px-[26px] mx-auto max-[1199px]:px-4">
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
