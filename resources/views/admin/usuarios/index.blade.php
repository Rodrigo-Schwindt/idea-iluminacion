@extends('layouts.app')
@section('content')
<div class="admin-page pt-[100px]">
  <div class="page-header">
    <h1 class="page-title">Usuarios</h1>
    <a href="{{ route('admin.usuario.create') }}" class="btn-primary-ui">
      Crear usuario
    </a>
  </div>

  <div class="table-card">
    <table id="usuariosTable" class="ui-table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($usuarios as $item)
        <tr>
          <td class="font-medium">{{ $item->name }}</td>
          <td>{{ $item->email }}</td>
          <td>
            <div class="actions">
              <a href="{{ route('profile.edit') }}" class="btn-icon" title="Actualizar perfil">
                <i class="far fa-edit"></i>
              </a>
              <a href="{{ route('profile.change-password') }}" class="btn-icon" title="Actualizar contraseña">
                <i class="fas fa-key"></i>
              </a>
              <a href="{{ route('admin.usuario.delete', ['id' => $item]) }}" class="btn-icon danger" title="Eliminar">
                <i class="fas fa-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection


@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />

<style>
.admin-page {
  margin-left: 280px;
  padding: 32px 40px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

.page-title {
  font-size: 26px;
  font-weight: 600;
  color: #1a1a1a;
}

.table-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  border: 1px solid #e5e7eb;
  overflow-x: auto;
}

.ui-table {
  width: 100%;
  border-collapse: collapse;
}

.ui-table thead {
  background: #f9fafb;
}

.ui-table th {
  text-align: left;
  padding: 14px 16px;
  font-size: 13px;
  font-weight: 600;
  color: #6b7280;
  border-bottom: 1px solid #e5e7eb;
}

.ui-table td {
  padding: 14px 16px;
  border-bottom: 1px solid #f1f1f1;
  font-size: 14px;
}

.ui-table tbody tr:hover {
  background: #fafafa;
}

.actions {
  display: flex;
  gap: 8px;
}

.btn-primary-ui {
  background: #BC6935;
  color: white;
  padding: 10px 16px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  text-decoration: none;
  transition: background 0.2s ease;
}

.btn-primary-ui:hover {
  background: #a35729;
}

.btn-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  color: #374151;
  text-decoration: none;
  transition: all 0.2s ease;
}

.btn-icon:hover {
  background: #f3f4f6;
}

.btn-icon.danger {
  color: #dc2626;
  border-color: #fecaca;
}

.btn-icon.danger:hover {
  background: #fee2e2;
}

@media (max-width: 768px) {
  .admin-page {
    margin-left: 0;
    padding: 24px 16px;
  }
}
</style>
@endpush


@push('scripts')
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  new DataTable('#usuariosTable', {
    language: {
      url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json'
    }
  });
});
</script>
@endpush
