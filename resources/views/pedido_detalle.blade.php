@extends('layouts.apppage')
@section('title', 'Detalle del pedido')
@section('noindex', '1')

@section('content')
<div class="max-w-[1224px] mx-auto my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2>Pedido #{{ $order->order_number }}</h2>
      <p class="text-muted mb-0">Realizado el {{ $order->purchase_date->format('d/m/Y') }}</p>
    </div>
    <div>
      <span class="badge bg-{{ $order->status_badge }} fs-6 px-4 py-2">
        {{ $order->status_name }}
      </span>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-6 mb-3">
      <div class="card h-100">
        <div class="card-header bg-gray-1">
          <strong>Información de entrega</strong>
        </div>
        <div class="card-body">
          <p><strong>Tipo de entrega:</strong> {{ $order->delivery_type_name }}</p>
          <p><strong>Dirección:</strong> {{ $order->delivery_address ?? 'No especificada' }}</p>
          <p><strong>Código Postal:</strong> {{ $order->delivery_postal_code ?? 'No especificado' }}</p>
          <p><strong>Fecha de entrega:</strong> 
            <span class="text-primary">
              {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : 'Pendiente de asignación' }}
            </span>
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <div class="card h-100">
        <div class="card-header bg-gray-1">
          <strong>Detalles del pedido</strong>
        </div>
        <div class="card-body">
          <p><strong>Forma de pago:</strong> {{ $order->payment_method_name }}</p>
          @if($order->message)
            <p><strong>Mensaje:</strong><br>{{ $order->message }}</p>
          @endif
          @if($order->attachment)
            <p>
              <strong>Archivo adjunto:</strong><br>
              <a href="{{ asset('storage/' . $order->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-download"></i> Descargar archivo
              </a>
            </p>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Productos del pedido -->
  <div class="card mb-4">
    <div class="card-header bg-gray-1">
      <strong>Productos ({{ $order->items->count() }} items)</strong>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th></th>
              <th>Código</th>
              <th>Producto</th>
              <th class="text-center">Cantidad</th>
              <th class="text-end">Precio Unit.</th>
              <th class="text-end">Descuento</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
              <tr>
                <td>
                  @if($item->product_image)
                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name ?? 'Producto' }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                  @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                      <i class="fas fa-image text-muted"></i>
                    </div>
                  @endif
                </td>
                <td><strong>{{ $item->product_code }}</strong></td>
                <td>{{ $item->product_name }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-end">${{ number_format($item->unit_price, 2, ',', '.') }}</td>
                <td class="text-end">
                  @if($item->discount_percentage > 0)
                    <span class="text-success">-{{ $item->discount_percentage }}%</span>
                  @else
                    -
                  @endif
                </td>
                <td class="text-end"><strong>${{ number_format($item->total, 2, ',', '.') }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Resumen de totales -->
  <div class="row">
    <div class="col-md-6 offset-md-6">
      <div class="card">
        <div class="card-header bg-gray-1">
          <strong>Resumen del pedido</strong>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal:</span>
            <strong>${{ number_format($order->subtotal, 2, ',', '.') }}</strong>
          </div>
          @if($order->discount_amount > 0)
            <div class="d-flex justify-content-between mb-2 text-success">
              <span>Descuento:</span>
              <strong>-${{ number_format($order->discount_amount, 2, ',', '.') }}</strong>
            </div>
          @endif
          <div class="d-flex justify-content-between mb-2">
            <span>IVA (21%):</span>
            <strong>${{ number_format($order->iva, 2, ',', '.') }}</strong>
          </div>
          <hr>
          <div class="d-flex justify-content-between">
            <h5 class="mb-0"><strong>Total:</strong></h5>
            <h5 class="mb-0"><strong class="text-primary">${{ number_format($order->total, 2, ',', '.') }}</strong></h5>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Botones de acción -->
  <div class="row mt-4">
    <div class="col-12 text-center">
      <a href="{{ route('client.proceso-compra') }}" class="btn btn-outline-secondary px-5 py-2 me-3" style="border-radius: 30px;">
        <i class="fas fa-arrow-left"></i> Volver a mis pedidos
      </a>
      <form action="{{ route('order.reorder', $order->id) }}" method="POST" class="d-inline-block">
        @csrf
        <button type="submit" class="btn text-white px-5 py-2" style="background-color: #BC6935; border-radius: 30px;">
          <i class="fas fa-redo"></i> Recomprar
        </button>
      </form>
    </div>
  </div>
</div>

<style>
  .bg-gray-1 {
    background-color: #F7F7F7;
  }
  .card {
    border-radius: 10px;
  }
  .card-header {
    border-radius: 10px 10px 0 0 !important;
  }
</style>
@endsection