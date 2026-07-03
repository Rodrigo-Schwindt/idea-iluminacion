@extends('layouts.app')
@section('content')
<div class="modern-main-content">
    <div class="form-section-card">
        <div class="card-header-section">
            <h3 class="section-title">Contenido del Carrito</h3>
        </div>

        <form action="{{ route('carrito-content.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-900 mb-2">Descripción 1</label>
                    <textarea name="description"
                              id="summernote1"
                              rows="3"
                              placeholder="Primera descripción del carrito"
                              class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('description', $carritoContent->description ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-900 mb-2">Descripción 2</label>
                    <textarea name="description2"
                              id="summernote2"
                              rows="3"
                              placeholder="Segunda descripción del carrito"
                              class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('description2', $carritoContent->description2 ?? '') }}</textarea>
                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-primary-modern">
                                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                            <polyline points="7 3 7 8 15 8"></polyline>
                                        </svg>
                                        Guardar Descripciones
                                    </button>
                                </div>
            </div>
        </form>
    </div>

    <div id="alertContainer"></div>
    
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAlert('{{ session('success') }}', 'success');
        });
    </script>
    @endif

    <div class="table-card">
        <div class="table-header">
            <h3 class="table-title">Formas de Entrega</h3>
            <button type="button" onclick="openEntregaModal()" class="btn-primary-modern">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Agregar Entrega
            </button>
        </div>

        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Título</th>
                        <th>Costo</th>
                        <th>Visible</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carritoContent->entregas ?? [] as $entrega)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium bg-slate-100 text-slate-700 rounded">
                                {{ $entrega->orden }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $entrega->title }}</div>
                        </td>
                        <td>
                            <div class="text-slate-700">
                                @if($entrega->costo !== null && $entrega->costo !== '')
                                    {{ '$' . number_format((float)$entrega->costo, 2, ',', '.') }}
                                @else
                                    -
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($entrega->visible)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    Visible
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                    Oculto
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick='editEntrega(@json($entrega))'
                                        class="btn-action-edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <button type="button"
                                        class="delete-entrega-btn btn-action-delete"
                                        data-id="{{ $entrega->id }}">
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
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            No hay formas de entrega registradas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-card" style="margin-top:24px;">
        <div class="table-header">
            <h3 class="table-title">Formas de Pago</h3>
            <button type="button" onclick="openFormaPagoModal()" class="btn-primary-modern">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Agregar Forma de Pago
            </button>
        </div>

        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Valor</th>
                        <th>Visible</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carritoContent->formasPago ?? [] as $formaPago)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium bg-slate-100 text-slate-700 rounded">
                                {{ $formaPago->orden }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $formaPago->title }}</div>
                        </td>
                        <td>
                            <div class="text-slate-700">{!! Str::limit($formaPago->desc, 50) !!}</div>
                        </td>
                        <td>
                            <div class="text-slate-700">
                                @if(isset($formaPago->valor) && $formaPago->valor !== null && $formaPago->valor !== '')
                                    {{ number_format((float)$formaPago->valor, 2, ',', '.') }}%
                                @else
                                    -
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($formaPago->visible)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    Visible
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                    Oculto
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick='editFormaPago(@json($formaPago))'
                                        class="btn-action-edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <button type="button"
                                        class="delete-forma-pago-btn btn-action-delete"
                                        data-id="{{ $formaPago->id }}">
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
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            No hay formas de pago registradas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="entregaModal" class="hidden fixed inset-0 bg-black bg-opacity-20 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-xl font-semibold text-slate-900 mb-4" id="entregaModalTitle">Agregar Forma de Entrega</h3>
        
        <form id="entregaForm">
            <input type="hidden" id="entrega_id" name="entrega_id">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Título <span class="text-red-500">*</span></label>
                    <input type="text" 
                           id="entrega_title" 
                           name="title" 
                           required
                           class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Costo <span class="text-red-500">*</span></label>
                    <div style="display:flex;align-items:center;gap:8px">
                      <span style="display:inline-flex;align-items:center;padding:8px 10px;background:#f3f3f3;border:1px solid #e5e7eb;border-radius:6px">$</span>
                      <input type="number" 
                             step="0.01"
                             id="entrega_costo" 
                             name="costo" 
                             required
                             class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Orden</label>
                    <input type="number" 
                           id="entrega_orden" 
                           name="orden" 
                           value="0"
                           class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" 
                           id="entrega_visible" 
                           name="visible" 
                           value="1"
                           checked
                           class="rounded border-slate-300">
                    <label for="entrega_visible" class="text-sm font-medium text-slate-700">Visible</label>
                </div>
            </div>

            <div class="flex gap-2 mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition cursor-pointer">
                    Guardar
                </button>
                <button type="button" 
                        onclick="closeEntregaModal()"
                        class="px-6 py-2 bg-slate-200 text-slate-700 rounded-md hover:bg-slate-300 transition cursor-pointer">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<div id="formaPagoModal" class="hidden fixed inset-0 bg-black bg-opacity-20 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-xl font-semibold text-slate-900 mb-4" id="formaPagoModalTitle">Agregar Forma de Pago</h3>
        
        <form id="formaPagoForm">
            <input type="hidden" id="forma_pago_id" name="forma_pago_id">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Título <span class="text-red-500">*</span></label>
                    <input type="text" 
                           id="forma_pago_title" 
                           name="title" 
                           required
                           class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Descripción</label>
                    <textarea id="forma_pago_desc" 
                              name="desc" 
                              rows="3"
                              class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Valor (%)</label>
                    <div style="display:flex;align-items:center;gap:8px">
                      <input type="number" step="0.01" id="forma_pago_valor" name="valor" class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                      <span style="padding-left:6px;color:#6b6b6b">%</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Orden</label>
                    <input type="number" 
                           id="forma_pago_orden" 
                           name="orden" 
                           value="0"
                           class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" 
                           id="forma_pago_visible" 
                           name="visible" 
                           value="1"
                           checked
                           class="rounded border-slate-300">
                    <label for="forma_pago_visible" class="text-sm font-medium text-slate-700">Visible</label>
                </div>
            </div>

            <div class="flex gap-2 mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition cursor-pointer">
                    Guardar
                </button>
                <button type="button" 
                        onclick="closeFormaPagoModal()"
                        class="px-6 py-2 bg-slate-200 text-slate-700 rounded-md hover:bg-slate-300 transition cursor-pointer">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.animate-fadeIn { animation: fadeIn .35s ease; }
</style>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<style>
/* Minimal academia-like styles for this view */
:root { --primary-color: #BC6935; --border-color: #e5e7eb; --bg-light:#f5f5f5; }
.modern-main-content { margin-left:280px; padding:100px 32px 32px; min-height:100vh; background:var(--bg-light); }
.form-section-card { background:#fff;border:1px solid var(--border-color);border-radius:12px;padding:24px;margin-bottom:24px }
.card-header-section { margin-bottom:16px }
.section-title { font-size:18px;font-weight:600 }
.table-card { background:#fff;border:1px solid var(--border-color);border-radius:12px;padding:24px;margin-bottom:24px }
.table-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:16px }
.table-title { font-size:18px;font-weight:600 }
.table-wrapper { overflow-x:auto }
.modern-table { width:100%; border-collapse:separate }
.modern-table thead th { background:#f5f5f5;color:#6b6b6b;font-size:12px;padding:12px;text-align:left;border-bottom:2px solid var(--border-color) }
.modern-table tbody td { padding:12px;border-bottom:1px solid var(--border-color);vertical-align:middle }
.btn-primary-modern { display:inline-flex;align-items:center;gap:8px;padding:8px 12px;background:var(--primary-color);color:#fff;border-radius:8px;text-decoration:none;border:none }
.btn-icon{ width:18px;height:18px }
.form-actions{ display:flex;justify-content:flex-end }
.btn-action-edit, .btn-action-delete { width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid var(--border-color); background:#fff; cursor:pointer; }
.btn-action-edit svg, .btn-action-delete svg { width:18px; height:18px; stroke-width:2 }
.btn-action-edit { color:var(--primary-color) }
.btn-action-edit:hover { background:rgba(188,105,53,0.1); border-color:var(--primary-color) }
.btn-action-delete { color:#ef4444 }
.btn-action-delete:hover { background:rgba(239,68,68,0.1); border-color:#ef4444 }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote1').summernote({ height: 150 });
    $('#summernote2').summernote({ height: 150 });
});

document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-entrega-btn')) {
            const btn = e.target.closest('.delete-entrega-btn');
            const id = btn.dataset.id;

            if (confirm('¿Estás seguro de eliminar esta forma de entrega?')) {
                fetch(`/admin/carrito-content/entregas/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error al eliminar', 'error');
                });
            }
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-forma-pago-btn')) {
            const btn = e.target.closest('.delete-forma-pago-btn');
            const id = btn.dataset.id;

            if (confirm('¿Estás seguro de eliminar esta forma de pago?')) {
                fetch(`/admin/carrito-content/formas-pago/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error al eliminar', 'error');
                });
            }
        }
    });

    document.getElementById('entregaForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const entregaId = document.getElementById('entrega_id').value;
        const url = entregaId 
            ? `/admin/carrito-content/entregas/${entregaId}`
            : '/admin/carrito-content/entregas';
        const method = entregaId ? 'PUT' : 'POST';

        const formData = {
            title: document.getElementById('entrega_title').value,
            costo: document.getElementById('entrega_costo').value,
            orden: document.getElementById('entrega_orden').value,
            visible: document.getElementById('entrega_visible').checked ? 1 : 0
        };

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => {
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            return response.json();
        })
        .then(data => {
            console.log('Response:', data);
            if (data.success || data.message) {
                showAlert(data.message || 'Guardado correctamente', 'success');
                closeEntregaModal();
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.error || 'Error desconocido', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error al guardar: ' + error.message, 'error');
        });
    });

    document.getElementById('formaPagoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formaPagoId = document.getElementById('forma_pago_id').value;
        const url = formaPagoId 
            ? `/admin/carrito-content/formas-pago/${formaPagoId}`
            : '/admin/carrito-content/formas-pago';
        const method = formaPagoId ? 'PUT' : 'POST';

        const formData = {
            title: document.getElementById('forma_pago_title').value,
            desc: document.getElementById('forma_pago_desc').value,
            valor: document.getElementById('forma_pago_valor').value,
            orden: document.getElementById('forma_pago_orden').value,
            visible: document.getElementById('forma_pago_visible').checked ? 1 : 0
        };

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => {
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            return response.json();
        })
        .then(data => {
            console.log('Response:', data);
            if (data.success || data.message) {
                showAlert(data.message || 'Guardado correctamente', 'success');
                closeFormaPagoModal();
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.error || 'Error desconocido', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error al guardar: ' + error.message, 'error');
        });
    });
});

