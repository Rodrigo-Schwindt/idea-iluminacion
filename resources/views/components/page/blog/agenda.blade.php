@if ($agenda1)
<div class="mb-5 overflow-hidden agenda-hero-banner" style="background-color: #D9D9D9">
  <div class="row g-0 agenda-hero-row">
    <div class="col-sm-12 col-md-7 d-flex py-[40px] agenda-hero-text"
         style="">
      <div class="hero k pl-[72px] w-[90%] agenda-hero-copy">
        @if($agenda1->title1)<h1 class="text-4xl font-bold ">{{ $agenda1->title1 }}</h1>@endif
        <div class="content-text mt-6 text-[#757575]">
          {!! $agenda1->content1 !!}
        </div>
      </div>
    </div>
    <div class="col-sm-12 col-md-5 agenda-hero-media-wrap">
      <img class="w-full h-full object-cover agenda-hero-media"
           src="{{ asset($agenda1->img1) }}"
           alt="Imagen agenda"
           style="max-height: 450px;">
    </div>
  </div>
</div>

@push('css')
<style>
  @media (max-width: 767px) {
    .agenda-hero-row {
      position: relative;
      height: 340px;
      overflow: hidden;
    }

    .agenda-hero-text {
      position: absolute;
      inset: 0;
      z-index: 3;
      padding: 20px !important;
      display: flex;
      align-items: flex-end;
    }

    .agenda-hero-copy {
      width: 100% !important;
      padding-left: 0 !important;
      margin: 0 !important;
    }

    .agenda-hero-copy h1,
    .agenda-hero-copy .content-text,
    .agenda-hero-copy .content-text * {
      color: #fff !important;
    }

    .agenda-hero-copy h1 {
      font-size: 32px !important;
      margin-bottom: 8px !important;
    }

    .agenda-hero-copy .content-text {
      margin-top: 0 !important;
    }

    .agenda-hero-media-wrap {
      position: absolute;
      inset: 0;
      z-index: 1;
    }

    .agenda-hero-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    .agenda-hero-media {
      width: 100%;
      height: 340px !important;
      max-height: none !important;
      object-fit: cover;
    }
  }
</style>
@endpush
<style>
  .k h1 { font-size: 42px; line-height: 1.2; }
  .content-text p { margin-bottom: 1rem; }
</style>
@endif

<div class="px-[26px] mx-auto agenda-content-wrap">
  <div class="mb-5">
    @if ($agenda2)
    <h2 class="mb-[30px] text-black  text-[48px] font-light leading-normal">{{ $agenda2->content1 }}</h2>
    @endif

    <div class="row">
      @foreach ($agenda3 as $item)
      <div class="col-sm-12 col-md-4 mb-3">
        <a href="{{$item->content3}}" target="_blank" class="text-decoration-none">
          <img src="{{ asset($item->img1) }}" alt="{{ $item->content1 }}" class="img-fluid mb-3 agenda-card-img" style="height: 460px; border-radius:6px">
          <div class="" style="color: #757575">
            <h6><strong>{{$item->content1}}</strong></h6>
            <p>{{$item->content2}}</p>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
  <div class="mb-5">
    @if ($agenda4)
    <h2 class="mb-[30px] text-black  text-[48px] font-light leading-normal">{{ $agenda4->content1 }}</h2>
    @endif
    <div class="row">
      @foreach ($agenda5 as $item)
      <div class="col-sm-12 col-md-4 mb-3">
        <a @if ($item->content3) href="/contacto?fecha={{ date_format(new DateTime($item->content3), 'Y-m-d') }}" @endif target="_blank"  class="text-decoration-none">
          <img src="{{ asset($item->img1) }}" alt="{{ $item->content1 }}" class="img-fluid mb-3 agenda-card-img"
            style="height: 460px; border-radius:6px">
          <div class="" style="color: #757575">
            <h6><strong>
              @if ($item->content3) {{ date_format(new DateTime($item->content3), 'd/m') }} - @endif {{ $item->content1 }}</strong></h6>
            <p>{{ $item->content2 }}</p>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</div>

@push('css')
<style>
  @media (max-width: 1199px) {
    .agenda-content-wrap {
      padding-left: 16px;
      padding-right: 16px;
    }

    .agenda-content-wrap h2 {
      font-size: 36px !important;
    }

    .agenda-card-img {
      width: 100%;
      height: 340px !important;
      object-fit: cover;
    }
  }

  @media (max-width: 576px) {
    .agenda-content-wrap h2 {
      font-size: 28px !important;
    }

    .agenda-card-img {
      height: 240px !important;
    }
  }
</style>
@endpush
