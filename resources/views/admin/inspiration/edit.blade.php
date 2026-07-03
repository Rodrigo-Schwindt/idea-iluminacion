@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div class="header-with-action">
      <div>
        <h1 class="page-title">Editar Inspiración</h1>
        <p class="page-subtitle">Modifica los espacios y detalles de la inspiración</p>
      </div>
      <a href="{{ route('admin.inspiration.index') }}" class="btn-secondary-modern">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Volver
      </a>
    </div>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Espacios</h3>
      <button type="button" class="btn-primary-modern" onclick="openModal()">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear Espacio
      </button>
    </div>

    <div class="table-wrapper">
      <table id="tableSpaces" class="modern-table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Productos</th>
            <th>Orden</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($spaces as $space)
          <tr>
            <td>
              <span class="table-text-bold">{{ $space->name }}</span>
            </td>
            <td>
              <span class="count-badge">{{ $space->products->count() }} productos</span>
            </td>
            <td>
              <span class="order-badge">{{ $space->order }}</span>
            </td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-space" 
                data-space="{{ $space }}" 
                data-products="{{ $space->products->pluck('id') }}"
                onclick="editSpace(this)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                  <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
              </button>
                <form action="{{ route('admin.space.destroy', $space->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-action-delete" onclick="return confirm('¿Eliminar este espacio?')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Información de la Inspiración</h3>
    </div>

    <form action="{{ route('admin.inspiration.update', $inspiration->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-input-modern" value="{{ $inspiration->title }}" 
              placeholder="Título de la inspiración">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="text" name="order" class="form-input-modern order-input" value="{{ $inspiration->order }}" 
              placeholder="Ej: A, AA, AB, AC, B, BA" maxlength="2">
            <small class="form-help-text">Usa letras para ordenar (máximo 2 caracteres)</small>
          </div>

          <div class="form-group-modern">
            <label class="checkbox-label-inline">
              <input type="checkbox" name="is_active" value="1" class="checkbox-input-inline" id="is_active"
                @if($inspiration->is_active) checked @endif>
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text">Activo</span>
            </label>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen Principal</label>
            <div class="file-upload-wrapper">
              <input type="file" name="image" class="file-input" id="fileImage" 
                accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
              <label for="fileImage" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="file-text">Seleccionar imagen</span>
              </label>
            </div>
            <small class="form-help-text">Formatos: JPG, PNG, GIF, WEBP. Tamaño máximo: 8MB</small>
          </div>
          
          @if ($inspiration->image)
          <div class="image-preview-card">
            <img src="{{ asset($inspiration->image) }}" class="preview-img-large" alt="Preview">
          </div>
          @endif
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Actualizar Inspiración
        </button>
      </div>
    </form>
  </div>

  <div id="modalSpace" class="custom-modal">
    <div class="custom-modal-overlay" onclick="closeModal()"></div>
    <div class="custom-modal-container">
      <form action="{{ route('admin.space.store') }}" id="formSpace" method="POST">
        @csrf
        <div class="modal-header-modern">
          <h5 class="modal-title-modern" id="modalSpaceLabel">Crear Espacio</h5>
          <button type="button" class="modal-close" onclick="closeModal()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body-modern">
          <input type="hidden" name="inspiration_id" value="{{ $inspiration->id }}">
          <input type="hidden" name="id" id="spaceId" value="">
  
          <div class="row">
            <div class="col-sm-12 col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Nombre del Espacio *</label>
                <input type="text" name="name" id="spaceName" class="form-input-modern" required 
                  placeholder="Ej: Sala de estar">
              </div>
  
              <div class="form-group-modern">
                <label class="form-label">Orden</label>
                <input type="text" name="order" id="spaceOrder" class="form-input-modern order-input" 
                  placeholder="Ej: AA, AB, AC" maxlength="2">
                <small class="form-help-text">Usa letras para ordenar (máximo 2 caracteres)</small>
              </div>
            </div>
  
            <div class="col-sm-12 col-md-6">
              <h5 class="modal-subsection-title">Productos Relacionados</h5>
              
              <div class="form-group-modern">
                <div class="search-input-wrapper">
                  <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                  </svg>
                  <input type="text" id="searchProduct" class="form-input-modern search-input" 
                    placeholder="Buscar por nombre o código...">
                </div>
              </div>
              
              <div class="products-list">
                @foreach ($products as $product)
                  <div class="product-item" data-name="{{ strtolower($product->name) }}" 
                    data-code="{{ strtolower($product->code ?? '') }}">
                    <label class="checkbox-label">
                      <input type="checkbox" name="products[]" value="{{ $product->id }}" 
                        class="checkbox-input" id="product{{ $product->id }}">
                      <span class="checkbox-custom"></span>
                      <span class="checkbox-text">
                        <strong>{{ $product->display_title }}</strong>
                        @if($product->code)
                          <span class="text-muted">({{ $product->code }})</span>
                        @endif
                        @if($product->price)
                          <span class="price-badge">${{ number_format($product->price, 2) }}</span>
                        @endif
                      </span>
                    </label>
                  </div>
                @endforeach
              </div>
            
              <div class="products-actions">
                <button type="button" class="btn-secondary-modern btn-sm" id="selectAll">
                  <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="20 6 9 17 4 12"></polyline>
                  </svg>
                  Seleccionar todos
                </button>
                <button type="button" class="btn-secondary-modern btn-sm" id="deselectAll">
                  <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                  </svg>
                  Deseleccionar todos
                </button>
                <span class="selected-count">
                  Seleccionados: <strong id="selectedCount">0</strong>
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer-modern">
          <button type="button" class="btn-secondary-modern" onclick="closeModal()">Cerrar</button>
          <button type="submit" class="btn-primary-modern">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
              <polyline points="17 21 17 13 7 13 7 21"></polyline>
              <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
            Guardar Espacio
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />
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

