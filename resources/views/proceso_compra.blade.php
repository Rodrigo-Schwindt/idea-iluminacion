@extends('layouts.apppage')
@section('title', 'Proceso de compra')
@section('noindex', '1')

@section('content')
<div id="tabs" class="mt-[68px]">
  <div class="max-w-[1224px] mx-auto proceso-tabs-nav-wrap">
    <ul class="nav nav-tabs d-flex align-items-center justify-content-between border-0" role="tablist" style="gap: 24px;">
      <li class="nav-item flex-fill">
        <a class="nav-link active" data-tab="tabs-1" href="#tabs-1" role="tab">Productos</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-2" href="#tabs-2" role="tab">Carrito</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-3" href="#tabs-3" role="tab">Mis pedidos</a>
      </li>
      <li class="nav-item flex-fill">
        <a class="nav-link" data-tab="tabs-4" href="#tabs-4" role="tab">Cuenta corriente</a>
      </li>
    </ul>
  </div>
  
  <div>
    <div class="tab-pane active" id="tabs-1">
      @include('components.page.proceso_compra.productos')
    </div>
    <div class="tab-pane" id="tabs-2">
      @include('components.page.proceso_compra.carrito')
    </div>
    <div class="tab-pane" id="tabs-3">
      @include('components.page.proceso_compra.mis_pedidos')
    </div>
    <div class="tab-pane" id="tabs-4">
      @include('components.page.proceso_compra.cuenta_corriente')
    </div>
  </div>
</div>
@endsection

@push('css')
<style>
  .nav-tabs {
    border-bottom: 2px solid #e0e0e0;
    display: flex;
  }

  .nav-item {
    list-style: none;
  }

  .nav-tabs .nav-link {
    width: 100%;
    height: 73px;
    border-radius: 5px;
    background: #F7F7F7;
    color: #757575;
    text-align: center;
    font-size: 16px;
    font-style: normal;
    font-weight: 300;
    line-height: normal;
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    transition: all 0.3s ease;
  }

  .nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #BC6935;
    background: #efefef;
  }

  .nav-tabs .nav-link.active {
    width: 100%;
    height: 73px;
    border-radius: 5px;
    background: #D9D9D9;
    color: #000;
    text-align: center;
    font-size: 16px;
    font-style: normal;
    font-weight: 300;
    line-height: normal;
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    align-content: center;
  }



  .tab-pane {
    display: none;
  }

  .tab-pane.active {
    display: block;
  }

  th {
    background-color: #D9D9D9 !important;
  }

  .img-muestra {
    object-fit: contain;
    width: 70px !important;
    height: 70px;
    border: 1px solid #D9D9D9;
    border-radius: 6px;
  }
  
  .bg-gray-1 {
    background-color: #F7F7F7;
  }
  
  .table td, .table th {
    vertical-align: middle;
  }
  
  input[type="number"] {
    text-align: center;
  }
  
  .page-link {
    color: #BC6935;
  }
  
  .page-item.active .page-link {
    background-color: #BC6935;
    border-color: #BC6935;
  }

  .tab-pane.active {
    animation: procTabFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  }
  @keyframes procTabFadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 1199px) {
    .proceso-tabs-nav-wrap {
      padding: 0 12px !important;
      overflow: hidden;
    }
    #tabs .nav-tabs {
      flex-wrap: nowrap !important;
      overflow-x: auto !important;
      gap: 8px !important;
      padding-bottom: 4px;
      scrollbar-width: none;
    }
    #tabs .nav-tabs::-webkit-scrollbar { display: none; }
    #tabs .nav-item { flex: 0 0 auto !important; flex-grow: 0 !important; }
    #tabs .nav-tabs .nav-link,
    #tabs .nav-tabs .nav-link.active {
      width: auto !important;
      min-width: 110px !important;
      height: 52px !important;
      font-size: 13px !important;
      white-space: nowrap;
      padding: 0 12px;
    }
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
  const tabPanes = document.querySelectorAll('.tab-pane');

  tabLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetTab = this.getAttribute('data-tab');
      tabLinks.forEach(l => l.classList.remove('active'));
      tabPanes.forEach(p => p.classList.remove('active'));
      this.classList.add('active');
      document.getElementById(targetTab).classList.add('active');
      history.pushState(null, null, '#' + targetTab);
    });
  });

  const hash = window.location.hash.substring(1);
  if (hash) {
    const targetLink = document.querySelector(`[data-tab="${hash}"]`);
    if (targetLink) {
      targetLink.click();
    }
  }

  document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('input', function() {
      if (this.value < 1) {
        this.value = 1;
      }
    });
  });
});
</script>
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
@endpush