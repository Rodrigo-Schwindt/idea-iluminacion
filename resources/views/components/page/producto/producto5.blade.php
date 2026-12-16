
<div class="fade-in">
<div class="overflow-hidden">
  @include('components.page.producto.hero')
</div>

<div class="px-[26px] mx-auto max-[1199px]:px-4">
  @include('components.page.producto.carruselitem')

    <div>
      @include('components.page.producto.informacionTecnica')
    </div>

    <div class="row">
      @include('components.page.producto.section9')
    </div>
  <div class="row">
    @include('components.page.producto.section10', [
      'title2Class' => 'text-black text-right text-[35px] font-bold leading-normal pt-[20px] pb-[18px]',
      'desc2Class' => 'text-black text-right text-[20px] font-normal leading-normal',
    ])
  </div>
  <div class="row mt-[120px] max-[1199px]:mt-[48px] mb-[40px]">
    @include('components.page.producto.section11', [
      'titleClass3' => 'w-[394px] text-black text-[35px] font-normal leading-normal',
      'fonte2' => 'text-black text-[20px] font-normal leading-normal pt-[35px]',
      'imgClass3' => 'w-[648px] max-[1199px]:w-full h-[628px] max-[1199px]:h-[300px] object-cover',
    ])
  </div>
  @include('components.page.producto.comparalos')
 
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
</div>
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