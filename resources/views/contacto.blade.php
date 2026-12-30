@extends('layouts.apppage')
@section('title', 'Contacto')
@section('content')

<div class="position-relative contacto-hero-wrap" style="background: linear-gradient(90deg, #D9D9D9 0%, #C5C5C5 100%);">
  <div class="flex px-[26px] mx-auto contacto-hero-row " style="height:505px">
    <div class="col-sm-12 col-md-7 d-flex pt-[113px] contacto-fade-left">
      <div style="max-width: 500px" class="ml-[75px] contacto-hero-copy">
        @if($section1->title1)
          <h2 class="mb-4 text-black text-[42px] font-light leading-normal tracking-[40.32px] max-[1199px]:text-[32px] max-[1199px]:tracking-[8px] max-[576px]:text-[30px] max-[576px]:tracking-[4px]">{{ $section1->title1 }}</h2>
        @endif
        <div class=" text-[#757575]  text-[16px] font-light leading-normal max-[750px]:mb-8">{!! $section1->content1 !!}</div>
      </div>
      <style>
        .ll h4 { padding-bottom: 24px; }
      </style>
    </div>
    <div class="col-sm-12 col-md-5 imagenPegada h-full contacto-hero-image-wrap contacto-fade-right">
      <img class="object-fit-cover img-fluid w-100 contacto-hero-image" src="{{ asset($section1->img1) }}" alt="Contacto Idea Iluminación">
    </div>
  </div>
</div>

<div class="bg-[#EFEFEF] contacto-fade-up">
  <div class="px-[26px] mx-auto px-4 pt-[91px] pb-[44px] contacto-form-wrap ">
    <div class="mb-[61px] contacto-fade-up">
      <h2 class="text-black text-[48px] font-light leading-normal">FORMULARIO DE CONSULTA</h2>
    </div>

    <div class="flex flex-col gap-y-12">
      
      <div class="flex flex-wrap gap-x-[75px] gap-y-8 contacto-row">
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Nombre</label>
          <input type="text" name="nombre" class="custom-input-line">
        </div>
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Apellido</label>
          <input type="text" name="apellido" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 contacto-row">
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Email</label>
          <input type="email" name="email" class="custom-input-line">
        </div>
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Teléfono</label>
          <input type="text" name="telefono" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 contacto-row">
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Dirección</label>
          <input type="text" name="direccion" class="custom-input-line">
        </div>
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Código Postal</label>
          <input type="text" name="cod_postal" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 contacto-row">
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Empresa</label>
          <input type="text" name="empresa" class="custom-input-line">
        </div>
        <div class="w-full md:flex-1">
          <label class="block text-black text-[16px] font-semibold leading-normal">Perfil comercial</label>
          <input type="text" name="perfil_comercial" class="custom-input-line">
        </div>
      </div>

<div id="selector-container" class="grid grid-cols-1 md:grid-cols-[411px_1fr_1fr] gap-x-[75px] gap-y-8 items-end w-full transition-all duration-300 contacto-selector-grid">

    <div class="w-full">
        <label class="block text-black text-[16px] font-semibold leading-normal opacity-0">Espaciador</label>
        <div class="relative custom-select-container" id="select1-container">
            <div class="custom-select-trigger w-full h-[49px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">Seleccionar</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="select1" id="select1" value="">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Seleccionar</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="Consulta">Consulta</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="Capacitaciones">Capacitaciones</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="Asesoria profesional">Asesoría profesional</div>
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="Visita showroom">Visita showroom</div>
            </div>
        </div>
    </div>

    <div class="w-full hidden" id="campo2-wrapper">
        <label class="block text-black text-[16px] font-semibold leading-normal opacity-0">Espaciador</label>
        <div class="relative custom-select-container" id="select2-container">
            <div class="custom-select-trigger w-full h-[49px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">Seleccionar</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="select2" id="select2" value="">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none" id="select2-options">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Seleccionar</div>
            </div>
        </div>
        <textarea name="consulta_descripcion" id="textarea2" class="custom-input-line hidden w-full" placeholder="Descripción consulta" rows="1"></textarea>
    </div>

    <div class="w-full hidden" id="campo3-wrapper">
        <label class="block text-black text-[16px] font-semibold leading-normal opacity-0">Espaciador</label>
        <div class="relative custom-select-container" id="select3-container">
            <div class="custom-select-trigger w-full h-[49px] rounded-[5px] bg-[#F7F7F7] border-none text-[#333] text-[14px] font-light flex justify-between items-center px-4 cursor-pointer">
                <span class="selected-text">Seleccionar</span>
                <svg class="arrow-icon transition-transform duration-300" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
                </svg>
            </div>
            <input type="hidden" name="select3" id="select3" value="">
            <div class="custom-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg max-h-[250px] overflow-y-auto border-none" id="select3-options">
                <div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Seleccionar</div>
            </div>
        </div>
        <div id="archivo-adjunto" class="hidden w-full">
            <label for="archivo" class="block font-bold mb-1">Adjuntar archivo</label>
            <input type="file" name="archivo" id="archivo" class="custom-input-line w-full">
        </div>
    </div>
