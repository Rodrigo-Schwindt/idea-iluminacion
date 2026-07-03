@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Solicitudes de Muestras</h1>
    <p class="page-subtitle">Gestiona las solicitudes de muestras de productos y su estado</p>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
  @endif

  <div class="form-section-card">
    <div class="card-header-section" style="border-bottom:none;margin-bottom:16px;padding-bottom:0;">
      <h3 class="section-title">Filtros</h3>
    </div>
    <form method="GET">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Buscar</label>
          <input type="text" name="search" class="form-input-modern" placeholder="Cliente, email o producto..."
                 value="{{ request('search') }}">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Estado</label>
          <select name="status" class="form-input-modern">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="aprobada" {{ request('status') == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
            <option value="entregada" {{ request('status') == 'entregada' ? 'selected' : '' }}>Entregada</option>
            <option value="rechazada" {{ request('status') == 'rechazada' ? 'selected' : '' }}>Rechazada</option>
          </select>
        </div>
        <div class="col-md-5 mb-3 d-flex align-items-end justify-content-end gap-2">
          <button type="submit" class="btn-primary-modern">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            Filtrar
          </button>
          <a href="{{ route('admin.sample-requests.index') }}" class="btn-secondary-modern">
            Limpiar
          </a>
        </div>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Listado de solicitudes ({{ $sampleRequests->total() }})</h3>
    </div>

    <div class="table-wrapper">
      <table class="modern-table">
        <thead>
          <tr>
            <th width="50">ID</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th width="140">Estado</th>
            <th width="150">Fecha Solicitud</th>
            <th width="120" class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sampleRequests as $request)
          <tr>
            <td><strong>#{{ $request->id }}</strong></td>
            <td>
              <div class="content-cell">
                <strong>{{ $request->cliente->nombre }} {{ $request->cliente->apellido }}</strong>
                <p class="text-muted-small">{{ $request->cliente->email }}</p>
                @if($request->cliente->telefono)
                  <p class="text-muted-small">Tel: {{ $request->cliente->telefono }}</p>
                @endif
              </div>
            </td>
            <td>
              <div class="content-cell">
                <strong>{{ $request->product->code }}</strong>
                <p class="text-muted-small">{{ $request->product->name }}</p>
                @if($request->notes)
                  <p class="text-muted-small"><em>Nota: {{ Str::limit($request->notes, 50) }}</em></p>
                @endif
              </div>
            </td>
            <td>
              @switch($request->status)
                @case('pendiente')
                  <span class="status-badge status-pending">Pendiente</span>
                  @break
                @case('aprobada')
                  <span class="status-badge status-approved">Aprobada</span>
                  @break
                @case('entregada')
                  <span class="status-badge status-delivered">Entregada</span>
                  @break
                @case('rechazada')
                  <span class="status-badge status-rejected">Rechazada</span>
                  @break
              @endswitch
            </td>
            <td>
              <span>{{ $request->created_at->format('d/m/Y') }}</span><br>
              <span class="text-muted-small">{{ $request->created_at->format('H:i') }}</span>
            </td>
            <td class="text-center">
              <button class="btn-primary-modern btn-primary-compact" data-toggle="modal" data-target="#modal-{{ $request->id }}">
                Gestionar
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4">
              <p class="text-muted-small mb-0">No hay solicitudes de muestras</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
      {{ $sampleRequests->links() }}
    </div>
  </div>
</div>

@foreach($sampleRequests as $request)
<div class="modal fade modern-sample-modal" id="modal-{{ $request->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form action="{{ route('admin.sample-requests.update-status', $request->id) }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Gestionar Solicitud #{{ $request->id }}</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <h6 class="text-muted">CLIENTE</h6>
            <p class="mb-1"><strong>{{ $request->cliente->nombre }} {{ $request->cliente->apellido }}</strong></p>
            <p class="mb-1 text-muted">{{ $request->cliente->email }}</p>
            @if($request->cliente->telefono)
              <p class="mb-1 text-muted">{{ $request->cliente->telefono }}</p>
            @endif
            @if($request->cliente->empresa)
              <p class="mb-0 text-muted"><em>{{ $request->cliente->empresa }}</em></p>
            @endif
          </div>
          <div class="col-md-6">
            <h6 class="text-muted">PRODUCTO</h6>
            <p class="mb-1"><strong>{{ $request->product->code }}</strong></p>
            <p class="mb-0 text-muted">{{ $request->product->name }}</p>
          </div>
        </div>

        @if($request->notes)
        <div class="mb-3">
          <h6 class="text-muted">NOTAS DEL CLIENTE</h6>
          <div class="alert alert-light">{{ $request->notes }}</div>
        </div>
        @endif

        <hr>

        <div class="form-group">
          <label class="form-label"><strong>Estado</strong></label>
          <select name="status" class="form-input-modern" required>
            <option value="pendiente" {{ $request->status == 'pendiente' ? 'selected' : '' }}>
              🟡 Pendiente de aprobación
            </option>
            <option value="aprobada" {{ $request->status == 'aprobada' ? 'selected' : '' }}>
              🟢 Aprobada (muestra autorizada)
            </option>
            <option value="entregada" {{ $request->status == 'entregada' ? 'selected' : '' }}>
              🔵 Muestra entregada
            </option>
            <option value="rechazada" {{ $request->status == 'rechazada' ? 'selected' : '' }}>
              🔴 Rechazada
            </option>
          </select>
        </div>

        <div class="form-group mt-3">
          <label class="form-label"><strong>Notas del administrador</strong></label>
          <textarea name="admin_notes" class="form-input-modern" rows="4" placeholder="Agregar notas internas...">{{ $request->admin_notes }}</textarea>
        </div>

        @if($request->approved_at || $request->delivered_at)
        <div class="mt-3">
          @if($request->approved_at)
          <div class="alert alert-light mb-2">
            <small><strong>Fecha aprobación:</strong> {{ $request->approved_at->format('d/m/Y H:i') }}</small>
          </div>
          @endif
          @if($request->delivered_at)
          <div class="alert alert-light">
            <small><strong>Fecha entrega:</strong> {{ $request->delivered_at->format('d/m/Y H:i') }}</small>
          </div>
          @endif
        </div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary-modern" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn-primary-modern">
          Guardar Cambios
        </button>
      </div>
    </form>
  </div>
</div>
@endforeach

@endsection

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
    margin-bottom: 24px;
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
    padding: 10px 20px;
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
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary-modern:hover {
    background: var(--bg-light);
    color: var(--text-primary);
    border-color: var(--text-muted);
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

.btn-primary-compact {
    padding: 8px 14px;
    font-size: 13px;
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
    padding: 14px 16px;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-primary);
    font-size: 14px;
    vertical-align: middle;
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
    color: var(--text-primary);
}

.text-muted-small {
    font-size: 12px;
    color: var(--text-muted);
    margin: 0;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.status-pending {
    background: rgba(245, 158, 11, 0.12);
    color: #b45309;
}

.status-approved {
    background: rgba(34, 197, 94, 0.12);
    color: #15803d;
}

.status-delivered {
    background: rgba(59, 130, 246, 0.12);
    color: #1d4ed8;
}

.status-rejected {
    background: rgba(239, 68, 68, 0.12);
    color: #b91c1c;
}

.modern-sample-modal .modal-content {
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-md);
}

.modern-sample-modal .modal-header {
    border-bottom: 1px solid var(--border-color);
}

.modern-sample-modal .modal-footer {
    border-top: 1px solid var(--border-color);
}

@media (max-width: 768px) {
    .modern-main-content {
        margin-left: 0;
        padding: 90px 16px 16px;
    }

    .page-title {
        font-size: 24px;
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

    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush