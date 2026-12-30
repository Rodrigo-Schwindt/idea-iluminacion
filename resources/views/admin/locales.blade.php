@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Lugares</h1>
    <p class="page-subtitle">Administra los puntos de venta y su ubicación en el mapa</p>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Listado de locales ({{ $locales->count() }})</h3>
      <button type="button" class="btn-primary-modern crear-local" data-modal="modalLocal">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear local
      </button>
    </div>

    <div class="table-wrapper">
      <table id="tableLocales" class="modern-table">
        <thead>
          <tr>
            <th>País</th>
            <th>Provincia</th>
            <th>Ciudad</th>
            <th>CP</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Latitud</th>
            <th>Longitud</th>
            <th>Teléfono</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($locales as $l)
          <tr>
            <td>{{ $l->pais }}</td>
            <td>{{ $l->provincia }}</td>
            <td>{{ $l->ciudad }}</td>
            <td>{{ $l->codigo_postal }}</td>
            <td><strong>{{ $l->nombre }}</strong></td>
            <td>{{ $l->direccion }}</td>
            <td>{{ $l->latitud }}</td>
            <td>{{ $l->longitud }}</td>
            <td>{{ $l->telefono }}</td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-local" data-content="{{ json_encode($l) }}" data-modal="modalLocal"
                  title="Editar">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <a href="{{ route('admin.lugares.delete', ['id'=>$l]) }}" class="btn-action-delete"
                  onclick="return confirm('¿Eliminar este local?')" title="Eliminar">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                  </svg>
                </a>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Vista previa de locales</h3>
      <p class="text-muted-small">Así se visualizan los locales en el mapa público de "Dónde comprar".</p>
    </div>

    <div class="donde-map-layout preview-map-layout">
      <aside class="donde-list" id="preview-locales-list">
        @forelse($locales as $l)
          <div class="donde-local-card" data-id="{{ $l->id }}">
            <p class="donde-local-card__name">{{ $l->nombre }}</p>
            @if($l->direccion)
              <p class="donde-local-card__address">{{ $l->direccion }}</p>
            @endif
            <p class="donde-local-card__meta">
              {{ collect([$l->ciudad, $l->codigo_postal ? "({$l->codigo_postal})" : null, $l->provincia])->filter()->implode(' ') }}
            </p>
            @if($l->telefono)
              <p class="donde-local-card__phone">Tel: {{ $l->telefono }}</p>
            @endif
            @if($l->insta || $l->web)
              <div class="donde-local-card__links">
                @if($l->insta)
                  <a class="donde-local-card__link" href="https://www.instagram.com/{{ ltrim($l->insta, '@') }}" target="_blank" onclick="event.stopPropagation()">Instagram</a>
                @endif
                @if($l->web)
                  <a class="donde-local-card__link" href="{{ $l->web }}" target="_blank" onclick="event.stopPropagation()">Web</a>
                @endif
              </div>
            @endif
          </div>
        @empty
          <p class="donde-list-empty">Todavía no hay locales cargados.</p>
        @endforelse
      </aside>
      <div class="donde-map-wrap preview-map-wrapper">
        <div id="preview-map"></div>
      </div>
    </div>
  </div>

  <div class="custom-modal-overlay" id="modalLocal">
    <div class="custom-modal-dialog">
      <form action="{{ route('admin.lugares.store') }}" id="formLocal" method="post" class="modal-content-modern">
        <div class="modal-header-modern">
          <h5 class="modal-title-modern" id="modalLocalLabel">Crear local</h5>
          <button type="button" class="modal-close close-modal" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body-modern">
          @csrf
          <input type="hidden" name="id" id="idLocal" value="">

          <div class="form-grid">
            <div class="form-group-modern">
              <label class="form-label">País</label>
              <input type="text" class="form-input-modern" id="pais" name="pais">
            </div>
            <div class="form-group-modern">
              <label class="form-label">Provincia</label>
              <input type="text" class="form-input-modern" id="provincia" name="provincia">
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group-modern">
              <label class="form-label">Ciudad</label>
              <input type="text" class="form-input-modern" id="ciudad" name="ciudad">
            </div>
            <div class="form-group-modern">
              <label class="form-label">Código Postal</label>
              <input type="text" class="form-input-modern" id="codigo_postal" name="codigo_postal">
            </div>
          </div>

          <div class="form-group-modern">
            <label class="form-label">Nombre del local</label>
            <input type="text" class="form-input-modern" id="nombre" name="nombre">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Dirección</label>
            <input type="text" class="form-input-modern" id="direccion" name="direccion">
          </div>

          <div class="form-grid">
            <div class="form-group-modern">
              <label class="form-label">Latitud</label>
              <input type="text" class="form-input-modern" id="latitud" name="latitud">
            </div>
            <div class="form-group-modern">
              <label class="form-label">Longitud</label>
              <input type="text" class="form-input-modern" id="longitud" name="longitud">
            </div>
          </div>

          <div class="form-group-modern">
            <label class="form-label">Teléfono</label>
            <input type="text" class="form-input-modern" id="telefono" name="telefono">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Email</label>
            <input type="email" class="form-input-modern" id="mail" name="mail">
          </div>

          <div class="form-grid">
            <div class="form-group-modern">
              <label class="form-label">Instagram</label>
              <input type="text" class="form-input-modern" id="insta" name="insta">
            </div>
            <div class="form-group-modern">
              <label class="form-label">Web</label>
              <input type="text" class="form-input-modern" id="web" name="web">
            </div>
          </div>

        </div>
        <div class="modal-footer-modern">
          <button type="button" class="btn-secondary-modern close-modal">Cerrar</button>
          <button type="submit" class="btn-primary-modern">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
              <polyline points="17 21 17 13 7 13 7 21"></polyline>
              <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
            Guardar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  .mapa-claro { filter: grayscale(1) brightness(1.06) contrast(0.92); }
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
body { background: var(--bg-light); }
.modern-main-content { margin-left: 280px; padding: 100px 32px 32px; min-height: 100vh; background: var(--bg-light); }
.content-header { margin-bottom: 32px; }
.page-title { font-size: 32px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; letter-spacing: -0.5px; }
.page-subtitle { font-size: 15px; color: var(--text-secondary); margin: 0; }
.table-card { background: var(--surface-light); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
.table-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); gap: 16px; }
.table-title { font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0; }
.text-muted-small { font-size: 13px; color: var(--text-muted); margin: 0; }
.table-wrapper { overflow-x: auto; }
.modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.modern-table thead th { background: var(--bg-light); color: var(--text-secondary); font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 16px; border-bottom: 2px solid var(--border-color); text-align: left; }
.modern-table tbody td { padding: 16px; border-bottom: 1px solid var(--border-color); color: var(--text-primary); font-size: 14px; vertical-align: middle; }
.modern-table tbody tr:hover { background: rgba(0, 0, 0, 0.02); }
.btn-primary-modern { display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: var(--primary-color); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(188, 105, 53, 0.2); }
.btn-primary-modern:hover { background: var(--primary-hover); box-shadow: 0 4px 12px rgba(188, 105, 53, 0.3); transform: translateY(-1px); }
.btn-secondary-modern { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: var(--surface-light); color: var(--text-secondary); border: 1px solid var(--border-color); border-radius: 10px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease; }
.btn-secondary-modern:hover { background: var(--bg-light); color: var(--text-primary); border-color: var(--text-muted); }
.btn-icon { width: 18px; height: 18px; stroke-width: 2; }
.action-buttons { display: flex; gap: 8px; }
.btn-action-edit, .btn-action-delete { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid var(--border-color); background: var(--surface-light); cursor: pointer; transition: all 0.3s ease; text-decoration: none; }
.btn-action-edit svg, .btn-action-delete svg { width: 18px; height: 18px; stroke-width: 2; }
.btn-action-edit { color: var(--primary-color); }
.btn-action-edit:hover { background: rgba(188, 105, 53, 0.1); border-color: var(--primary-color); }
.btn-action-delete { color: #ef4444; }
.btn-action-delete:hover { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; }
.form-group-modern { margin-bottom: 20px; }
.form-label { display: block; font-size: 12px; font-weight: 500; color: var(--text-secondary); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
.form-input-modern { width: 100%; padding: 10px 14px; background: var(--surface-light); border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; color: var(--text-primary); transition: all 0.3s ease; }
.form-input-modern:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1); }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
.custom-modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center; opacity: 0; transition: opacity 0.3s ease; }
.custom-modal-overlay.active { display: flex; opacity: 1; }
.custom-modal-dialog { width: 100%; max-width: 700px; max-height: 90vh; overflow-y: auto; margin: 20px; transform: translateY(-20px); transition: transform 0.3s ease; }
.custom-modal-overlay.active .custom-modal-dialog { transform: translateY(0); }
.modal-content-modern { background: var(--surface-light); border: none; border-radius: 12px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); }
.modal-header-modern { padding: 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; }
.modal-title-modern { font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0; }
.modal-close { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: none; background: transparent; border-radius: 6px; cursor: pointer; transition: all 0.3s ease; color: var(--text-muted); }
.modal-close svg { width: 20px; height: 20px; stroke-width: 2; }
.modal-close:hover { background: var(--bg-light); color: var(--text-primary); }
.modal-body-modern { padding: 24px; }
.modal-footer-modern { padding: 20px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; }
.donde-map-layout { display: grid; grid-template-columns: 320px 1fr; gap: 20px; align-items: flex-start; }
.donde-list { max-height: 500px; overflow-y: auto; overflow-x: hidden; display: flex; flex-direction: column; gap: 10px; padding-right: 8px; box-sizing: border-box; }
.donde-list::-webkit-scrollbar { width: 5px; }
.donde-list::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 99px; }
.donde-list::-webkit-scrollbar-thumb { background: var(--primary-color); border-radius: 99px; }
.donde-list::-webkit-scrollbar-thumb:hover { background: var(--primary-hover); }
.donde-map-wrap #preview-map { height: 500px; }
.donde-local-card { padding: 14px 16px; border-radius: 10px; border: 1px solid var(--border-color); background: #fff; cursor: pointer; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; box-sizing: border-box; width: 100%; flex-shrink: 0; }
.donde-local-card:hover { border-color: var(--primary-color); box-shadow: 0 2px 8px rgba(188, 105, 53, 0.12); }
.donde-local-card.active { border-color: var(--primary-color); background: #fef7f2; }
.donde-local-card__name { font-size: 15px; font-weight: 600; color: var(--text-primary); margin: 0 0 4px 0; }
.donde-local-card__address { font-size: 13px; color: var(--text-secondary); margin: 0 0 2px 0; }
.donde-local-card__meta { font-size: 12px; color: var(--text-muted); margin: 0 0 4px 0; }
.donde-local-card__phone { font-size: 12px; color: var(--text-secondary); margin: 0 0 2px 0; }
.donde-local-card__links { display: flex; gap: 10px; margin-top: 6px; }
.donde-local-card__link { font-size: 12px; color: var(--primary-color); text-decoration: underline; text-decoration-color: var(--primary-color); }
.donde-list-empty { font-size: 13px; color: var(--text-muted); margin: 0; }
#preview-map { width: 100%; border-radius: 8px; border: 1px solid var(--border-color); }
.leaflet-popup-content { min-width: 200px; }
.custom-marker { transition: transform 0.3s; }
@media (max-width: 1024px) { .modern-main-content { margin-left: 0; padding: 90px 16px 16px; } }
@media (max-width: 900px) { .donde-map-layout { grid-template-columns: 1fr; } .donde-list { flex-direction: row; flex-wrap: nowrap; max-height: none; overflow-x: auto; overflow-y: hidden; padding-right: 0; padding-bottom: 8px; gap: 12px; scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; } .donde-list::-webkit-scrollbar { height: 5px; width: auto; } .donde-local-card { width: 100%; min-width: 0; max-width: none; scroll-snap-align: start; scroll-snap-stop: always; } .donde-map-wrap #preview-map { height: 380px; } }
@media (max-width: 576px) { .donde-map-wrap #preview-map { height: 300px; } }
@media (max-width: 768px) { .table-card { padding: 16px; } .table-header { flex-direction: column; align-items: flex-start; } .btn-primary-modern { width: 100%; justify-content: center; } .form-grid { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('active'));
    document.body.style.overflow = 'hidden';
}

function closeModal(el) {
    const modal = el.closest('.custom-modal-overlay');
    if (!modal) return;
    modal.classList.remove('active');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
    document.body.style.overflow = '';
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('custom-modal-overlay')) {
        closeModal(e.target);
    }
    const closeBtn = e.target.closest('.close-modal');
    if (closeBtn) {
        closeModal(closeBtn);
    }
});

$(document).ready(function () {
    $('#tableLocales').DataTable({
        language: {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sSearch": "Buscar:",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            }
        },
        pageLength: 25
    });

    $('.crear-local').on('click', function () {
        const form = document.getElementById('formLocal');
        form.reset();
        document.getElementById('idLocal').value = '';
        document.getElementById('modalLocalLabel').textContent = 'Crear local';
        openModal('modalLocal');
    });

    $(document).on('click', '.editar-local', function () {
        const data = $(this).data('content');
        if (!data) return;

        $('#idLocal').val(data.id || '');
        $('#pais').val(data.pais || '');
        $('#provincia').val(data.provincia || '');
        $('#ciudad').val(data.ciudad || '');
        $('#codigo_postal').val(data.codigo_postal || '');
        $('#nombre').val(data.nombre || '');
        $('#direccion').val(data.direccion || '');
        $('#latitud').val(data.latitud || '');
        $('#longitud').val(data.longitud || '');
        $('#telefono').val(data.telefono || '');
        $('#mail').val(data.mail || '');
        $('#insta').val(data.insta || '');
        $('#web').val(data.web || '');

        $('#modalLocalLabel').text('Editar local');
        openModal('modalLocal');
    });

    initPreviewMap();
});

function initPreviewMap() {
    const locales = @json($locales);
    const defaultCenter = [-34.603722, -58.381592];
    const map = L.map('preview-map').setView(defaultCenter, 5);
    const localMarkerMap = new Map();

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
        className: 'mapa-claro',
        maxZoom: 19
    }).addTo(map);

    const escapeHtml = value => String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    const cleanInstagram = value => String(value || '').replace('@', '');
    const createIcon = () => L.divIcon({
        html: '<div style="background-color:#BC6935; width:18px; height:18px; border-radius:50%; border:2px solid white; box-shadow:0 0 5px rgba(0,0,0,0.3);"></div>',
        className: 'custom-marker',
        iconSize: [18, 18],
        iconAnchor: [9, 9]
    });

    const activateCard = localId => {
        document.querySelectorAll('#preview-locales-list .donde-local-card').forEach(card => {
            const isActive = card.dataset.id === String(localId);
            card.classList.toggle('active', isActive);

            if (isActive) {
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
            }
        });
    };

    const markers = [];
    locales.forEach(local => {
        if (local.latitud && local.longitud) {
            const marker = L.marker([local.latitud, local.longitud], { icon: createIcon() }).addTo(map)
            .bindPopup(`
                <div style="padding: 5px; min-width: 200px;">
                    <h6 style="margin-bottom: 5px; color: #BC6935;"><strong>${escapeHtml(local.nombre)}</strong></h6>
                    <p style="margin: 0 0 8px 0; font-size: 13px; color: #555;">${escapeHtml(local.direccion)}</p>
                    <div style="border-top: 1px solid #eee; padding-top: 8px;">
                        ${local.telefono ? `<p style="margin: 0 0 4px 0; font-size: 13px; color: #333;">${escapeHtml(local.telefono)}</p>` : ''}
                        ${local.insta ? `<a href="https://www.instagram.com/${encodeURIComponent(cleanInstagram(local.insta))}" target="_blank" style="display: block; margin-bottom: 4px; font-size: 13px; color: #333; text-decoration: underline; text-decoration-color: #BC6935;">Instagram</a>` : ''}
                        ${local.web ? `<a href="${escapeHtml(local.web)}" target="_blank" style="display: block; font-size: 13px; color: #333; text-decoration: underline; text-decoration-color: #BC6935;">Sitio Web</a>` : ''}
                    </div>
                </div>
            `);

            marker.on('click', () => activateCard(local.id));
            markers.push(marker);
            localMarkerMap.set(String(local.id), marker);
        }
    });

    if (markers.length > 0) {
        const group = L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }

    document.querySelectorAll('#preview-locales-list .donde-local-card').forEach(card => {
        card.addEventListener('click', () => {
            activateCard(card.dataset.id);

            const marker = localMarkerMap.get(card.dataset.id);
            if (marker) {
                map.setView(marker.getLatLng(), 14);
                marker.openPopup();
            }
        });
    });

    L.control.scale().addTo(map);
}
</script>
@endpush
