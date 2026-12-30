@if ($nota1)
<div class="mb-5 overflow-hidden nota-hero-banner" style="background-color: #D9D9D9">
  <div class="row g-0 nota-hero-row"> <div class="col-sm-12 col-md-7 d-flex  py-[40px] nota-hero-text" 
         style="">
      
      <div class="hero k pl-[72px] w-[90%] nota-hero-copy" style="">
        @if($nota1->title1)<h1 class="text-4xl font-bold ">{{ $nota1->title1 }}</h1>@endif
        <div class="content-text mt-6 text-[#757575] ">
          {!! $nota1->content1 !!}
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-5 nota-hero-media-wrap">
      <img class="w-full h-full object-cover nota-hero-media" 
           src="{{ asset($nota1->img1) }}" 
           alt="Imagen nota"
           style="max-height: 450px;">
    </div>

  </div>
</div>

<style>
  /* Mantenemos tus estilos personalizados */
  .k h1 { font-size: 42px; line-height: 1.2; }
  .content-text p { margin-bottom: 1rem; }
</style>
@endif

<div class="px-[26px] mx-auto nota-content-wrap">
  @if ($nota2)
  <div class="mb-5">
    <p class="text-black text-[48px] font-light leading-normal">Destacados</p>
    <div class="col-sm-12 mb-3">
      <button type="button" class="btn button-activa-modal p-0 w-100 d-block text-decoration-none proyecto position-relative" onclick="modalContent({{$nota2}}, {{$nota2->textos}})"
        data-bs-toggle="modal" data-bs-target="#ModalNota">
        <img src="{{ asset($nota2->img1) }}" alt="{{ $nota2->content1 }}" class="img-fluid w-100 nota-featured-img"
          style="height: 625px; object-fit:cover; border-radius:4px">
        <div class="position-absolute text-white" style="bottom: 20px; left: 30px; text-align:left">
          <h4 style="font-size: 20px; font-weight: 600;">{{ $nota2->content1 }}</h4>
          <p style="font-size: 18px; font-weight: 300;">{{ $nota2->content2 }}</p>
        </div>
      </button>
    </div>
  </div>
  @endif

  <div class="grid grid-cols-1 md:grid-cols-2 gap-[43px] my-5">
    @foreach ($nota3 as $item)
    <div class="proyecto">
      <button type="button" class="btn button-activa-modal p-0 w-100 d-block text-decoration-none" onclick="modalContent({{$item}}, {{$item->textos}})"
        data-bs-toggle="modal" data-bs-target="#ModalNota">
        <img src="{{ asset($item->img1) }}" alt="{{ $item->content1 }}" class="w-full mb-2 object-cover h-[371px] rounded-[4px] nota-grid-img">
        <div class="text-[#757575] text-left q">
          <h4>{{ $item->content1 }}</h4>
          <p>{{ $item->content2 }}</p>
        </div>
      </button>
    </div>
    @endforeach
  </div>
</div>
@push('css')
<style>
  .hero h1 {
    font-size: 42px
  }

  .q h4 {
    color: #757575;
    font-size: 15px !important;
    font-style: normal;
    font-weight: 600;
    line-height: normal;
  }

  .q p {
    color: #757575;
    font-size: 14px !important;
    font-style: normal;
    font-weight: 300;
    line-height: normal;
  }

  .proyecto div * {
    text-align: left !important;
  }

  #contentModal img {
    width: 100% !important;
  }

  #contentModal {
    width: 96% !important;
    margin-top: -15px;
  }

  @media (max-width: 767px) {
    .nota-hero-row {
      position: relative;
      height: 340px;
      overflow: hidden;
    }

    .nota-hero-text {
      position: absolute;
      inset: 0;
      z-index: 3;
      padding: 20px !important;
      display: flex;
      align-items: flex-end;
    }

    .nota-hero-copy {
      width: 100% !important;
      padding-left: 0 !important;
      margin: 0 !important;
    }

    .nota-hero-copy h1,
    .nota-hero-copy .content-text,
    .nota-hero-copy .content-text * {
      color: #fff !important;
    }

    .nota-hero-copy h1 {
      font-size: 32px !important;
      margin-bottom: 8px !important;
    }

    .nota-hero-copy .content-text {
      margin-top: 0 !important;
    }

    .nota-hero-media-wrap {
      position: absolute;
      inset: 0;
      z-index: 1;
    }

    .nota-hero-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    .nota-hero-media {
      width: 100%;
      height: 340px !important;
      max-height: none !important;
      object-fit: cover;
    }
  }

  @media (max-width: 1199px) {
    .nota-content-wrap {
      padding-left: 16px;
      padding-right: 16px;
    }

    .nota-content-wrap > .mb-5 p.text-black {
      font-size: 36px !important;
    }

    .nota-featured-img {
      height: 420px !important;
    }
  }

  @media (max-width: 576px) {
    .nota-content-wrap > .mb-5 p.text-black {
      font-size: 28px !important;
    }

    .nota-featured-img {
      height: 250px !important;
    }

    .nota-grid-img {
      height: 220px !important;
    }
  }
</style>
@endpush
