@extends('layouts.app')

@section('content')
<div class="modern-main-content pl-40">

  <div class="content-header mb-2" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
      <h2 class="page-title">Newsletter</h2>
      <span class="subscriber-count">{{ $registeredClientsCount }} clientes registrados con email · {{ $activeSubscribersCount }} suscriptores activos</span>
    </div>
  </div>

  @if(session('toast'))
    <div class="toast-message {{ session('toast.type') }}">
      {{ session('toast.message') }}
    </div>
  @endif

  <div class="newsletter-grid">

    <div class="table-card">
      <div class="card-header-section" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="section-title">Suscriptores</h3>
        <form method="GET" action="{{ route('admin.newsletter') }}" class="search-form">
          <input type="text" name="searchTerm" value="{{ $searchTerm }}" placeholder="Buscar por usuario, email o nombre..." class="modern-input search-input">
          <button type="submit" class="btn-icon" title="Buscar">
            <i class="fas fa-search"></i>
          </button>
        </form>
      </div>

      <table class="modern-table">
        <thead>
          <tr>
            <th>Cliente</th>
            <th>Email</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($subscribers as $sub)
          <tr>
            <td>{{ $sub->nombre }} {{ $sub->apellido }}</td>
            <td>{{ $sub->email }}</td>
            <td>{{ $sub->usuario }}</td>
            <td>
              <span class="status-badge {{ $sub->novedades ? 'active' : 'inactive' }}">
                {{ $sub->novedades ? 'Activo' : 'Inactivo' }}
              </span>
            </td>
            <td class="actions-cell">
              <form action="{{ route('admin.newsletter.toggle', $sub->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-icon" title="{{ $sub->novedades ? 'Desactivar' : 'Activar' }}">
                  <i class="fas {{ $sub->novedades ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                </button>
              </form>
              <form action="{{ route('admin.newsletter.delete', $sub->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este suscriptor del newsletter?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icon btn-icon-danger" title="Eliminar">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align: center; color: #9ca3af; padding: 32px;">
              No hay clientes registrados con email{{ $searchTerm ? ' para esta búsqueda' : '' }}.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>

      @if($subscribers->hasPages())
      <div class="pagination-wrapper">
        {{ $subscribers->links() }}
      </div>
      @endif
    </div>

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Enviar Newsletter</h3>
      </div>

      <form action="{{ route('admin.newsletter.send') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group-modern">
          <label class="form-label">Asunto</label>
          <input type="text" name="subject" class="modern-input" required placeholder="Asunto del correo">
        </div>

        <div class="form-group-modern">
          <label class="form-label">Mensaje</label>
          <textarea name="message" class="modern-input" rows="8" required placeholder="Escribí el contenido del newsletter..." style="height: auto; padding: 14px; resize: vertical;"></textarea>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Adjuntos (PDF, máx. 10MB c/u)</label>
          <div class="file-upload-wrapper">
            <input type="file" name="attachments[]" class="file-input" id="newsletterFiles" accept=".pdf" multiple>
            <label for="newsletterFiles" class="file-label">
              <span class="file-text">Seleccionar archivos PDF</span>
            </label>
          </div>
        </div>


        <button type="submit" class="btn-primary-modern" style="width: 100%;">
          <i class="fas fa-paper-plane"></i> Enviar a {{ $activeSubscribersCount }} suscriptores
        </button>
      </form>
    </div>

  </div>
</div>
@endsection

@push('css')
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

.subscriber-count {
  font-size: 14px;
  color: #6b7280;
}

.newsletter-grid {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 24px;
  align-items: start;
}

.table-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  border: 1px solid #e5e7eb;
}

.form-section-card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  border: 1px solid #e5e7eb;
}

.card-header-section {
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid #e5e7eb;
}

.section-title {
  font-size: 18px;
  font-weight: 600;
  margin: 0;
}

.search-form {
  display: flex;
  gap: 8px;
  align-items: center;
}

.search-input {
  width: 280px;
  height: 36px;
  font-size: 13px;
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
  font-size: 14px;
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

.btn-icon-danger:hover {
  background: #dc2626;
  border-color: #dc2626;
}

.btn-primary-modern {
  background: #BC6935;
  color: white;
  border: none;
  padding: 12px 22px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-primary-modern:hover {
  background: #a35729;
}

.form-group-modern {
  margin-bottom: 14px;
}

.form-label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 8px;
  color: #6b7280;
  text-transform: uppercase;
}

.modern-input {
  width: 100%;
  height: 44px;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  padding: 0 14px;
  font-size: 14px;
  outline: none;
  box-sizing: border-box;
}

.modern-input:focus {
  border-color: #BC6935;
  box-shadow: 0 0 0 2px rgba(188,105,53,0.1);
}

.file-upload-wrapper {
  position: relative;
  margin-bottom: 8px;
}

.file-input {
  display: none;
}

.file-label {
  display: block;
  padding: 14px;
  border: 2px dashed #BC6935;
  border-radius: 10px;
  text-align: center;
  cursor: pointer;
  color: #BC6935;
  font-size: 13px;
}

.file-label:hover {
  background: rgba(188,105,53,0.04);
}

.pagination-wrapper {
  margin-top: 16px;
  display: flex;
  justify-content: center;
}

.toast-message {
  padding: 12px 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: 500;
}

.toast-message.success {
  background: #dcfce7;
  color: #166534;
  border: 1px solid #bbf7d0;
}

.toast-message.error {
  background: #fee2e2;
  color: #991b1b;
  border: 1px solid #fecaca;
}

.toast-message.warning {
  background: #fef3c7;
  color: #92400e;
  border: 1px solid #fde68a;
}

@media (max-width: 1024px) {
  .newsletter-grid {
    grid-template-columns: 1fr;
  }
}
</style>
@endpush

@push('scripts')
<script>
$(function() {
  $('.file-input').on('change', function() {
    var files = this.files;
    if (files.length > 0) {
      var names = [];
      for (var i = 0; i < files.length; i++) {
        names.push(files[i].name);
      }
      $(this).siblings('.file-label').find('.file-text').text(names.join(', '));
    }
  });
});
</script>
@endpush
