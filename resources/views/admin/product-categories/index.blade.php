@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div class="row align-items-end">
      <div class="col-md-8">
        <h2 class="page-title">Categorías de Productos</h2>
      </div>
      <div class="col-md-4 text-right d-flex justify-content-end gap-2">
        <a href="{{ route('admin.product-categories.export-template') }}" class="btn-secondary-modern">
          <svg class="btn-icon me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          Exportar CSV
        </a>
        <button type="button" class="btn-primary-modern" onclick="document.getElementById('modal-import').style.display='flex'">
          <svg class="btn-icon me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="17 8 12 3 7 8"></polyline>
            <line x1="12" y1="3" x2="12" y2="15"></line>
          </svg>
          Importar CSV
        </button>
      </div>
    </div>
  </div>

  <div id="modal-import" class="modal-overlay" style="display:none;">
    <div class="modal-box">
      <div class="modal-header">
        <h5>Importar plantillas desde CSV</h5>
        <button type="button" class="close-alert" onclick="document.getElementById('modal-import').style.display='none'">&times;</button>
      </div>
      <div class="modal-body">
        <p class="text-secondary-sm">Descargá primero el CSV de ejemplo, completá la columna <strong>template</strong> con un valor del 1 al 5 y luego subí el archivo.</p>
        <form method="POST" action="{{ route('admin.product-categories.import-template') }}" enctype="multipart/form-data">
          @csrf
          <div class="upload-area">
            <input type="file" id="excel-input" name="excel" accept=".xlsx,.xls,.csv" required>
            <label for="excel-input" class="upload-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span id="file-label-text">Seleccionar archivo .csv / .xlsx</span>
            </label>
          </div>
          @error('excel')
            <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
          @enderror
          <div class="modal-footer">
            <button type="button" class="btn-secondary-modern" onclick="document.getElementById('modal-import').style.display='none'">Cancelar</button>
            <button type="submit" class="btn-primary-modern">Importar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert-modern success mb-4">
      <div class="alert-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
      <div class="alert-content">{{ session('success') }}</div>
      <button type="button" class="close-alert" data-dismiss="alert">&times;</button>
    </div>
  @endif

  <div class="filter-card">
    <form method="GET" action="{{ route('admin.product-categories.index') }}">
      <div class="filter-search-wrapper">
        <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.35-4.35"></path>
        </svg>
        <input type="text" name="search" class="filter-search"
          placeholder="Buscar por nombre..." value="{{ request('search') }}">
        <button type="submit" class="btn-primary-modern">Buscar</button>
        @if(request('search'))
          <a href="{{ route('admin.product-categories.index') }}" class="btn-secondary-modern">Limpiar</a>
        @endif
      </div>
    </form>
  </div>

  <div class="form-section-card p-0 overflow-hidden">
    <div class="modern-table-wrapper">
      <table class="modern-table">
        <thead>
          <tr>
            <th width="100">Imagen</th>
            <th>Información de Categoría</th>
            <th>Productos</th>
            <th>Estado</th>
            <th class="text-right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($categories as $category)
          <tr>
            <td>
              <div class="table-img-wrapper">
                @if($category->category_banner)
                  <img src="{{ asset($category->category_banner) }}" alt="{{ $category->name }}">
                @else
                  <div class="no-img-placeholder">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                      <circle cx="8.5" cy="8.5" r="1.5"></circle>
                      <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                  </div>
                @endif
              </div>
            </td>
            <td>
              <h5 class="row-title">{{ $category->name }}</h5>
              @if($category->category_title)
                <span class="row-subtitle">{{ $category->category_title }}</span>
              @endif
            </td>
            <td>
              <span class="modern-badge neutral">
                {{ $category->products_count }} productos
              </span>
            </td>
            <td>
              <span class="modern-badge {{ $category->is_active ? 'success' : 'secondary' }}">
                {{ $category->is_active ? 'Activa' : 'Inactiva' }}
              </span>
            </td>
            <td class="text-right">
              <a href="{{ route('admin.product-categories.edit', $category) }}" class="btn-icon-only" title="Editar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                  <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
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
  --border-color: #e5e7eb;
  --success-color: #10b981;
  --danger-color: #ef4444;
}

body { background: var(--bg-light); color: var(--text-primary); }

.modern-main-content {
  margin-left: 280px;
  padding: 100px 32px 32px;
  min-height: 100vh;
}

.content-header { margin-bottom: 32px; }
.page-title { font-size: 32px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px; letter-spacing: -0.5px; }
.page-subtitle { font-size: 15px; color: var(--text-secondary); margin: 0; }

.btn-primary-modern {
  display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px;
  background: var(--primary-color); color: white; border: none; border-radius: 10px;
  font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(188, 105, 53, 0.2);
}
.btn-primary-modern:hover { background: var(--primary-hover); color: white; transform: translateY(-2px); }
.btn-icon { width: 18px; height: 18px; stroke-width: 2; }

