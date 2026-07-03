@extends('layouts.app')

@section('content')
<div class="modern-main-content  pl-40">

  <div class="content-header mb-2" style="display: flex; justify-content: space-between; align-items: center;">
    <h2 class="page-title">Clientes</h2>
    <a href="{{ route('admin.cliente.export') }}" class="btn-primary-modern">
      <i class="fas fa-file-excel"></i> Exportar Excel
    </a>
  </div>

  <div class="table-card">
    <table id="table" class="modern-table">
      <thead>
        <tr>
          <th>Cliente</th>
          <th>Correo</th>
          <th>Teléfono</th>
          <th>Empresa</th>
          <th>Rol</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($clientes as $c)
        <tr>
          <td>{{ $c->nombre }} {{ $c->apellido }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->telefono }}</td>
          <td>{{ $c->empresa }}</td>
          <td>{{ $c->rol() }}</td>
          <td>
            <span class="status-badge {{ $c->status ? 'active' : 'inactive' }}">
              {{ $c->status ? 'Activo' : 'Inactivo' }}
            </span>
          </td>
          <td class="actions-cell">
            <button type="button"
              class="btn-icon ver-content"
              data-content="{{$c}}"
              title="Ver">
              <i class="fas fa-eye"></i>
            </button>
            <button type="button"
              class="btn-icon editar-content"
              data-content="{{$c}}"
              title="Editar">
              <i class="fas fa-pencil-alt"></i>
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

</div>

<div id="modalVer" class="modern-modal">
  <div class="modal-overlay"></div>
  <div class="modal-container fade-in client-view-modal">
    <div class="modal-header-modern">
      <div class="client-view-header">
        <div class="client-avatar" id="verAvatar"></div>
        <div>
          <div class="modal-title-label">Vista del cliente</div>
          <div class="modal-title" id="verModalLabel"></div>
          <div class="client-badge-row">
            <span class="client-pill" id="verEstadoPill"></span>
            <span class="client-pill" id="verNewsletterPill"></span>
          </div>
        </div>
      </div>
      <button type="button" class="modal-close" id="closeVerModal">×</button>
    </div>
    <div class="modal-body-modern">
      <div class="detail-grid">
        <div class="detail-item">
          <span class="detail-label">Nombre</span>
          <span class="detail-value" id="verNombre"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Apellido</span>
          <span class="detail-value" id="verApellido"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Email</span>
          <a class="detail-value detail-link" id="verEmail" href="#"></a>
        </div>
        <div class="detail-item">
          <span class="detail-label">Teléfono</span>
          <span class="detail-value" id="verTelefono"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Dirección</span>
          <span class="detail-value" id="verDireccion"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Código Postal</span>
          <span class="detail-value" id="verCodigoPostal"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Empresa</span>
          <span class="detail-value" id="verEmpresa"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Usuario</span>
          <span class="detail-value" id="verUsuario"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Rol</span>
          <span class="detail-value" id="verRol"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Estado</span>
          <span class="detail-value" id="verEstado"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Newsletter</span>
          <span class="detail-value" id="verNewsletter"></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Registrado</span>
          <span class="detail-value" id="verCreado"></span>
        </div>
      </div>
    </div>
    <div class="modal-footer-modern">
      <button type="button" class="btn-secondary-modern" id="cancelVerModal">Cerrar</button>
    </div>
  </div>
</div>

<div id="modalContent" class="modern-modal">
  <div class="modal-overlay"></div>
  <div class="modal-container fade-in" style="width: 520px;">
    <form action="{{ route('admin.cliente.store') }}" method="post">
      @csrf

      <div class="modal-header-modern">
        <div>
          <div class="modal-title-label">Editar Cliente</div>
          <div class="modal-title" id="modalContentLabel"></div>
        </div>
        <button type="button" class="modal-close" id="closeModal">×</button>
      </div>

      <div class="modal-body-modern">
        <input type="hidden" name="id" id="idContent">

        <div class="form-row">
          <div class="form-group-modern">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" id="edit_nombre" class="modern-input">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" id="edit_apellido" class="modern-input">
          </div>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="edit_email" class="modern-input">
        </div>

        <div class="form-row">
          <div class="form-group-modern">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="edit_telefono" class="modern-input">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Código Postal</label>
            <input type="text" name="codigo_postal" id="edit_codigo_postal" class="modern-input">
          </div>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Dirección</label>
          <input type="text" name="direccion" id="edit_direccion" class="modern-input">
        </div>

        <div class="form-row">
          <div class="form-group-modern">
            <label class="form-label">Empresa</label>
            <input type="text" name="empresa" id="edit_empresa" class="modern-input">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" id="edit_usuario" class="modern-input">
          </div>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Nueva Contraseña <small style="color:#9ca3af;">(dejar vacío para no cambiar)</small></label>
          <input type="password" name="contrasena" id="edit_contrasena" class="modern-input" autocomplete="new-password">
        </div>

        <div class="form-row">
          <div class="form-group-modern">
            <label class="form-label">Rol</label>
            <select name="rol_id" id="rol_id" class="modern-select">
              <option selected disabled>Seleccionar</option>
              <option value="1">Arquitecto/a</option>
              <option value="2">Diseñador de Interiores</option>
              <option value="3">Lighting Designer</option>
              <option value="4">Paisajista</option>
              <option value="5">Comercializador</option>
            </select>
          </div>
          <div class="form-group-modern">
            <label class="form-label">Estado</label>
            <select name="status" id="status" class="modern-select">
              <option selected disabled>Seleccionar</option>
              <option value="1">Activo</option>
              <option value="0">Inactivo</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer-modern">
        <button type="button" class="btn-secondary-modern" id="cancelModal">Cerrar</button>
        <button type="submit" class="btn-primary-modern">Guardar</button>
      </div>
    </form>
  </div>