</div>

      <div class="w-full md:w-[895px] contacto-consulta-field">
        <label class="block font-bold">Consulta</label>
        <input type="text" name="consulta" class="custom-input-line">
      </div>

      <div>
        <button class="px-12 py-2 text-white bg-[#00000099] rounded-[30px] hover:bg-black transition-colors duration-300">
          Enviar
        </button>
      </div>

    </div>
  </div>
</div>
<div class="bg-white max-[750px]:h-[810px] lg:h-[567px] overflow-hidden contacto-info-wrap">
    <div class="flex flex-col md:flex-row px-[26px] py-[61px] mx-auto h-full contacto-info-row">
        <div class="w-full md:w-[41.6%] min-[1224px]:w-[45%] pt-[61px] contacto-fade-left">
            <div class="w-full md:w-3/4 min-[1224px]:w-full min-[1224px]:flex min-[1224px]:flex-row min-[1224px]:items-start min-[1224px]:gap-x-16 contacto-info-copy">
                @if($section2->title1)
                    <h2 class="mb-4 min-[1224px]:mb-0 w-[250px] min-[1224px]:w-[180px] min-[1224px]:flex-shrink-0 text-black text-[32px] font-semibold leading-tight uppercase">
                        {{ $section2->title1 }}
                    </h2>
                @endif
                <div class="min-[1224px]:flex-1">
                    <div class="contacto-info-fields">
                        @if($section2->content1)
                        <div class="contacto-info-field">
                            <i class="fa-solid fa-location-dot contacto-icon"></i>
                            <div>{!! $section2->content1 !!}</div>
                        </div>
                        @endif
                        @if($section2->content2)
                        <div class="contacto-info-field">
                            <i class="fa-solid fa-phone contacto-icon"></i>
                            <div>{!! $section2->content2 !!}</div>
                        </div>
                        @endif
                        @if($section2->content3)
                        <div class="contacto-info-field">
                            <i class="fa-brands fa-whatsapp contacto-icon"></i>
                            <div>{!! $section2->content3 !!}</div>
                        </div>
                        @endif
                        @if($section2->content4)
                        <div class="contacto-info-field">
                            <i class="fa-solid fa-envelope contacto-icon"></i>
                            <div>{!! $section2->content4 !!}</div>
                        </div>
                        @endif
                    </div>

                    <div class="contacto-social-row">
                        @if($siteInstagram)
                        <a href="{{ $siteInstagram }}" target="_blank" class="contacto-social-link">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        @endif
                        @if($siteLinkedin)
                        <a href="{{ $siteLinkedin }}" target="_blank" class="contacto-social-link">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        @endif
                        @if($sitePinterest)
                        <a href="{{ $sitePinterest }}" target="_blank" class="contacto-social-link">
                            <i class="fa-brands fa-pinterest"></i>
                        </a>
                        @endif
                        @if($siteFacebook)
                        <a href="{{ $siteFacebook }}" target="_blank" class="contacto-social-link">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full md:w-[696px] min-[1224px]:flex-1 max-[750px]:pt-[40px] h-[463px] md:h-auto md:pr-[80px] min-[1224px]:pr-0 contacto-fade-right contacto-info-image-wrap">
            <img src="{{ asset($section2->img1) }}" alt="Contacto Idea Iluminación" class="w-full h-[463px] object-cover contacto-info-image">
        </div>
    </div>
</div>

