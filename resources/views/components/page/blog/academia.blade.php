<div id="academia">
  <div class="mb-5 overflow-hidden academia-hero-banner" style="background-color: #D9D9D9">
    <div class="row g-0 academia-hero-row">
      <div class="col-sm-12 col-md-7 d-flex py-[40px] academia-hero-text"
           style="">
        <div class="hero k pl-[72px] w-[90%] academia-hero-copy">
          @if($academia1->title1)<h1 class="text-4xl font-bold">{{ $academia1->title1 }}</h1>@endif
          <div class="content-text mt-6 text-[#757575] text-[18px]">
            {!! $academia1->content1 !!}
          </div>
        </div>
      </div>
      <div class="col-sm-12 col-md-5 academia-hero-media-wrap">
        <img class="w-full h-full object-cover academia-hero-media"
             src="{{ asset($academia1->img1) }}"
             alt="Imagen academia"
             style="max-height: 450px;">
      </div>
    </div>
  </div>
  <style>
    .k h1 { font-size: 42px; line-height: 1.2; }
    .content-text p { margin-bottom: 1rem; font-size: 32px}
  </style>
<div class="px-[26px] mx-auto academia-content-wrap"> 
  <div class="my-[65px] flex gap-[50px] flex-col md:flex-row md:h-[483px] academia-feature-row"> 
    <div class="w-full md:w-[860px] min-[1224px]:w-[1200px] h-full">
      <img src="{{ asset($academia2->img1) }}" alt="Academia Idea Iluminación" class="w-[860px] min-[1224px]:w-[1200px] rounded-[10px] h-full object-cover academia-feature-img">
    </div> 
    <div class="flex  md:py-0"> 
      <div class="mx-auto pt-[79px] max-[1000px]:pt-[0px] ">
        @if($academia2->title1)
        <h3 class="text-black text-[48px] font-normal leading-normal mb-4">
          {{ $academia2->title1 }}
        </h3>@endif
        <div class="text-black text-[16px] font-normal leading-normal"> 
          {!! $academia2->content1 !!} 
        </div> 
        <div class="text-center mt-10"> 
        <button id="btnVerGlosario" class="bg-gray-2 text-white px-10 py-2 rounded-[20px] border-none transition-opacity hover:opacity-90"> 
            Ver más 
          </button>
        </div>
      </div>
  </div>
</div>

<div class="mt-10"> <div class="w-full mb-10"> <h2 class="text-black text-[48px] font-normal leading-normal">Notas</h2> </div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-[42px]">
  @foreach ($academia3s as $item)
    @if ($item)
      <div class="w-full mb-6">
        <button type="button" class="w-full block text-left transition-transform " 
                onclick="modalContent({{$item}})" 
                data-bs-toggle="modal"
                data-bs-target="#ModalNota">
          <img src="{{ asset($item->img1) }}" alt="{{ $item->content1 }}" class="w-full h-[370px] object-cover mb-4 rounded-[6px] academia-nota-img">
          <div class="text-[#757575]">
            <h6 class="text-lg font-medium">{{ $item->content1 }}</h6>
          </div>
        </button>
      </div>
    @endif
  @endforeach
</div>
</div> </div>
</div>

@push('css')
<style>
  @media (max-width: 767px) {
    .academia-hero-row {
      position: relative;
      height: 340px;
      overflow: hidden;
    }

    .academia-hero-text {
      position: absolute;
      inset: 0;
      z-index: 3;
      padding: 20px !important;
      display: flex;
      align-items: flex-end;
    }

    .academia-hero-copy {
      width: 100% !important;
      padding-left: 0 !important;
      margin: 0 !important;
    }

    .academia-hero-copy h1,
    .academia-hero-copy .content-text,
    .academia-hero-copy .content-text * {
      color: #fff !important;
    }

    .academia-hero-copy h1 {
      font-size: 32px !important;
      margin-bottom: 8px !important;
    }

    .academia-hero-copy .content-text {
      margin-top: 0 !important;
    }

    .academia-hero-media-wrap {
      position: absolute;
      inset: 0;
      z-index: 1;
    }

    .academia-hero-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    .academia-hero-media {
      width: 100%;
      height: 340px !important;
      max-height: none !important;
      object-fit: cover;
    }
  }

  @media (max-width: 1199px) {
    .academia-content-wrap {
      padding-left: 16px;
      padding-right: 16px;
    }

    .academia-feature-img {
      width: 100% !important;
    }

    .academia-feature-row h3 {
      font-size: 36px !important;
    }
  }

  @media (max-width: 576px) {
    .academia-feature-row h3,
    .academia-content-wrap h2 {
      font-size: 28px !important;
    }

    .academia-nota-img {
      height: 230px !important;
    }
  }
</style>
@endpush

@push('scripts')

<script>
document.getElementById('btnVerGlosario').addEventListener('click', function() {
  document.getElementById('glosario').style.display = 'block';
  document.getElementById('academia').style.display = 'none';
});
</script>

@endpush