function openEntregaModal() {
    document.getElementById('entrega_id').value = '';
    document.getElementById('entrega_title').value = '';
    document.getElementById('entrega_costo').value = '';
    document.getElementById('entrega_orden').value = '0';
    document.getElementById('entrega_visible').checked = true;
    document.getElementById('entregaModalTitle').textContent = 'Agregar Forma de Entrega';
    document.getElementById('entregaModal').classList.remove('hidden');
}

function closeEntregaModal() {
    document.getElementById('entregaModal').classList.add('hidden');
}

function editEntrega(entrega) {
    document.getElementById('entrega_id').value = entrega.id;
    document.getElementById('entrega_title').value = entrega.title;
    document.getElementById('entrega_costo').value = entrega.costo;
    document.getElementById('entrega_orden').value = entrega.orden;
    document.getElementById('entrega_visible').checked = entrega.visible;
    document.getElementById('entregaModalTitle').textContent = 'Editar Forma de Entrega';
    document.getElementById('entregaModal').classList.remove('hidden');
}

function openFormaPagoModal() {
    document.getElementById('forma_pago_id').value = '';
    document.getElementById('forma_pago_title').value = '';
    document.getElementById('forma_pago_desc').value = '';
    document.getElementById('forma_pago_valor').value = '';
    document.getElementById('forma_pago_orden').value = '0';
    document.getElementById('forma_pago_visible').checked = true;
    document.getElementById('formaPagoModalTitle').textContent = 'Agregar Forma de Pago';
    document.getElementById('formaPagoModal').classList.remove('hidden');
}

function closeFormaPagoModal() {
    document.getElementById('formaPagoModal').classList.add('hidden');
}

function editFormaPago(formaPago) {
    document.getElementById('forma_pago_id').value = formaPago.id;
    document.getElementById('forma_pago_title').value = formaPago.title;
    document.getElementById('forma_pago_desc').value = formaPago.desc || '';
    document.getElementById('forma_pago_valor').value = formaPago.valor ?? '';
    document.getElementById('forma_pago_orden').value = formaPago.orden;
    document.getElementById('forma_pago_visible').checked = formaPago.visible;
    document.getElementById('formaPagoModalTitle').textContent = 'Editar Forma de Pago';
    document.getElementById('formaPagoModal').classList.remove('hidden');
}

function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alertContainer');
    const bgColor = type === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700';
    
    alertContainer.innerHTML = `
        <div class="px-4 py-3 rounded-md ${bgColor} border text-sm">
            ${message}
        </div>
    `;

    setTimeout(() => {
        alertContainer.innerHTML = '';
    }, 4000);
}
</script>
@endpush