.filter-card {
  background: var(--surface-light); border: 1px solid var(--border-color);
  border-radius: 12px; padding: 20px 24px; margin-bottom: 20px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.filter-search-wrapper {
  position: relative; display: flex; align-items: center; gap: 10px;
}

.filter-icon {
  position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
  width: 18px; height: 18px; color: #9ca3af; stroke-width: 2; pointer-events: none;
}

.filter-search {
  flex: 1; height: 44px; padding: 0 16px 0 44px;
  border: 1px solid var(--border-color); border-radius: 8px;
  font-size: 14px; color: var(--text-primary); outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.filter-search:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.btn-secondary-modern {
  display: inline-flex; align-items: center; padding: 11px 18px;
  background: var(--surface-light); color: var(--text-secondary);
  border: 1px solid var(--border-color); border-radius: 10px;
  font-size: 14px; font-weight: 500; text-decoration: none; white-space: nowrap;
  transition: all 0.2s ease;
}
.btn-secondary-modern:hover { background: var(--bg-light); color: var(--text-primary); }

.form-section-card {
  background: var(--surface-light); border: 1px solid var(--border-color);
  border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.modern-table th {
  text-align: left; padding: 16px 24px; font-size: 12px; font-weight: 600;
  text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary);
  border-bottom: 1px solid var(--border-color); background: #fafafa;
}
.modern-table td { padding: 20px 24px; vertical-align: middle; border-bottom: 1px solid var(--border-color); }
.modern-table tr:last-child td { border-bottom: none; }
.modern-table tr:hover td { background: #fafafa; }

.table-img-wrapper {
  width: 60px; height: 60px; border-radius: 8px; overflow: hidden;
  background: #f0f0f0; border: 1px solid var(--border-color);
}
.table-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
.no-img-placeholder {
  width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;
}
.no-img-placeholder svg { width: 24px; height: 24px; stroke-width: 2; }

.row-title { font-size: 16px; font-weight: 600; color: var(--text-primary); margin: 0 0 4px; }
.row-subtitle { font-size: 13px; color: var(--text-secondary); }

.modern-badge {
  display: inline-flex; padding: 6px 12px; border-radius: 20px;
  font-size: 12px; font-weight: 500;
}
.modern-badge.neutral { background: #f3f4f6; color: var(--text-secondary); }
.modern-badge.success { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
.modern-badge.secondary { background: #f3f4f6; color: #9ca3af; }

.btn-icon-only {
  width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;
  border-radius: 8px; color: var(--text-secondary); transition: all 0.2s;
}
.btn-icon-only:hover { background: rgba(188, 105, 53, 0.1); color: var(--primary-color); }
.btn-icon-only svg { width: 18px; height: 18px; stroke-width: 2; }

.alert-modern {
  padding: 16px; border-radius: 10px; display: flex; align-items: center; gap: 12px;
  background: white; border-left: 4px solid var(--success-color);
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.alert-icon { color: var(--success-color); width: 20px; }
.close-alert { margin-left: auto; border: none; background: none; font-size: 20px; cursor: pointer; color: #999; }

.gap-2 { gap: 8px; }

.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.45);
  z-index: 9999; align-items: center; justify-content: center;
}
.modal-box {
  background: #fff; border-radius: 14px; width: 100%; max-width: 460px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.2); overflow: hidden;
}
.modal-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 20px 24px; border-bottom: 1px solid var(--border-color);
  font-size: 16px; font-weight: 600;
}
.modal-body { padding: 24px; }
.modal-footer {
  display: flex; justify-content: flex-end; gap: 10px;
  padding-top: 20px;
}
.text-secondary-sm { font-size: 13px; color: var(--text-secondary); margin-bottom: 18px; }

.upload-area { margin-top: 4px; }
.upload-area input[type="file"] { display: none; }
.upload-label {
  display: flex; align-items: center; gap: 10px;
  border: 2px dashed var(--border-color); border-radius: 10px;
  padding: 16px 20px; cursor: pointer; font-size: 14px; color: var(--text-secondary);
  transition: border-color 0.2s, background 0.2s;
}
.upload-label:hover { border-color: var(--primary-color); background: rgba(188,105,53,0.04); color: var(--primary-color); }
.upload-label svg { width: 20px; height: 20px; flex-shrink: 0; }
.text-danger { color: var(--danger-color); }

@media (max-width: 768px) {
  .modern-main-content { margin-left: 0; padding: 90px 16px 16px; }
  .table-img-wrapper { width: 40px; height: 40px; }
}
</style>
@endpush

@push('scripts')
<script>
  document.getElementById('excel-input').addEventListener('change', function () {
    var name = this.files.length ? this.files[0].name : 'Seleccionar archivo .csv / .xlsx';
    document.getElementById('file-label-text').textContent = name;
  });

  document.getElementById('modal-import').addEventListener('click', function (e) {
    if (e.target === this) this.style.display = 'none';
  });
</script>
@endpush