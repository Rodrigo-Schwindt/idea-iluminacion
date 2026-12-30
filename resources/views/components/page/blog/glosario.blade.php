<div id="glosario" style="display: none">
  <div class="position-relative my-5 glosario-hero-banner" style="background-color: #D9D9D9">
    <div class="row px-[26px] mx-auto glosario-hero-row" style="height:450px">
      <div class="col-sm-12 col-md-7 d-flex align-items-center glosario-hero-text">
        <div>
          <h1 class="mb-3 text-black text-[60px] pl-[71px] font-light leading-normal tracking-[30px]" >Glosario</h1>
        </div>
      </div>
      <div class="col-sm-12 col-md-5 imagenPegada p-0 glosario-hero-media-wrap">
        <img alt="Glosario" class="object-fit-cover img-fluid w-100 glosario-hero-media"
          src="{{ asset('img/719d460ca4571bc2d898538fd51f12a804da8b1d1.png') }}">
      </div>
    </div>
  </div>

  <div class="px-[26px] mx-auto">
  <span id="verAcademia" class="text-[28px] cursor-pointer inline-flex items-center">
    <i class="fas fa-chevron-left mr-2"></i> Ver academia
  </span>

  <div class="my-5 grid grid-cols-1 md:grid-cols-3 px-[140px] glosario-terms-grid">
    
    <div class="border-letra pl-[24px] pr-[26px] border-b md:border-b-0">
      @foreach ($glosario[0] as $n => $item)
        <div class="mb-5">
          <div class="mb-4">
            <strong class="letra text-black text-[40px] font-semibold leading-normal">{{$n}}</strong>
          </div>
          @foreach ($item as $i => $value)
            <div class="mb-2 flex flex-col mb-4">
              <strong class="text-[#B1B1B1] text-[20px] font-semibold leading-[21px] pb-2">{{$value->titulo}}:</strong>
              <span class="text-black text-[16px] font-light leading-[21px]">{{$value->contenido}}</span>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

    <div class="border-letra pl-[24px] pr-[26px] border-b md:border-b-0">
      @foreach ($glosario[1] as $n => $item)
        <div class="mb-5">
          <div class="mb-4">
            <strong class="letra text-black text-[40px] font-semibold leading-normal">{{$n}}</strong>
          </div>
          @foreach ($item as $i => $value)
            <div class="mb-2 flex flex-col mb-4">
              <strong class="text-[#B1B1B1] text-[20px] font-semibold leading-[21px] pb-2">{{$value->titulo}}:</strong>
              <span class="text-black text-[16px] font-light leading-[21px]">{{$value->contenido}}</span>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

    <div class="border-letra pl-[24px] pr-[26px]">
      @foreach ($glosario[2] as $n => $item)
        <div class="mb-5">
          <div class="mb-4">
            <strong class="letra text-black text-[40px] font-semibold leading-normal">{{$n}}</strong>
          </div>
          @foreach ($item as $i => $value)
            <div class="mb-2 flex flex-col mb-4">
              <strong class="text-[#B1B1B1] text-[20px] font-semibold leading-[21px] pb-2">{{$value->titulo}}:</strong>
              <span class="text-black text-[16px] font-light leading-[21px]">{{$value->contenido}}</span>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

  </div>
</div>

@push('css')
<style>
  @media (max-width: 1199px) {
    #glosario .max-w-\[1224px\] {
      padding-left: 16px;
      padding-right: 16px;
    }

    #glosario .glosario-terms-grid {
      padding-left: 0 !important;
      padding-right: 0 !important;
    }
  }

  @media (max-width: 767px) {
    #glosario .glosario-hero-row {
      position: relative;
      height: 340px !important;
      margin: 0 !important;
      overflow: hidden;
    }

    #glosario .glosario-hero-text {
      position: absolute;
      inset: 0;
      z-index: 3;
      display: flex;
      align-items: flex-end !important;
      padding: 20px !important;
    }

    #glosario .glosario-hero-text h1 {
      color: #fff !important;
      padding-left: 0 !important;
      margin-bottom: 0 !important;
      font-size: 34px !important;
      letter-spacing: 6px !important;
    }

    #glosario .glosario-hero-media-wrap {
      position: absolute !important;
      inset: 0;
      width: 100% !important;
      z-index: 1;
    }

    #glosario .glosario-hero-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    #glosario .glosario-hero-media {
      width: 100% !important;
      height: 340px !important;
      object-fit: cover !important;
    }

    #glosario .letra {
      font-size: 30px !important;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  document.getElementById('verAcademia').addEventListener('click', function() {
    document.getElementById('glosario').style.display = 'none';
    document.getElementById('academia').style.display = 'block';
  });
</script>
@endpush