.header-with-action {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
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

.form-group-modern {
    margin-bottom: 24px;
}

.form-label {
    display: block;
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

.order-input {
    text-transform: uppercase;
}

.form-help-text {
    display: block;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 6px;
}

.checkbox-label-inline {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.checkbox-input-inline {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkbox-custom-inline {
    position: relative;
    width: 20px;
    height: 20px;
    min-width: 20px;
    background: var(--surface-light);
    border: 2px solid var(--border-color);
    border-radius: 4px;
    margin-right: 10px;
    transition: all 0.3s ease;
}

.checkbox-input-inline:checked ~ .checkbox-custom-inline {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-custom-inline::after {
    content: '';
    position: absolute;
    display: none;
    left: 5px;
    top: 2px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.checkbox-input-inline:checked ~ .checkbox-custom-inline::after {
    display: block;
}

.checkbox-text {
    font-size: 14px;
    color: var(--text-primary);
}

.file-upload-wrapper {
    position: relative;
    margin-bottom: 8px;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.file-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 16px 24px;
    background: rgba(188, 105, 53, 0.1);
    border: 2px dashed rgba(188, 105, 53, 0.3);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--text-secondary);
}

.file-label:hover {
    background: rgba(188, 105, 53, 0.15);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.upload-icon {
    width: 24px;
    height: 24px;
    stroke-width: 2;
    transition: transform 0.3s ease;
}

.file-label:hover .upload-icon {
    transform: translateY(-3px);
}

.file-text {
    font-size: 14px;
    font-weight: 500;
}

.image-preview-card {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 8px;
    overflow: hidden;
}

.preview-img-large {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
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
    gap: 8px;
    padding: 12px 20px;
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

.btn-secondary-modern.btn-sm {
    padding: 10px 18px;
    font-size: 13px;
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

.table-text-bold {
    font-weight: 500;
}

.count-badge {
    display: inline-block;
    padding: 6px 12px;
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
}

.order-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-weight: 600;
    color: var(--text-primary);
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-action-edit, .btn-action-delete {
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
}

.btn-action-edit svg, .btn-action-delete svg {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

.btn-action-edit {
    color: var(--primary-color);
}

.btn-action-edit:hover {
    background: rgba(188, 105, 53, 0.1);
    border-color: var(--primary-color);
}

.btn-action-delete {
    color: #ef4444;
}

.btn-action-delete:hover {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
}

.modal {
    overflow-y: auto;
}

.modal-open {
    overflow: hidden;
}
.custom-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    animation: fadeIn 0.3s ease;
}

.custom-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.custom-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    cursor: pointer;
}

.custom-modal-container {
    position: relative;
    background: var(--surface-light);
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    max-width: 1200px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    z-index: 10000;
    animation: slideUp 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

body.modal-open {
    overflow: hidden;
}

.modal-content {
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    background: var(--surface-light);
}

.modal-backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-backdrop.fade {
    opacity: 0;
    transition: opacity 0.15s linear;
}

.modal-backdrop.show {
    opacity: 0.5;
}

.modal.fade .modal-dialog {
    transition: transform 0.3s ease-out;
    transform: translate(0, -50px);
}

.modal.show .modal-dialog {
    transform: none;
}

.modal-backdrop {
    z-index: 1040;
}

.modal {
    z-index: 1050;
}

.modal-header-modern {
    padding: 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface-light);
}

.modal-title-modern {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.modal-close {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: transparent;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--text-muted);
}

.modal-close svg {
    width: 20px;
    height: 20px;
    stroke-width: 2;
}

.modal-close:hover {
    background: var(--bg-light);
    color: var(--text-primary);
}

.modal-body-modern {
    padding: 24px;
    background: var(--surface-light);
}

.modal-subsection-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0 0 16px 0;
}

.modal-footer-modern {
    padding: 20px 24px;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background: var(--surface-light);
}

.search-input-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--text-muted);
    stroke-width: 2;
    pointer-events: none;
}

.search-input {
    padding-left: 44px !important;
}

.products-list {
    max-height: 400px;
    overflow-y: auto;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--surface-light);
    padding: 8px;
    margin-bottom: 16px;
}

.products-list::-webkit-scrollbar {
    width: 8px;
}

.products-list::-webkit-scrollbar-track {
    background: transparent;
}

.products-list::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 4px;
}

.products-list::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.2);
}

.product-item {
    padding: 12px;
    border-bottom: 1px solid var(--border-color);
    transition: background-color 0.2s;
}

.product-item:last-child {
    border-bottom: none;
}

.product-item:hover {
    background-color: rgba(0, 0, 0, 0.02);
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    cursor: pointer;
    margin: 0;
}

.checkbox-input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkbox-custom {
    position: relative;
    width: 20px;
    height: 20px;
    min-width: 20px;
    background: var(--surface-light);
    border: 2px solid var(--border-color);
    border-radius: 4px;
    margin-right: 12px;
    transition: all 0.3s ease;
}

.checkbox-input:checked ~ .checkbox-custom {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-custom::after {
    content: '';
    position: absolute;
    display: none;
    left: 5px;
    top: 2px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.checkbox-input:checked ~ .checkbox-custom::after {
    display: block;
}

.text-muted {
    color: var(--text-muted);
}

.price-badge {
    display: inline-block;
    padding: 3px 8px;
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    margin-left: 8px;
}

.products-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.selected-count {
    color: var(--text-secondary);
    font-size: 14px;
    margin-left: auto;
}

.selected-count strong {
    color: var(--primary-color);
    font-weight: 600;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    color: var(--text-secondary);
    font-size: 13px;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 8px 12px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 6px 12px;
    margin: 0 2px;
    border-radius: 6px;
    border: 1px solid var(--border-color) !important;
    background: var(--surface-light) !important;
    color: var(--text-primary) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--bg-light) !important;
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
    color: white !important;
}

@media (max-width: 768px) {
    .modern-main-content {
        margin-left: 0;
        padding: 90px 16px 16px;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .header-with-action {
        flex-direction: column;
        align-items: stretch;
    }
    
    .form-section-card, .table-card {
        padding: 16px;
    }
    
    .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
  function openModal() {
      $('#formSpace')[0].reset();
      $('#spaceId').val('');
      $('#modalSpaceLabel').text('Crear Espacio');
      $('input[name="products[]"]').prop('checked', false);
      updateProductCount();
      $('#modalSpace').addClass('active');
      $('body').addClass('modal-open');
  }
  
  function closeModal() {
      $('#modalSpace').removeClass('active');
      $('body').removeClass('modal-open');
  }
  
  function editSpace(btn) {
      const space = $(btn).data('space');
      const products = $(btn).data('products');
      
      $('#modalSpaceLabel').text('Editar Espacio');
      $('#spaceId').val(space.id);
      $('#spaceName').val(space.name);
      $('#spaceOrder').val(space.order);
      
      $('input[name="products[]"]').prop('checked', false);
      if (products && products.length > 0) {
          products.forEach(function(productId) {
              $('#product' + productId).prop('checked', true);
          });
      }
      updateProductCount();
      
      $('#modalSpace').addClass('active');
      $('body').addClass('modal-open');
  }
  
  $(document).ready(function() {
      $('#tableSpaces').DataTable({
          language: {
              url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
          },
          order: [[2, 'asc']]
      });
  
      $('.order-input').on('input', function() {
          this.value = this.value.toUpperCase();
      });
  
      function updateProductCount() {
          const count = $('input[name="products[]"]:checked').length;
          $('#selectedCount').text(count);
      }
      
      window.updateProductCount = updateProductCount;
  
      $('input[name="products[]"]').change(updateProductCount);
  
      $('#selectAll').click(function() {
          $('.product-item:visible input[type="checkbox"]').prop('checked', true);
          updateProductCount();
      });
  
      $('#deselectAll').click(function() {
          $('.product-item:visible input[type="checkbox"]').prop('checked', false);
          updateProductCount();
      });
  
      $('#searchProduct').on('keyup', function() {
          const searchTerm = $(this).val().toLowerCase();
          $('.product-item').each(function() {
              const name = $(this).data('name') || '';
              const code = $(this).data('code') || '';
              if (name.includes(searchTerm) || code.includes(searchTerm)) {
                  $(this).show();
              } else {
                  $(this).hide();
              }
          });
      });
  
      $(document).on('keydown', function(e) {
          if (e.key === 'Escape' && $('#modalSpace').hasClass('active')) {
              closeModal();
          }
      });
  
      $('.file-input').on('change', function() {
          const fileName = $(this).val().split('\\').pop();
          if (fileName) {
              $(this).siblings('.file-label').find('.file-text').text(fileName);
          }
      });
  
      updateProductCount();
  });
  </script>
@endpush