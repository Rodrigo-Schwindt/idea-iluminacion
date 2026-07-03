@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header d-flex-between">
    <div>
      <h1 class="page-title">Nueva Factura</h1>
      <p class="page-subtitle">Carga una nueva factura al sistema</p>
    </div>
    <a href="{{ route('admin.invoices.index') }}" class="btn-secondary-modern">
      <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <polyline points="15 18 9 12 15 6"></polyline>
      </svg>
      Volver
    </a>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Datos de la Factura</h3>
    </div>

    <form action="{{ route('admin.invoices.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
      @csrf

      <div class="form-field span-6">
        <label class="form-label">Cliente *</label>
        <select name="cliente_id" class="form-input-modern" required id="cliente-select">
          <option value="">Seleccionar cliente</option>
          @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}">
              {{ $cliente->nombre }} {{ $cliente->apellido }} - {{ $cliente->email }}
            </option>
          @endforeach
        </select>
        @error('cliente_id')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-6">
        <label class="form-label">Pedido Relacionado</label>
        <select name="order_id" class="form-input-modern" id="order-select">
          <option value="">Ninguno</option>
          @foreach($orders as $order)
            <option value="{{ $order->id }}" data-cliente="{{ $order->cliente_id }}" data-amount="{{ $order->total }}">
              #{{ $order->order_number }} - {{ $order->cliente->nombre }} - ${{ number_format($order->total, 2, ',', '.') }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-field span-4">
        <label class="form-label">Tipo de Comprobante *</label>
        <input type="text" name="receipt_type" class="form-input-modern"
               value="{{ old('receipt_type', 'FC') }}"
               placeholder="FC, NC, ND, RC" required>
        @error('receipt_type')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-4">
        <label class="form-label">Nº de Comprobante *</label>
        <input type="text" name="receipt_number" class="form-input-modern"
               value="{{ old('receipt_number', $nextReceiptNumber) }}"
               placeholder="00001203" required readonly>
        @error('receipt_number')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-4">
        <label class="form-label">Nº de Factura</label>
        <input type="text" name="invoice_number" class="form-input-modern"
               value="{{ old('invoice_number') }}"
               placeholder="Se genera automáticamente">
        <div class="input-help">Dejar vacío para generar automáticamente</div>
        @error('invoice_number')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-6">
        <label class="form-label">Fecha *</label>
        <input type="date" name="invoice_date" class="form-input-modern"
               value="{{ old('invoice_date', date('Y-m-d')) }}" required>
        @error('invoice_date')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-6">
        <label class="form-label">Importe *</label>
        <input type="number" name="amount" class="form-input-modern"
               value="{{ old('amount') }}"
               step="0.01" min="0"
               placeholder="0.00" required id="amount-input">
        @error('amount')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field span-12">
        <label class="form-label">Archivo PDF *</label>
        <input type="file" name="file" class="form-input-modern" accept=".pdf" required>
        <div class="input-help">Máximo 10MB - Solo archivos PDF</div>
        @error('file')
          <div class="input-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-actions span-12">
        <a href="{{ route('admin.invoices.index') }}" class="btn-secondary-modern">
          Cancelar
        </a>
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V7l5-5h8l5 5v12a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Crear Factura
        </button>
      </div>
    </form>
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

.d-flex-between {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.content-header {
    margin-bottom: 32px;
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

.form-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 20px;
}

.form-field {
    display: flex;
    flex-direction: column;
}

.span-12 { grid-column: span 12; }
.span-6 { grid-column: span 6; }
.span-4 { grid-column: span 4; }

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

.input-help {
    margin-top: 6px;
    font-size: 12px;
    color: var(--text-muted);
}

.input-error {
    margin-top: 6px;
    font-size: 12px;
    color: #ef4444;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 10px;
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
    color: white;
}

.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    background: var(--surface-light);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-secondary-modern:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

@media (max-width: 900px) {
    .form-grid {
        grid-template-columns: 1fr 1fr;
    }
    .span-12 { grid-column: span 2; }
    .span-6 { grid-column: span 2; }
    .span-4 { grid-column: span 2; }
}

@media (max-width: 768px) {
    .modern-main-content {
        margin-left: 0;
        padding: 90px 16px 16px;
    }
    .page-title {
        font-size: 24px;
    }
    .form-section-card {
        padding: 16px;
    }
    .form-grid {
        grid-template-columns: 1fr;
    }
    .span-12, .span-6, .span-4 {
        grid-column: span 1;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const clienteSelect = document.getElementById('cliente-select');
  const orderSelect = document.getElementById('order-select');
  const amountInput = document.getElementById('amount-input');

  clienteSelect.addEventListener('change', function() {
    const clienteId = this.value;
    const options = orderSelect.querySelectorAll('option[data-cliente]');
    options.forEach(option => {
      if (clienteId && option.dataset.cliente != clienteId) {
        option.style.display = 'none';
      } else {
        option.style.display = 'block';
      }
    });
    orderSelect.value = '';
  });

  orderSelect.addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    if (selectedOption.dataset.amount) {
      amountInput.value = parseFloat(selectedOption.dataset.amount).toFixed(2);
    }
  });
});
</script>
@endpush
@endsection
