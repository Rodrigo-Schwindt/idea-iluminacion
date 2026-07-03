@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Gestión de Facturas</h1>
    <p class="page-subtitle">Administra todas tus facturas generadas</p>
  </div>

  @if(session('success'))
    <div class="alert-success-modern">
      {{ session('success') }}
      <button type="button" class="alert-close-modern" onclick="this.parentElement.style.display='none';">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
  @endif

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Filtros de Búsqueda</h3>
    </div>

    <form method="GET" action="{{ route('admin.invoices.index') }}" class="filters-grid">
      <div class="filter-field filter-cliente">
        <label class="form-label">Cliente</label>
        <select name="cliente_id" class="form-input-modern">
          <option value="">Todos los clientes</option>
          @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
              {{ $cliente->nombre }} {{ $cliente->apellido }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="filter-field">
        <label class="form-label">Tipo</label>
        <input type="text" name="receipt_type" class="form-input-modern" value="{{ request('receipt_type') }}" placeholder="FC, NC, ND">
      </div>

      <div class="filter-field">
        <label class="form-label">Desde</label>
        <input type="date" name="date_from" class="form-input-modern" value="{{ request('date_from') }}">
      </div>

      <div class="filter-field">
        <label class="form-label">Hasta</label>
        <input type="date" name="date_to" class="form-input-modern" value="{{ request('date_to') }}">
      </div>

      <div class="filter-field filter-button">
        <button type="submit" class="btn-primary-modern w-100">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
          </svg>
          Buscar
        </button>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Listado de Facturas</h3>
      <a href="{{ route('admin.invoices.create') }}" class="btn-primary-modern">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Nueva Factura
      </a>
    </div>

    <div class="table-wrapper">
      <table class="modern-table">
        <thead>
          <tr>
            <th>Nº Factura</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Nº Comprobante</th>
            <th class="text-end">Importe</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($invoices as $invoice)
            <tr>
              <td><strong>{{ $invoice->invoice_number }}</strong></td>
              <td>
                <div class="content-cell">
                  <strong>{{ $invoice->cliente->nombre }} {{ $invoice->cliente->apellido }}</strong>
                  <p>{{ $invoice->cliente->email }}</p>
                </div>
              </td>
              <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
              <td><span class="type-badge">{{ $invoice->receipt_type }}</span></td>
              <td>{{ $invoice->receipt_number }}</td>
              <td class="text-end"><strong>${{ number_format($invoice->amount, 2, ',', '.') }}</strong></td>
              <td class="text-center">
                <div class="action-buttons">
                  <a href="{{ url($invoice->file_path) }}" class="btn-action-view" target="_blank" title="Ver PDF">
                    <i class="fas fa-eye"></i>
                  </a>
                  <button onclick="deleteInvoice({{ $invoice->id }})" class="btn-action-delete p-2" title="Eliminar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-5">
                <svg style="width: 48px; height: 48px; margin-bottom: 16px; color: var(--text-muted); margin-left: auto; margin-right: auto;" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                  <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
                <p class="text-muted">No hay facturas para mostrar</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="table-pagination">
      {{ $invoices->withQueryString()->links() }}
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

body {
    background: var(--bg-light);
}

.modern-main-content {
    margin-left: 280px;
    padding: 100px 32px 32px;
    min-height: 100vh;
    background: var(--bg-light);
}

.content-header {
    margin-bottom: 32px;
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.page-subtitle {
    font-size: 15px;
    color: var(--text-secondary);
    margin: 0;
}

.alert-success-modern {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid rgba(34, 197, 94, 0.3);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.alert-close-modern {
    width: 24px;
    height: 24px;
    border: none;
    background: transparent;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: inherit;
}

.alert-close-modern svg {
    width: 16px;
    height: 16px;
    stroke-width: 2;
}

.form-section-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-sm);
}

.form-section-card:hover {
    border-color: rgba(188, 105, 53, 0.4);
    box-shadow: var(--shadow-md);
}

.card-header-section {
    margin-bottom: 24px;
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

.filters-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
    gap: 20px;
    align-items: end;
}

.filter-field {
    display: flex;
    flex-direction: column;
}

.filter-cliente {
    min-width: 220px;
}

.filter-button {
    display: flex;
    align-items: end;
}

.form-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input-modern {
    width: 100%;
    padding: 12px 16px;
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.form-input-modern:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.btn-primary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(188, 105, 53, 0.2);
    text-decoration: none;
}

.btn-primary-modern:hover {
    background: var(--primary-hover);
    box-shadow: 0 4px 12px rgba(188, 105, 53, 0.3);
    transform: translateY(-1px);
    text-decoration: none;
    color: white;
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

.table-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-sm);
}

.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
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
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 16px;
    border-bottom: 2px solid var(--border-color);
    text-align: left;
}

.modern-table tbody td {
    padding: 16px;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-primary);
    font-size: 14px;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background: rgba(0, 0, 0, 0.02);
}

.content-cell {
    line-height: 1.6;
}

.content-cell strong {
    font-weight: 600;
    color: var(--text-primary);
    display: block;
    margin-bottom: 4px;
}

.content-cell p {
    margin: 0;
    color: var(--text-secondary);
    font-size: 13px;
}

.type-badge {
    display: inline-block;
    padding: 6px 12px;
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

.btn-action-view, .btn-action-delete {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--surface-light);
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-action-view {
    color: #2563eb;
}

.btn-action-view:hover {
    background: rgba(37, 99, 235, 0.1);
    border-color: #2563eb;
}

.btn-action-delete {
    color: #ef4444;
}

.btn-action-delete:hover {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
}

.text-end {
    text-align: right;
}

.text-center {
    text-align: center;
}

.text-muted {
    color: var(--text-muted);
}

.table-pagination {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

.table-pagination .pagination {
    display: flex;
    gap: 4px;
}

.table-pagination .pagination li {
    list-style: none;
}

.table-pagination .pagination a,
.table-pagination .pagination span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    color: var(--text-primary);
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s ease;
}

.table-pagination .pagination a:hover {
    background: var(--bg-light);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.table-pagination .pagination .active span {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.w-100 {
    width: 100%;
}

.py-5 {
    padding-top: 48px;
    padding-bottom: 48px;
}

@media (max-width: 900px) {
    .filters-grid {
        grid-template-columns: 1fr 1fr;
    }
    .filter-button {
        grid-column: 1 / -1;
    }
}

@media (max-width: 768px) {
    .modern-main-content {
        margin-left: 0;
        padding: 90px 16px 16px;
    }
    .page-title {
        font-size: 24px;
    }
    .form-section-card, .table-card {
        padding: 16px;
    }
    .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .filters-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('scripts')
<script>
function deleteInvoice(invoiceId) {
  if (!confirm('¿Eliminar esta factura? Esta acción no se puede deshacer.')) {
    return;
  }
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = `/admin/facturas/${invoiceId}`;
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
