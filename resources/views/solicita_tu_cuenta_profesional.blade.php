@extends('layouts.apppage')
@section('title', 'Solicitá tu cuenta profesional')
@section('content')

<div class="relative bg-[#EFEFEF] cta-banner-wrap">
  <div class="flex flex-col md:flex-row px-[26px] mx-auto cta-banner-inner-wrap" style="height:505px">
    <div class="w-full md:w-[58.3%] flex pt-[113px] cta-banner-text-col">
      <div style="max-width: 800px" class="ml-[75px] cta-banner-text-inner">
        @if($section1->title1)
          <h2 class="mb-4 text-black text-[42px] font-light leading-normal">{{ $section1->title1 }}</h2>
        @endif
        <div class="text-[#757575] text-[16px] font-light leading-normal">{!! $section1->content1 !!}</div>
      </div>
    </div>
    <div class="w-full md:w-[41.7%] imagenPegada cta-banner-img-col">
      <img class="object-cover w-full h-full" src="{{ asset($section1->img1) }}" alt="Cuenta profesional Idea Iluminación">
    </div>
  </div>
</div>

<div class="bg-[#fff]">
  <div class="px-[26px] mx-auto px-4 pt-[91px] pb-[44px] max-[1199px]:pt-[48px]">


    <form action="{{ route('registrar.cliente') }}" method="post">
      @csrf
      <div class="flex flex-col gap-y-12">

        <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Nombre</label>
            <input type="text" name="nombre" class="custom-input-line">
          </div>
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Apellido</label>
            <input type="text" name="apellido" class="custom-input-line">
          </div>
        </div>

        <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Email</label>
            <input type="email" name="email" class="custom-input-line">
          </div>
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Teléfono</label>
            <input type="text" name="telefono" class="custom-input-line">
          </div>
        </div>

        <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Dirección</label>
            <input type="text" name="direccion" class="custom-input-line">
          </div>
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Código Postal</label>
            <input type="text" name="codigo_postal" class="custom-input-line">
          </div>
        </div>

        <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-2">Perfil profesional</label>
            <div class="relative custom-select-container" id="perfil-select-container">
              <div class="custom-select-trigger w-full h-[49px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">Seleccionar</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
              </div>
              <input type="hidden" name="rol_id" id="rol_id" value="">
              <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Seleccionar</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="1">Arquitecto/a</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="2">Diseñador de Interiores</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="3">Lighting Designer</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="4">Paisajista</div>
                <!-- <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="5">Comercializador</div> -->
              </div>
            </div>
          </div>
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Empresa</label>
            <input type="text" name="empresa" class="custom-input-line">
          </div>
        </div>

        <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Nombre de Usuario</label>
            <input type="text" name="usuario" class="custom-input-line">
          </div>
          <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full min-[1224px]:flex-1 min-[1224px]:min-w-0">
            <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Contraseña</label>
            <input type="text" name="contrasena" class="custom-input-line">
          </div>
        </div>

        <ul class="p-0 list-none flex flex-col gap-4">
          <li><input type="checkbox" name="terminos" class="mr-2"> <strong>Acepto <a href="#" id="open-terminos-modal" style="color: #BC6935; text-decoration: underline; cursor: pointer;">Términos y Condiciones</a></strong></li>
          <li><input type="checkbox" name="novedades" class="mr-2"> <strong>Deseo recibir novedades</strong></li>
        </ul>

        <div>
          <button type="submit" class="px-12 py-2 text-white bg-[#00000099] rounded-[30px] hover:bg-black transition-colors duration-300">
            Enviar
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<div id="terminos-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
  <div style="background:white; max-width:700px; width:90%; max-height:80vh; border-radius:12px; position:relative; display:flex; flex-direction:column;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding:24px 28px 16px; border-bottom:1px solid #e5e7eb;">
      <h3 style="font-size:20px; font-weight:600; margin:0;">Términos y Condiciones</h3>
      <button id="close-terminos-modal" style="background:none; border:none; font-size:24px; cursor:pointer; color:#666; line-height:1;">&times;</button>
    </div>
    <div style="padding:24px 28px; overflow-y:auto; flex:1; font-size:14px; line-height:1.6; color:#333;">
      {!! $section1->content2 ?? '' !!}
    </div>
  </div>
</div>

@endsection
<style>
  .custom-input-line {

    width: 100%;
    background-color: transparent;
    border: none;
    border-bottom: 1px solid #212529;
    padding: 0.5rem;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
    font-size: 16px;
  }

  .custom-input-line:focus {
    border-bottom-color: #000;
  }

  select.custom-input-line {
    background-color: transparent;
  }

  .custom-select-container { position: relative; }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }
  .custom-select-trigger .selected-text { color: #B1B1B1; }
  .custom-select-trigger.has-value .selected-text { color: #333; }

@media (max-width: 1199px) {
  .cta-banner-wrap {
    height: 400px !important;
    overflow: hidden;
  }
  .cta-banner-wrap::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.38);
    z-index: 2;
    pointer-events: none;
  }
  .cta-banner-inner-wrap {
    position: absolute !important;
    top: 0;
    left: 0;
    width: 100% !important;
    max-width: 100% !important;
    height: 100% !important;
  }
  .cta-banner-img-col {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 1;
  }
  .cta-banner-img-col img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
  }
  .cta-banner-text-col {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 3;
    padding-top: 0 !important;
    display: flex !important;
    align-items: center !important;
  }
  .cta-banner-text-inner {
    max-width: 100% !important;
    margin-left: 0 !important;
    padding: 0 24px !important;
  }
  .cta-banner-text-inner h2 {
    font-size: 26px !important;
    color: #fff !important;
    margin-bottom: 12px !important;
  }
  .cta-banner-text-inner > div {
    color: #fff !important;
    font-size: 14px !important;
  }
}
</style>
@push('scripts')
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('perfil-select-container');
    const trigger = container.querySelector('.custom-select-trigger');
    const optionsMenu = container.querySelector('.custom-options');
    const arrow = container.querySelector('.arrow-icon');
    const hiddenInput = container.querySelector('input[type="hidden"]');
    const selectedText = container.querySelector('.selected-text');

    trigger.addEventListener('click', () => {
        const isOpen = !optionsMenu.classList.contains('hidden');
        optionsMenu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    });

    container.querySelectorAll('.custom-options .option').forEach(option => {
        option.addEventListener('click', () => {
            const val = option.dataset.value;
            selectedText.textContent = option.textContent.trim();
            hiddenInput.value = val;
            optionsMenu.classList.add('hidden');
            arrow.classList.remove('rotate-180');

            if (val) {
                trigger.classList.add('has-value');
            } else {
                trigger.classList.remove('has-value');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-select-container')) {
            optionsMenu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    });

    const modal = document.getElementById('terminos-modal');
    document.getElementById('open-terminos-modal').addEventListener('click', function(e) {
        e.preventDefault();
        modal.style.display = 'flex';
    });
    document.getElementById('close-terminos-modal').addEventListener('click', function() {
        modal.style.display = 'none';
    });
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>
@endpush