@extends('layouts.apppage')
@section('title', $product->product_folder ? basename($product->product_folder) : $product->display_title)
@section('description', \App\Support\Seo::texto($product->display_description) ?: \App\Support\Seo::texto($category?->category_description))
@section('og_image', (string) $product->display_image)

@section('content')


@switch($product->template ?? 1)
    @case(1)
        @include('components.page.producto.producto1', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
    @break
    @case(2)
        @include('components.page.producto.producto2', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
    @break
    @case(3)
        @include('components.page.producto.producto3', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
    @break
    @case(4)
        @include('components.page.producto.producto4', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
    @break
    @case(5)
        @include('components.page.producto.producto5', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
    @break
    @default
        @include('components.page.producto.producto1', [
            'product' => $product, 
            'category' => $category, 
            'categoryProducts' => $categoryProducts
        ])
@endswitch

@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick-theme.css') }}" />
<style>
  .card-image {
    height: 365px;
    background-color: #DEDEDE;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    position: relative;
   
  }
  .card-image img { height: 200px; }
  .icon-heart {
    top: 20px;
    right: 20px;
    font-size: 20px;
    color: #BC6935;
  }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="{{ asset('/library/slick/slick.min.js') }}"></script>
<script>
  $(document).ready(function(){
    $('.card-carousel').not('.slick-initialized').not('#carrusel-variaciones').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      dots: true,
      responsive: [{
        breakpoint: 768,
        settings: { slidesToShow: 1, slidesToScroll: 1 }
      }]
    });
  });
</script>
@endpush
