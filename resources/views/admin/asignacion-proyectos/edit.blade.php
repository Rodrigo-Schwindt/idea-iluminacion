@extends('layouts.app')
@section('content')
<div class="modern-main-content ">
    <div class="content-header">
        <h1 class="page-title">Asignar Clientes</h1>
        <p class="page-subtitle">Proyecto: <strong>{!! $proyecto->content1 !!}</strong></p>
    </div>

    <div class="form-section-card">
        <div class="card-header-section" style="display:flex;align-items:center;justify-content:space-between;">
            <h3 class="section-title" style="margin-bottom:0;">Asignar Clientes al Proyecto</h3>
            <a href="{{ route('admin.asignacion-proyectos.index') }}" class="btn-secondary-modern" style="text-decoration:none;">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                Volver
            </a>
        </div>

        <form action="{{ route('admin.asignacion-proyectos.update', $proyecto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label">Buscar Cliente</label>
                        <input type="text" id="searchCliente" class="form-input-modern" placeholder="Buscar por nombre, apellido o email...">
                    </div>
                </div>
                <div class="col-sm-12 col-md-6" style="display:flex;align-items:flex-end;justify-content:flex-end;gap:12px;">
                    <button type="button" class="btn-secondary-modern" onclick="selectAll()">Seleccionar Todos</button>
                    <button type="button" class="btn-secondary-modern" onclick="deselectAll()">Deseleccionar Todos</button>
                </div>
            </div>

            <div style="max-height:500px;overflow-y:auto;border:1px solid var(--border-color);border-radius:8px;padding:16px;margin-top:16px;">
                @foreach($clientes as $cliente)
                <div class="cliente-item" data-search="{{ strtolower($cliente->nombre . ' ' . $cliente->apellido . ' ' . $cliente->email) }}" style="padding:10px;border-bottom:1px solid var(--border-color);">
                    <label style="display:flex;align-items:center;gap:12px;width:100%">
                        <input class="cliente-checkbox" type="checkbox" name="clientes[]" value="{{ $cliente->id }}" id="cliente{{ $cliente->id }}" {{ in_array($cliente->id, $clientesAsignados) ? 'checked' : '' }}>
                                <div style="flex:1;display:flex;justify-content:space-between;align-items:center;gap:12px;">
                            <div>
                                <strong>{{ $cliente->nombre }} {{ $cliente->apellido }}</strong>
                                <div class="text-muted">{{ $cliente->email }}</div>
                                @if($cliente->empresa)
                                <div class="text-muted">{{ $cliente->empresa }}</div>
                                @endif
                            </div>
                            <div>
                                <span class="role-badge">{{ $cliente->rol() }}</span>
                            </div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>

                    <div class="form-actions" style="margin-top:16px;">
                <div style="flex:1;">
                    <div class="form-help-text">Seleccionados: <strong id="countSelected">{{ count($clientesAsignados) }}</strong></div>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn-primary-modern btn-save">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Guardar Asignaciones
                    </button>
                    <a href="{{ route('admin.asignacion-proyectos.index') }}" class="btn-secondary-modern">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('css')
<style>
:root { --primary-color: #BC6935; --border-color: #e5e7eb; }
.modern-main-content { margin-left: 280px; padding: 100px 32px 32px; min-height:100vh; background:#f5f5f5; }
.content-header { margin-bottom: 24px; }
.page-title { font-size: 28px; font-weight:700; }
.page-subtitle { color:#6b6b6b; }
.form-section-card { background:#fff;border:1px solid var(--border-color);border-radius:12px;padding:24px; }
.form-group-modern { margin-bottom:16px }
.form-label { display:block;font-size:12px;color:#6b6b6b;margin-bottom:8px;text-transform:uppercase }
.form-input-modern { width:100%; padding:10px 12px;border:1px solid var(--border-color);border-radius:8px }
.btn-secondary-modern { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; background:transparent; border:1px solid var(--border-color); border-radius:8px; color:#6b6b6b; text-decoration:none }
.btn-primary-modern { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; background:var(--primary-color); color:#fff; border-radius:8px; text-decoration:none }
.btn-save { padding:8px 12px; font-size:14px }
.role-badge { display:inline-block; max-width:140px; padding:6px 10px; background:rgba(188,105,53,0.08); color:var(--primary-color); border-radius:8px; font-weight:600; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
.form-actions { display:flex; align-items:center; }
.text-muted { color:#6b6b6b; font-size:13px }
@media (max-width:768px){ .modern-main-content { margin-left:0;padding:90px 16px 16px } }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('searchCliente').addEventListener('input', function(e) {
    const search = e.target.value.toLowerCase();
    document.querySelectorAll('.cliente-item').forEach(item => {
        const searchData = item.getAttribute('data-search');
        item.style.display = searchData.includes(search) ? 'block' : 'none';
    });
    updateCount();
});

function selectAll() {
    document.querySelectorAll('.cliente-item').forEach(item => { if (item.style.display !== 'none') item.querySelector('.cliente-checkbox').checked = true; });
    updateCount();
}

function deselectAll() {
    document.querySelectorAll('.cliente-checkbox').forEach(checkbox => { checkbox.checked = false; });
    updateCount();
}

function updateCount() {
    const count = document.querySelectorAll('.cliente-checkbox:checked').length;
    document.getElementById('countSelected').textContent = count;
}

document.querySelectorAll('.cliente-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateCount);
});
</script>
@endpush