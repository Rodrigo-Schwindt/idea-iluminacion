@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  
  <div class="d-flex justify-content-between align-items-center mb-4">

  </div>

  <div class="form-section-card">
    <div class="card-header-section" style="margin-bottom: 16px;">
      <h3 class="section-title">Filtros</h3>
    </div>
    <div>
      <form method="GET" action="{{ route('admin.orders.index') }}" id="filter-form">
        <div class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Nº Pedido</label>
            <input type="text" name="order_number" class="form-input-modern" value="{{ request('order_number') }}" placeholder="00001203">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-input-modern">
              <option value="">Todos</option>
              @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                  {{ $cliente->nombre }} {{ $cliente->apellido }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">Estado</label>
            <select name="status" class="form-input-modern">
              <option value="">Todos</option>

              <option value="entregado" {{ request('status') == 'entregado' ? 'selected' : '' }}>Entregado</option>
              <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">Desde</label>
            <input type="date" name="date_from" class="form-input-modern" value="{{ request('date_from') }}">
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">Hasta</label>
            <input type="date" name="date_to" class="form-input-modern" value="{{ request('date_to') }}">
          </div>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-2">
          <button type="submit" class="btn-primary-modern">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            Buscar
          </button>
          <a href="{{ route('admin.orders.index') }}" class="btn-secondary-modern">
            Limpiar
          </a>
        </div>
      </form>
    </div>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Pedidos ({{ $orders->total() }})</h3>
    </div>
    <div class="table-wrapper">
        <table class="modern-table">
          <thead>
            <tr>
              <th>Nº Pedido</th>
              <th>Cliente</th>
              <th>Fecha Compra</th>
              <th>Fecha Entrega</th>
              <th class="text-center">Estado</th>
              <th class="text-end">Total</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr>
                <td>
                  <div class="content-cell">
                    <strong>{{ $order->order_number }}</strong>
                    <p class="text-muted-small">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                  </div>
                </td>
                <td>
                  <div class="content-cell">
                    <strong>{{ $order->cliente->nombre }} {{ $order->cliente->apellido }}</strong>
                    <p class="text-muted-small">{{ $order->cliente->email }}</p>
                  </div>
                </td>
                <td>{{ $order->purchase_date->format('d/m/Y') }}</td>
                <td>
                  @if($order->delivery_date)
                    <span class="status-badge status-delivered">{{ $order->delivery_date->format('d/m/Y') }}</span>
                  @else
                    <button class="btn-primary-modern btn-primary-compact" onclick="openDeliveryDateModal({{ $order->id }})" type="button">
                      Asignar fecha
                    </button>
                  @endif
                </td>
                <td class="text-center">
                  <select class="form-input-modern status-select" style="padding-top:6px;padding-bottom:6px;"
                          data-order-id="{{ $order->id }}" 
                          data-previous-value="{{ $order->status }}"
                          onchange="updateStatus(this)">
                    <option value="entregado" {{ $order->status == 'entregado' ? 'selected' : '' }}>Entregado</option>
                    <option value="cancelado" {{ $order->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                  </select>
                </td>
                <td class="text-end">
                  <strong>${{ number_format($order->total, 2, ',', '.') }}</strong>
                  <br>
                  <span class="text-muted-small">{{ $order->items->count() }} items</span>
                </td>
                <td class="text-center">
                  <div class="action-buttons">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-action-edit" title="Ver detalle">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.orders.invoice', $order->id) }}" class="btn-action-edit" title="Pedido PDF">
                      <i class="fas fa-file-pdf"></i>
                    </a>
                    @if($order->attachment)
                      <a href="{{ route('admin.orders.download-attachment', $order->id) }}" class="btn-action-edit" title="Descargar adjunto">
                        <i class="fas fa-paperclip"></i>
                      </a>
                    @endif
                    <button onclick="deleteOrder({{ $order->id }})" class="btn-action-delete" type="button" title="Eliminar">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5">
                  <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                  <p class="text-muted">No hay pedidos para mostrar</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

  <div class="d-flex justify-content-center mt-4">
        {{ $orders->withQueryString()->links() }}
      </div>
    </div>
  </div>
</div>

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
        <input type="hidden" id="delivery-order-id">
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

.content-header {
  margin-bottom: 24px;
}

.page-title {
  font-size: 32px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 8px;
}

.page-subtitle {
  font-size: 15px;
  color: var(--text-secondary);
  margin: 0;
}

.form-section-card,
.table-card {
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: var(--shadow-sm);
}

.card-header-section {
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border-color);
}

.section-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin: 0;
  display: flex;
  align-items: center;
}

.section-title::before {
  content: '';
  width: 4px;
  height: 20px;
  background: var(--primary-color);
  border-radius: 2px;
  margin-right: 12px;
}

.form-label {
  display: block;
  font-size: 12px;
  font-weight: 500;
  color: var(--text-secondary);
  margin-bottom: 6px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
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

.btn-icon {
  width: 16px;
  height: 16px;
}

.btn-primary-compact {
  padding: 6px 12px;
  font-size: 12px;
}

.table-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border-color);
}

.table-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin: 0;
}

.table-wrapper {
  overflow-x: auto;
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

.modern-table tbody tr:hover {
  background: rgba(0, 0, 0, 0.02);
}

.content-cell {
  line-height: 1.5;
}

.content-cell strong {
  display: block;
  margin-bottom: 2px;
}

.text-muted-small {
  font-size: 12px;
  color: var(--text-muted);
}

.action-buttons {
  display: flex;
  gap: 6px;
  justify-content: center;
}

.btn-action-edit,
.btn-action-delete {
  width: 34px;
  height: 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  border: 1px solid var(--border-color);
  background: var(--surface-light);
  color: var(--text-secondary);
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-action-edit:hover {
  border-color: var(--primary-color);
  color: var(--primary-color);
}

.btn-action-delete {
  color: #b91c1c;
}

.btn-action-delete:hover {
  border-color: #b91c1c;
  background: rgba(239, 68, 68, 0.08);
}

.status-badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
}

.status-delivered {
  background: rgba(59, 130, 246, 0.12);
  color: #1d4ed8;
}

.modern-delivery-modal .modal-content {
  border-radius: 16px;
  border: 1px solid var(--border-color);
  box-shadow: var(--shadow-md);
}

.modern-delivery-modal .modal-header {
  border-bottom: 1px solid var(--border-color);
}

.modern-delivery-modal .modal-title {
  font-weight: 600;
  color: var(--text-primary);
}

.modern-delivery-modal .modal-footer {
  border-top: 1px solid var(--border-color);
}

@media (max-width: 768px) {
  .modern-main-content {
    margin-left: 0;
    padding: 90px 16px 16px;
  }

  .form-section-card,
  .table-card {
    padding: 16px;
  }

  .table-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
  }
}
</style>
@endpush

@push('scripts')
<script>
function updateStatus(selectElement) {
  const orderId = selectElement.dataset.orderId;
  const newStatus = selectElement.value;
  
  if (!confirm('¿Cambiar el estado del pedido?')) {
    selectElement.value = selectElement.dataset.previousValue || 'pendiente';
    return;
  }
  
  fetch(`/admin/pedidos/${orderId}/status`, {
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
      selectElement.dataset.previousValue = newStatus;
      showAlert('success', data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showAlert('danger', 'Error al actualizar el estado');
    selectElement.value = selectElement.dataset.previousValue || 'pendiente';
  });
}

function openDeliveryDateModal(orderId) {
  document.getElementById('delivery-order-id').value = orderId;
  document.getElementById('delivery-date-input').value = '';
  new bootstrap.Modal(document.getElementById('deliveryDateModal')).show();
}

function saveDeliveryDate() {
  const orderId = document.getElementById('delivery-order-id').value;
  const deliveryDate = document.getElementById('delivery-date-input').value;
  
  if (!deliveryDate) {
    alert('Por favor selecciona una fecha');
    return;
  }
  
  fetch(`/admin/pedidos/${orderId}/delivery-date`, {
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
      showAlert('success', data.message);
      bootstrap.Modal.getInstance(document.getElementById('deliveryDateModal')).hide();
      setTimeout(() => location.reload(), 1000);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showAlert('danger', 'Error al asignar fecha');
  });
}

function deleteOrder(orderId) {
  if (!confirm('¿Estás seguro de eliminar este pedido? Esta acción no se puede deshacer.')) {
    return;
  }
  
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = `/admin/pedidos/${orderId}`;
  
  const csrfInput = document.createElement('input');
  csrfInput.type = 'hidden';
  csrfInput.name = '_token';
  csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
  
  const methodInput = document.createElement('input');
  methodInput.type = 'hidden';
  methodInput.name = '_method';
  methodInput.value = 'DELETE';
  
  form.appendChild(csrfInput);
  form.appendChild(methodInput);
  document.body.appendChild(form);
  form.submit();
}

function exportExcel() {
  const form = document.getElementById('filter-form');
  const url = new URL(window.location.origin + '/admin/pedidos/exportar/excel');
  const formData = new FormData(form);
  
  formData.forEach((value, key) => {
    if (value) url.searchParams.append(key, value);
  });
  
  window.location.href = url.toString();
}

function showAlert(type, message) {
  const alertDiv = document.createElement('div');
  alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
  alertDiv.innerHTML = `
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  `;
  
  const mainContent = document.querySelector('.main-content');
  mainContent.insertBefore(alertDiv, mainContent.firstChild);
  
  setTimeout(() => alertDiv.remove(), 3000);
}
</script>
@endpush
@endsection