</div>
@endsection


@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />

<style>
.modern-main-content {
  padding: 100px 32px 32px;
  background: #f5f5f5;
  min-height: 100vh;
}

.page-title {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 0;
}

.table-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  border: 1px solid #e5e7eb;
}

.modern-table {
  width: 100%;
  border-collapse: collapse;
}

.modern-table th {
  text-align: left;
  font-size: 12px;
  text-transform: uppercase;
  color: #6b7280;
  padding: 14px;
  border-bottom: 1px solid #e5e7eb;
}

.modern-table td {
  padding: 14px;
  border-bottom: 1px solid #f1f1f1;
}

.status-badge {
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
}

.status-badge.active {
  background: #dcfce7;
  color: #166534;
}

.status-badge.inactive {
  background: #fee2e2;
  color: #991b1b;
}

.actions-cell {
  display: flex;
  gap: 8px;
  align-items: center;
}

.btn-icon {
  background: #f3f4f6;
  border: 1px solid #e5e7eb;
  color: #374151;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}

.btn-icon:hover {
  background: #BC6935;
  color: white;
  border-color: #BC6935;
}

.btn-primary-modern {
  background: #BC6935;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-primary-modern:hover {
  background: #a35a2b;
  color: white;
}

.btn-secondary-modern {
  background: #e5e7eb;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  cursor: pointer;
}

.modern-modal {
  position: fixed;
  inset: 0;
  display: none;
  z-index: 999;
}

.modern-modal.active {
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4);
}

.modal-container {
  position: relative;
  background: white;
  border-radius: 12px;
  padding: 24px;
  z-index: 10;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header-modern {
  display: flex;
  justify-content: space-between;
  margin-bottom: 16px;
}

.modal-title-label {
  font-size: 12px;
  color: #6b7280;
}

.modal-title {
  font-weight: 600;
  font-size: 16px;
}

.modal-close {
  background: none;
  border: none;
  font-size: 22px;
  cursor: pointer;
}

.form-group-modern {
  margin-bottom: 14px;
  flex: 1;
}

.form-label {
  font-size: 12px;
  font-weight: 600;
  color: #6b7280;
  display: block;
  margin-bottom: 6px;
}

.modern-select,
.modern-input {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  font-size: 14px;
  box-sizing: border-box;
}

.modern-input:focus,
.modern-select:focus {
  outline: none;
  border-color: #BC6935;
}

.form-row {
  display: flex;
  gap: 12px;
}

.modal-footer-modern {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 10px;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.detail-label {
  font-size: 11px;
  text-transform: uppercase;
  color: #9ca3af;
  font-weight: 600;
}

.detail-value {
  font-size: 14px;
  color: #111827;
}

.client-view-modal {
  width: min(760px, calc(100vw - 32px));
  padding: 0;
  overflow: hidden;
}

#modalVer .modal-header-modern {
  align-items: center;
  margin-bottom: 0;
  padding: 22px 24px;
  border-bottom: 1px solid #e5e7eb;
  background: linear-gradient(135deg, #fff 0%, #f8f4f1 100%);
}

#modalVer .modal-body-modern {
  padding: 24px;
  background: #f9fafb;
}

#modalVer .modal-footer-modern {
  margin-top: 0;
  padding: 18px 24px;
  border-top: 1px solid #e5e7eb;
  background: #fff;
}

.client-view-header {
  display: flex;
  align-items: center;
  gap: 14px;
}

.client-avatar {
  width: 54px;
  height: 54px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #BC6935;
  color: #fff;
  font-weight: 700;
  font-size: 18px;
  letter-spacing: 0.5px;
  flex-shrink: 0;
}

.client-badge-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 8px;
}

.client-pill {
  display: inline-flex;
  align-items: center;
  min-height: 24px;
  padding: 5px 10px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  background: #f3f4f6;
  color: #374151;
}

.client-pill.active {
  background: #dcfce7;
  color: #166534;
}

