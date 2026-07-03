@extends('layouts.app')
@section('content')
<div class="modern-main-content actions-card">
  
  <!-- Encabezado -->
  <div class="content-header d-flex justify-content-between align-items-center mb-4">
    <div>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary mb-2">
        <i class="fas fa-arrow-left"></i> Volver
      </a>
      <h2 class="mb-0">Pedido #{{ $order->order_number }}</h2>
      <p class="text-muted">Realizado el {{ $order->purchase_date->format('d/m/Y H:i') }}</p>
    </div>
    <div>
      <span class="badge bg-{{ $order->status_badge }} text-black fs-5 px-4 py-2">
        {{ $order->status_name }}
      </span>
    </div>
  </div>

  <div class="row">
    <!-- Información del cliente -->
    <div class="col-md-4 mb-4">
      <div class="info-card h-100">
        <div class="info-card-header info-card-header-primary">
          <i class="fas fa-user"></i> Información del Cliente
        </div>
        <div class="info-card-body">
          <p><strong>Nombre:</strong><br>{{ $order->cliente->nombre }} {{ $order->cliente->apellido }}</p>
          <p><strong>Email:</strong><br>{{ $order->cliente->email }}</p>
          <p><strong>Teléfono:</strong><br>{{ $order->cliente->telefono ?? 'No especificado' }}</p>
          <p><strong>Empresa:</strong><br>{{ $order->cliente->empresa ?? 'No especificada' }}</p>
          <p><strong>Rol:</strong><br>{{ $order->cliente->rol() }}</p>
        </div>
      </div>
    </div>

    <!-- Información de entrega -->
    <div class="col-md-4 mb-4">
      <div class="info-card h-100">
        <div class="info-card-header info-card-header-success">
          <i class="fas fa-truck"></i> Información de Entrega
        </div>
        <div class="info-card-body">
          <p><strong>Tipo de entrega:</strong><br>{{ $order->delivery_type_name }}</p>
          <p><strong>Dirección:</strong><br>{{ $order->delivery_address ?? 'No especificada' }}</p>
          <p><strong>Código Postal:</strong><br>{{ $order->delivery_postal_code ?? 'No especificado' }}</p>
          <p>
            <strong>Fecha de entrega:</strong><br>
            @if($order->delivery_date)
              <span class="status-badge status-delivered">{{ $order->delivery_date->format('d/m/Y') }}</span>
            @else
              <button class="btn-primary-modern btn-primary-compact" type="button" onclick="openDeliveryDateModal()">
                Asignar fecha
              </button>
            @endif
          </p>
        </div>
      </div>
    </div>

    <!-- Información del pedido -->
    <div class="col-md-4 mb-4">
      <div class="info-card h-100">
        <div class="info-card-header info-card-header-info">
          <i class="fas fa-info-circle"></i> Detalles del Pedido
        </div>
        <div class="info-card-body">
          <p><strong>Método de pago:</strong><br>{{ $order->payment_method_name }}</p>
          
          @if($order->message)
            <p><strong>Mensaje del cliente:</strong><br>{{ $order->message }}</p>
          @endif
          
          @if($order->attachment)
            <p>
              <strong>Archivo adjunto:</strong><br>
              <a href="{{ route('admin.orders.download-attachment', $order->id) }}" class="btn btn-sm btn-warning">
                <i class="fas fa-download"></i> Descargar archivo
              </a>
            </p>
          @endif
          
          <div class="mt-3">
            <label class="form-label"><strong>Cambiar estado:</strong></label>
            <select class="form-input-modern" id="status-select" onchange="updateStatus()">
              <option value="pendiente" {{ $order->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
              <option value="proceso" {{ $order->status == 'proceso' ? 'selected' : '' }}>En Proceso</option>
              <option value="enviado" {{ $order->status == 'enviado' ? 'selected' : '' }}>Enviado</option>
              <option value="entregado" {{ $order->status == 'entregado' ? 'selected' : '' }}>Entregado</option>
              <option value="cancelado" {{ $order->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Productos del pedido -->
  <div class="table-card mb-4">
    <div class="table-header">
      <h3 class="table-title"><i class="fas fa-box"></i> Productos ({{ $order->items->count() }} items)</h3>
    </div>
    <div class="table-wrapper p-0">
      <div class="table-responsive">
        <table class="modern-table mb-0">
          <thead>
            <tr>
              <th style="width: 80px;"></th>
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
                    <img src="{{ $item->product_image }}" class="product-thumb" alt="Imagen producto">
                  @else
                    <div class="product-thumb product-thumb-empty">
                      <i class="fas fa-image text-muted"></i>
                    </div>
                  @endif
                </td>
                <td><strong>{{ $item->product_code }}</strong></td>
                <td>{{ $item->product_name }}</td>
                <td class="text-center"><span class="status-badge">{{ $item->quantity }}</span></td>
                <td class="text-end">${{ number_format($item->unit_price, 2, ',', '.') }}</td>
                <td class="text-end">
                  @if($item->discount_percentage > 0)
                    <span class="text-success">-{{ $item->discount_percentage }}%</span><br>
                    <small class="text-muted">${{ number_format($item->discount_amount, 2, ',', '.') }}</small>
                  @else
                    -
                  @endif
                </td>
                <td class="text-end"><strong>${{ number_format($item->total, 2, ',', '.') }}</strong></td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="6" class="text-end"><strong>Subtotal:</strong></td>
              <td class="text-end"><strong>${{ number_format($order->subtotal, 2, ',', '.') }}</strong></td>
            </tr>
            @if($order->discount_amount > 0)
            <tr>
              <td colspan="6" class="text-end text-success"><strong>Descuento:</strong></td>
              <td class="text-end text-success"><strong>-${{ number_format($order->discount_amount, 2, ',', '.') }}</strong></td>
            </tr>
            @endif
            <tr>
              <td colspan="6" class="text-end"><strong>IVA (21%):</strong></td>
              <td class="text-end"><strong>${{ number_format($order->iva, 2, ',', '.') }}</strong></td>
            </tr>
            <tr class="">
              <td colspan="6" class="text-end"><h5 class="mb-0"><strong>TOTAL:</strong></h5></td>
              <td class="text-end"><h5 class="mb-0 "><strong>${{ number_format($order->total, 2, ',', '.') }}</strong></h5></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <!-- Acciones -->
  <div class="">
    <div class="d-flex gap-2 justify-content-end">
      <a href="{{ route('admin.orders.invoice', $order->id) }}" class="btn-primary-modern">
        <i class="fas fa-file-pdf"></i> Generar Factura PDF
      </a>
      <button onclick="deleteOrder()" type="button" class="btn-secondary-modern" style="border-color:#b91c1c;color:#b91c1c;">
        <i class="fas fa-trash"></i> Eliminar Pedido
      </button>
    </div>
  </div>
</div>

<!-- Modal asignar fecha -->
<div class="modal fade modern-delivery-modal" id="deliveryDateModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Asignar fecha de entrega</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <label class="form-label mb-2">Fecha de entrega</label>
        <input type="date" id="delivery-date-input" class="form-input-modern" min="{{ date('Y-m-d') }}">
        <p class="text-muted-small mt-2">Esta fecha se mostrará en el detalle del pedido y en los reportes.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary-modern" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn-primary-modern" onclick="saveDeliveryDate()">Guardar</button>
      </div>
    </div>
  </div>
</div>

@push('css')
<style>
:root {
  --primary-color: #BC6935;
  --primary-hover: #a35729;
  --bg-light: #f5f5f5;
  --surface-light: #ffffff;
  --text-primary: #1a1a1a;
  --text-secondary: #6b6b6b;
  --text-muted: #9ca3af;
  --border-color: #e5e7eb;
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.modern-main-content {
  margin-left: 280px;
  padding: 100px 32px 32px;
  min-height: 100vh;
  background: var(--bg-light);
}

.page-title {
  font-size: 32px;
  font-weight: 700;
  color: var(--text-primary);
}

.text-muted {
  color: var(--text-secondary) !important;
}

.info-card,
.table-card,
.actions-card {
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  box-shadow: var(--shadow-sm);
}

.info-card-header {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border-color);
  border-radius: 12px 12px 0 0;
  font-weight: 600;
  color: #fff;
}

.info-card-header-primary { background: #2563eb; }
.info-card-header-success { background: #16a34a; }
.info-card-header-info { background: #0ea5e9; }

.info-card-body {
  padding: 16px 18px;
}

.table-card {
  padding: 0;
}

.table-header {
  padding: 16px 20px;
  border-bottom: 1px solid var(--border-color);
}

.table-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin: 0;
}

.table-wrapper {
  padding: 0 0 8px 0;
}

.modern-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

.modern-table thead th {
  background: var(--bg-light);
  color: var(--text-secondary);
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 14px;
  border-bottom: 1px solid var(--border-color);
}

.modern-table tbody td {
  padding: 12px 14px;
  border-bottom: 1px solid var(--border-color);
  font-size: 14px;
}

.modern-table tfoot td {
  padding: 10px 14px;
  border-top: 1px solid var(--border-color);
}

.product-thumb {
  width: 60px;
  height: 60px;
  border-radius: 10px;
  object-fit: cover;
  border: 1px solid var(--border-color);
}

.product-thumb-empty {
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg-light);
}

.status-badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
  background: rgba(148, 163, 184, 0.16);
  color: #374151;
}

.status-delivered {
  background: rgba(59, 130, 246, 0.12);
  color: #1d4ed8;
}

.text-muted-small {
  font-size: 12px;
  color: var(--text-muted);
}

.btn-primary-modern {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 18px;
  background: var(--primary-color);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none;
}

.btn-primary-modern:hover {
  background: var(--primary-hover);
  box-shadow: 0 4px 12px rgba(188, 105, 53, 0.3);
  transform: translateY(-1px);
}

.btn-secondary-modern {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 18px;
  background: var(--surface-light);
  color: var(--text-secondary);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none;
}

.btn-secondary-modern:hover {
  background: var(--bg-light);
  color: var(--text-primary);
  border-color: var(--text-muted);
}

.btn-primary-compact {
  padding: 6px 12px;
  font-size: 12px;
}

.form-input-modern {
  width: 100%;
  padding: 10px 14px;
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  font-size: 14px;
  color: var(--text-primary);
  transition: all 0.2s ease;
}

.form-input-modern:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.form-label {
  font-size: 12px;
  font-weight: 500;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.modern-delivery-modal .modal-content {
  border-radius: 16px;
  border: 1px solid var(--border-color);
  box-shadow: var(--shadow-md);
}

.modern-delivery-modal .modal-header {
  border-bottom: 1px solid var(--border-color);
}

.modern-delivery-modal .modal-footer {
  border-top: 1px solid var(--border-color);
}

@media (max-width: 768px) {
  .modern-main-content {
    margin-left: 0;
    padding: 90px 16px 16px;
  }

  .info-card,
  .table-card,
  .actions-card {
    border-radius: 10px;
  }
}
</style>
@endpush

@push('scripts')
<script>
// Actualizar estado
function updateStatus() {
  const newStatus = document.getElementById('status-select').value;
  
  if (!confirm('¿Cambiar el estado del pedido?')) {
    return;
  }
  
  fetch(`/admin/pedidos/{{ $order->id }}/status`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ status: newStatus })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      location.reload();
    }
  });
}

// Modal fecha de entrega
function openDeliveryDateModal() {
  new bootstrap.Modal(document.getElementById('deliveryDateModal')).show();
}

function saveDeliveryDate() {
  const deliveryDate = document.getElementById('delivery-date-input').value;
  
  if (!deliveryDate) {
    alert('Por favor selecciona una fecha');
    return;
  }
  
  fetch(`/admin/pedidos/{{ $order->id }}/delivery-date`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ delivery_date: deliveryDate })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      location.reload();
    }
  });
}

// Eliminar
function deleteOrder() {
  if (!confirm('¿Eliminar este pedido? Esta acción no se puede deshacer.')) {
    return;
  }
  
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '/admin/pedidos/{{ $order->id }}';
  
  const csrf = document.createElement('input');
  csrf.type = 'hidden';
  csrf.name = '_token';
  csrf.value = document.querySelector('meta[name="csrf-token"]').content;
  
  const method = document.createElement('input');
  method.type = 'hidden';
  method.name = '_method';
  method.value = 'DELETE';
  
  form.appendChild(csrf);
  form.appendChild(method);
  document.body.appendChild(form);
  form.submit();
}
</script>
@endpush
@endsection