<div class="relative bg-[#D9D9D9] h-[362px]  overflow-hidden md:overflow-visible contacto-bottom-wrap">
    <div class="flex flex-col px-[26px] mx-auto max-[750px]:h-[580px]  md:flex-row mx-auto contacto-bottom-row h-full">
        <div class="w-full md:w-2/3 contacto-fade-left  h-full h-full max-[750px]:max-h-[300px]">
            <div class="w-full  mt-5 contacto-bottom-copy flex flex-col justify-between h-full max-[750px]:max-h-[240px]">
                <div>
                    @if($section3->title1)
                        <h1 class="mb-4 text-black text-[48px] font-normal leading-tight">
                            {{ $section3->title1 }}
                        </h1>
                    @endif
                    <div class="text-[#757575] text-[16px] font-normal leading-normal">
                        {!! $section3->content1 !!}
                    </div>
                </div>
                <div class="max-[750px]:mb-0 mb-[85px]" style="">
                <a href="/donde-comprar" class="px-4 py-2 text-white text-decoration-none w-fit"
                   style="background-color: #00000099; border-radius:20px; display:inline-block;">
                    IR
                </a>
                </div>
            </div>
        </div>
        <div class="w-[514px] md:w-1/3 relative contacto-fade-right contacto-bottom-image-wrap">
            <img src="{{ asset($section3->img1) }}" alt="Idea Iluminación"
                 class="max-w-none h-64 md:h-full object-contain relative md:left-[10px] md:-top-[20px] contacto-bottom-image">
        </div>
    </div>
</div>