.client-pill.inactive {
  background: #fee2e2;
  color: #991b1b;
}

.client-pill.newsletter {
  background: #fef3c7;
  color: #92400e;
}

.client-pill.newsletter.active {
  background: #e0f2fe;
  color: #075985;
}

#modalVer .detail-grid {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}

#modalVer .detail-item {
  min-height: 72px;
  gap: 7px;
  padding: 14px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  background: #fff;
}

#modalVer .detail-label {
  color: #6b7280;
}

#modalVer .detail-value {
  font-weight: 600;
  line-height: 1.35;
  word-break: break-word;
}

#modalVer #verDireccion {
  font-weight: 500;
}

#modalVer .detail-link {
  color: #BC6935;
  text-decoration: underline;
  text-decoration-color: rgba(188, 105, 53, 0.45);
  text-underline-offset: 2px;
}

@media (max-width: 640px) {
  .client-view-modal {
    width: calc(100vw - 24px);
  }

  #modalVer .detail-grid {
    grid-template-columns: 1fr;
  }

  #modalVer .modal-header-modern {
    padding: 18px;
  }

  #modalVer .modal-body-modern {
    padding: 18px;
  }
}
</style>
@endpush


@push('scripts')
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>

<script>
$(function() {
  $('#table').DataTable({
    language: {
      url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json'
    }
  });

  var roles = {1: 'Arquitecto/a', 2: 'Diseñador de Interiores', 3: 'Lighting Designer', 4: 'Paisajista', 5: 'Comercializador'};
  var modalEdit = document.getElementById('modalContent');
  var modalVer = document.getElementById('modalVer');

  $('.editar-content').on('click', function() {
    var content = JSON.parse(this.dataset.content);
    $('#idContent').val(content.id);
    $('#edit_nombre').val(content.nombre);
    $('#edit_apellido').val(content.apellido);
    $('#edit_email').val(content.email);
    $('#edit_telefono').val(content.telefono);
    $('#edit_direccion').val(content.direccion);
    $('#edit_codigo_postal').val(content.codigo_postal);
    $('#edit_empresa').val(content.empresa);
    $('#edit_usuario').val(content.usuario);
    $('#edit_contrasena').val('');
    $('#rol_id').val(content.rol_id);
    $('#status').val(content.status);
    $('#modalContentLabel').text(content.nombre + ' ' + content.apellido);
    modalEdit.classList.add('active');
  });

  $('.ver-content').on('click', function() {
    var content = JSON.parse(this.dataset.content);
    var fullName = [content.nombre, content.apellido].filter(Boolean).join(' ') || 'Cliente sin nombre';
    var initials = [content.nombre, content.apellido]
      .filter(Boolean)
      .map(function(value) { return value.charAt(0); })
      .join('')
      .substring(0, 2)
      .toUpperCase() || 'CL';
    var isActive = Boolean(Number(content.status));
    var receivesNewsletter = Boolean(Number(content.novedades));

    $('#verModalLabel').text(fullName);
    $('#verAvatar').text(initials);
    $('#verEstadoPill')
      .text(isActive ? 'Activo' : 'Inactivo')
      .removeClass('active inactive')
      .addClass(isActive ? 'active' : 'inactive');
    $('#verNewsletterPill')
      .text(receivesNewsletter ? 'Recibe newsletter' : 'Sin newsletter')
      .removeClass('active inactive')
      .addClass(receivesNewsletter ? 'active newsletter' : 'inactive newsletter');
    $('#verNombre').text(content.nombre || '-');
    $('#verApellido').text(content.apellido || '-');
    $('#verEmail')
      .text(content.email || '-')
      .attr('href', content.email ? 'mailto:' + content.email : '#');
    $('#verTelefono').text(content.telefono || '-');
    $('#verDireccion').text(content.direccion || '-');
    $('#verCodigoPostal').text(content.codigo_postal || '-');
    $('#verEmpresa').text(content.empresa || '-');
    $('#verUsuario').text(content.usuario || '-');
    $('#verRol').text(roles[content.rol_id] || '-');
    $('#verEstado').text(isActive ? 'Activo' : 'Inactivo');
    $('#verNewsletter').text(receivesNewsletter ? 'Recibe newsletters' : 'No recibe newsletters');
    if (content.created_at) {
      var d = new Date(content.created_at);
      $('#verCreado').text(d.toLocaleDateString('es-AR'));
    } else {
      $('#verCreado').text('-');
    }
    modalVer.classList.add('active');
  });

  $('#closeModal, #cancelModal').on('click', function() {
    modalEdit.classList.remove('active');
  });

  $('#modalContent .modal-overlay').on('click', function() {
    modalEdit.classList.remove('active');
  });

  $('#closeVerModal, #cancelVerModal').on('click', function() {
    modalVer.classList.remove('active');
  });

  $('#modalVer .modal-overlay').on('click', function() {
    modalVer.classList.remove('active');
  });
});
</script>
@endpush