@endsection
<style>
  .contacto-info-fields {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .contacto-info-field {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 16px;
    font-weight: 400;
    color: #000;
    line-height: 1.5;
  }

  .contacto-icon {
    color: #BC6935;
    font-size: 16px;
    margin-top: 3px;
    flex-shrink: 0;
    width: 18px;
    text-align: center;
  }

  .contacto-social-row {
    display: flex;
    gap: 16px;
    margin-top: 20px;
  }

  .contacto-social-link {
    color: #BC6935;
    font-size: 20px;
    text-decoration: none;
    transition: opacity 0.2s;
  }

  .contacto-social-link:hover {
    opacity: 0.7;
  }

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
    background-color: #fff;
  }

  .hidden {
    display: none;
  }

  .custom-select-container { position: relative; }
  .custom-options { border: 1px solid #e5e7eb; }
  .custom-options::-webkit-scrollbar { width: 5px; }
  .custom-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .rotate-180 { transform: rotate(180deg); }
  .custom-select-trigger .selected-text { color: #B1B1B1; }
  .custom-select-trigger.has-value .selected-text { color: #333; }

  @keyframes contacto-fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes contacto-fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes contacto-fadeLeft {
    from { opacity: 0; transform: translateX(-18px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes contacto-fadeRight {
    from { opacity: 0; transform: translateX(18px); }
    to { opacity: 1; transform: translateX(0); }
  }

  .contacto-fade-up { animation: contacto-fadeUp 0.5s ease both; }
  .contacto-fade-left { animation: contacto-fadeLeft 0.55s ease both; }
  .contacto-fade-right { animation: contacto-fadeRight 0.55s ease both 0.08s; }
  .contacto-hero-wrap { animation: contacto-fadeIn 0.55s ease both; }

  @media (max-width: 1199px) {
    .contacto-hero-row {
      height: auto !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
      padding-left: 16px;
      padding-right: 16px;
    }

    .contacto-hero-row .col-md-7 {
      padding-top: 36px !important;
    }

    .contacto-hero-copy {
      margin-left: 0 !important;
      max-width: 100% !important;
      width: 100% !important;
      padding-right: 8px;
    }

    .contacto-hero-image-wrap {
      position: static !important;
      width: 100% !important;
      margin-top: 18px;
      height: 100%;
      margin-bottom: 24px;
    }

    .contacto-hero-image {
      height: 320px;
      object-fit: cover;
      border-radius: 4px;
    }

    .contacto-form-wrap {
      padding-top: 56px !important;
      padding-bottom: 36px !important;
    }

    .contacto-form-wrap h2 {
      font-size: 36px !important;
    }

    .contacto-row {
      gap: 20px !important;
    }

    .contacto-row > div {
      width: calc(50% - 10px) !important;
      min-width: 0 !important;
      flex: 0 0 calc(50% - 10px) !important;
    }

    .contacto-selector-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 20px !important;
    }

    .contacto-consulta-field {
      width: 100% !important;
    }

    .contacto-info-row,
    .contacto-bottom-row {
      padding-left: 16px;
      padding-right: 16px;
    }

    .contacto-info-copy,
    .contacto-bottom-copy {
      width: 100% !important;
    }

    .contacto-info-image-wrap {
      padding-right: 0 !important;
      height: auto !important;
      margin-top: 16px;
    }

    .contacto-info-image {
      height: 320px !important;
      border-radius: 4px;
    }

    .contacto-bottom-wrap {
      height: auto !important;
      overflow: hidden;
      padding-top: 32px;
      padding-bottom: 24px;
    }

    .contacto-bottom-image-wrap {
      width: 100% !important;
      margin-top: 12px;
    }

    .contacto-bottom-image {
      width: 100%;
      max-width: 100%;
      height: 300px !important;
      object-fit: contain;
      left: 0 !important;
      top: 0 !important;
    }
  }

  @media (max-width: 767px) {
    .contacto-hero-wrap {
      min-height: 340px;
    }

    .contacto-hero-row {
      position: relative;
      height: 340px !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
      margin: 0 !important;
      overflow: hidden;
    }

    .contacto-hero-row .col-md-7 {
      position: relative;
      z-index: 3;
      width: 100%;
      padding: 36px 20px 24px !important;
      display: flex;
      align-items: flex-end;
    }

    .contacto-hero-copy {
      margin-left: 0 !important;
      max-width: 100% !important;
      width: 100% !important;
    }

    .contacto-hero-copy h2 {
      color: #fff !important;
    }

    .contacto-hero-copy > div {
      color: #f0f0f0 !important;
    }

    .contacto-hero-image-wrap {
      display: block !important;
      position: absolute !important;
      inset: 0;
      width: 100% !important;
      height: 100% !important;
      margin: 0 !important;
      z-index: 1;
    }

    .contacto-hero-image-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.25);
      z-index: 2;
    }

    .contacto-row > div {
      width: 100% !important;
      flex-basis: 100% !important;
    }

    .contacto-selector-grid {
      grid-template-columns: 1fr !important;
    }
  }

  @media (max-width: 576px) {
    .contacto-hero-row .col-md-7 {
      padding-top: 28px !important;
    }

    .contacto-form-wrap h2 {
      font-size: 28px !important;
    }

    .contacto-hero-image,
    .contacto-info-image,
    .contacto-bottom-image {
      height: 240px !important;
    }

    .contacto-hero-image {
      height: 100% !important;
      object-fit: cover;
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
    const select1Input = document.getElementById('select1');
    const select2Input = document.getElementById('select2');
    const select3Input = document.getElementById('select3');
    const select1Container = document.getElementById('select1-container');
    const select2Container = document.getElementById('select2-container');
    const select3Container = document.getElementById('select3-container');
    const select2Options = document.getElementById('select2-options');
    const select3Options = document.getElementById('select3-options');
    const textarea2 = document.getElementById('textarea2');
    const archivoAdjunto = document.getElementById('archivo-adjunto');
    const container = document.getElementById('selector-container');
    const wrapper2 = document.getElementById('campo2-wrapper');
    const wrapper3 = document.getElementById('campo3-wrapper');

    const opciones = {
        'Capacitaciones': {
            select2: ['Estudiantes', 'Profesionales', 'Lightings', 'Comercializadores'],
            select3: ['Workshop de producto', 'Novedades', 'Otros'],
            archivo: false
        },
        'Asesoria profesional': {
            select2: ['Residencial', 'Comercio', 'Urbano', 'Hotelero', 'Corporativo', 'Otro'],
            select3: [],
            archivo: true
        },
        'Visita showroom': {
            select2: ['Comerciar', 'Conocer producto', 'Asesoría', 'Recorrido showroom', 'Otro'],
            select3: [],
            archivo: false
        }
    };

    // Generic custom select toggle
    function initCustomSelect(containerEl) {
        const trigger = containerEl.querySelector('.custom-select-trigger');
        const optionsMenu = containerEl.querySelector('.custom-options');
        const arrow = containerEl.querySelector('.arrow-icon');
        const hiddenInput = containerEl.querySelector('input[type="hidden"]');
        const selectedText = containerEl.querySelector('.selected-text');

        trigger.addEventListener('click', () => {
            const isOpen = !optionsMenu.classList.contains('hidden');
            document.querySelectorAll('.custom-select-container .custom-options').forEach(menu => menu.classList.add('hidden'));
            document.querySelectorAll('.custom-select-container .arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));

            if (!isOpen) {
                optionsMenu.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            }
        });

        containerEl.addEventListener('option-click', (e) => {
            const val = e.detail.value;
            const text = e.detail.text;
            selectedText.textContent = text;
            hiddenInput.value = val;
            optionsMenu.classList.add('hidden');
            arrow.classList.remove('rotate-180');

            if (val) {
                trigger.classList.add('has-value');
            } else {
                trigger.classList.remove('has-value');
            }
        });

        bindOptions(containerEl);
    }

    function bindOptions(containerEl) {
        containerEl.querySelectorAll('.custom-options .option').forEach(option => {
            option.addEventListener('click', () => {
                containerEl.dispatchEvent(new CustomEvent('option-click', {
                    detail: { value: option.dataset.value, text: option.textContent.trim() }
                }));
            });
        });
    }

    initCustomSelect(select1Container);
    initCustomSelect(select2Container);
    initCustomSelect(select3Container);
    setResponsiveSelectorColumns(false);

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-select-container')) {
            document.querySelectorAll('.custom-select-container .custom-options').forEach(menu => menu.classList.add('hidden'));
            document.querySelectorAll('.custom-select-container .arrow-icon').forEach(icon => icon.classList.remove('rotate-180'));
        }
    });

    function resetCustomSelect(containerEl, optionsEl, hiddenInput) {
        const selectedText = containerEl.querySelector('.selected-text');
        const trigger = containerEl.querySelector('.custom-select-trigger');
        selectedText.textContent = 'Seleccionar';
        hiddenInput.value = '';
        trigger.classList.remove('has-value');
        optionsEl.innerHTML = '<div class="option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer" data-value="">Seleccionar</div>';
    }

    function populateCustomOptions(containerEl, optionsEl, items) {
        items.forEach(function(op) {
            const div = document.createElement('div');
            div.className = 'option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer';
            div.dataset.value = op;
            div.textContent = op;
            optionsEl.appendChild(div);
        });
        bindOptions(containerEl);
    }

    function setResponsiveSelectorColumns(hasThird) {
        if (window.innerWidth <= 767) {
            container.style.gridTemplateColumns = "1fr";
            container.classList.remove('gap-x-[75px]');
            container.classList.add('gap-x-4');
            return;
        }

        if (window.innerWidth <= 1199) {
            container.style.gridTemplateColumns = hasThird ? "repeat(3, minmax(0, 1fr))" : "repeat(2, minmax(0, 1fr))";
            container.classList.remove('gap-x-[75px]');
            container.classList.add('gap-x-4');
            return;
        }

        container.style.gridTemplateColumns = hasThird ? "repeat(3, minmax(0, 1fr))" : "411px 411px";
        container.classList.remove('gap-x-4');
        container.classList.add('gap-x-[75px]');
    }

    function resetCampos() {
        wrapper2.classList.add('hidden');
        wrapper3.classList.add('hidden');
        select2Container.style.display = 'none';
        resetCustomSelect(select2Container, select2Options, select2Input);
        textarea2.style.display = 'none';
        textarea2.value = '';
        select3Container.style.display = 'none';
        resetCustomSelect(select3Container, select3Options, select3Input);
        archivoAdjunto.style.display = 'none';
        setResponsiveSelectorColumns(false);
    }

    // Listen for select1 changes
    select1Container.addEventListener('option-click', function(e) {
        resetCampos();
        const valor = e.detail.value;

        if (!valor) return;

        if (valor === 'Consulta') {
            wrapper2.classList.remove('hidden');
            textarea2.style.display = 'block';
            return;
        }

        const config = opciones[valor];
        if (!config) return;

        populateCustomOptions(select2Container, select2Options, config.select2);
        wrapper2.classList.remove('hidden');
        select2Container.style.display = 'block';

        let tieneTercero = false;

        if (config.select3.length > 0) {
            populateCustomOptions(select3Container, select3Options, config.select3);
            select3Container.style.display = 'block';
            tieneTercero = true;
        }

        if (config.archivo) {
            archivoAdjunto.style.display = 'block';
            tieneTercero = true;
        }

        if (tieneTercero) {
            wrapper3.classList.remove('hidden');
            setResponsiveSelectorColumns(true);
        } else {
            setResponsiveSelectorColumns(false);
        }
    });

    window.addEventListener('resize', function() {
        const hasThird = !wrapper3.classList.contains('hidden');
        setResponsiveSelectorColumns(hasThird);
    });
});
</script>
@endpush
