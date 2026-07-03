@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Editar Nota</h1>
    <p class="page-subtitle">Modifica la información de la nota del blog</p>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Información de la Nota</h3>
    </div>
    <form action="{{ route('blog.storeNota') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="18">
      <input type="hidden" name="id" value="{{$nota->id}}">

      <div class="row">
        <div class="col-sm-12">
          <div class="checkboxes-row">
            <label class="checkbox-label-inline">
              <input type="checkbox" name="content5" class="checkbox-input-inline" 
                @if ($nota->content5 == 1) checked @endif>
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text">Destacado</span>
            </label>
            
            <label class="checkbox-label-inline">
              <input type="checkbox" name="content6" class="checkbox-input-inline"
                @if ($nota->content6 == 1) checked @endif>
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text">Mostrar en Home</span>
            </label>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="number" name="order" class="form-input-modern" value="{{$nota->order}}" 
              placeholder="Número de orden" min="1">
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título 1</label>
            <input type="text" name="content1" value="{{$nota->content1}}" class="form-input-modern" 
              placeholder="Título principal">
          </div>
        </div>

        <div class="col-sm-12">
          <div class="form-group-modern">
            <label class="form-label">Descripción</label>
            <input type="text" name="content2" value="{{$nota->content2}}" class="form-input-modern" 
              placeholder="Descripción de la nota">
          </div>
        </div>

        <div class="col-sm-12">
          <div class="form-group-modern">
            <label class="form-label">Título 2</label>
            <input type="text" name="content3" value="{{$nota->content3}}" class="form-input-modern" 
              placeholder="Título secundario">
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen Card</label>
            <div class="file-upload-wrapper">
              <input type="file" name="img1" class="file-input" id="file1" accept="image/*">
              <label for="file1" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                  <circle cx="8.5" cy="8.5" r="1.5"></circle>
                  <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <span class="file-text">Cambiar imagen card</span>
              </label>
                          <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

            </div>
          </div>
          @if ($nota->img1)
          <div class="image-preview-card">
            <img src="{{ asset($nota->img1) }}" class="preview-img-medium" alt="Preview card">
          </div>
          @endif
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen Modal</label>
            <div class="file-upload-wrapper">
              <input type="file" name="img2" class="file-input" id="file2" accept="image/*">
              <label for="file2" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                  <circle cx="8.5" cy="8.5" r="1.5"></circle>
                  <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <span class="file-text">Cambiar imagen modal</span>
              </label>
                          <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

            </div>
          </div>
          @if ($nota->img2)
          <div class="image-preview-card">
            <img src="{{ asset($nota->img2) }}" class="preview-img-medium" alt="Preview modal">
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
          Guardar Cambios
        </button>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Textos de la Nota</h3>
      <button type="button" class="btn-primary-modern crear-content" onclick="abrirModal()">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear Texto
      </button>
    </div>

    <div class="table-wrapper">
      <table id="table" class="modern-table">
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Contenido</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($textos as $t)
          <tr>
            <td>
              @if ($t->img1)
              <img src="{{ asset($t->img1) }}" class="table-img-wide" alt="">
              @else
              <div class="no-image-wide">Sin imagen</div>
              @endif
            </td>
            <td>
              <div class="content-cell">{!!$t->content1!!}</div>
            </td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-content" data-content="{{$t}}"
                  onclick="abrirModal()">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <a href="{{ route('admin.content.delete', ['content'=>$t]) }}" class="btn-action-delete"
                  onclick="return confirm('¿Eliminar este texto?')">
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

  <div class="custom-modal-overlay" id="modalOverlay">
    <div class="custom-modal" id="modalContent">
      <form action="{{ route('admin.content.store') }}" id="formcontent" method="post" enctype="multipart/form-data">
        <div class="custom-modal-header">
          <h5 class="modal-title-modern" id="modalContentLabel">Crear/Editar Texto</h5>
          <button type="button" class="modal-close" onclick="cerrarModal()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="custom-modal-body">
          @csrf
          <input type="hidden" name="id" id="idContent" value="">
          <input type="hidden" name="content7" value="{{$nota->id}}">

          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="number" id="order" name="order" class="form-input-modern" min="1">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="img1" class="form-input-modern">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Texto</label>
            <textarea name="content1" id="summernote2" cols="30" rows="10"></textarea>
          </div>
        </div>
        <div class="custom-modal-footer">
          <button type="button" class="btn-secondary-modern" onclick="cerrarModal()">Cerrar</button>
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

.checkboxes-row {
    display: flex;
    gap: 32px;
    padding: 20px;
    background: rgba(188, 105, 53, 0.05);
    border: 1px solid rgba(188, 105, 53, 0.1);
    border-radius: 10px;
    margin-bottom: 24px;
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
    font-weight: 500;
    color: var(--text-primary);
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

.file-upload-wrapper {
    position: relative;
    margin-bottom: 16px;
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

.preview-img-medium {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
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
    padding: 12px 20px;
    background: var(--surface-light);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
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

.content-cell {
    line-height: 1.6;
    max-width: 600px;
}

.table-img-wide {
    width: 150px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.no-image-wide {
    width: 150px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-light);
    border: 1px dashed var(--border-color);
    border-radius: 8px;
    font-size: 12px;
    color: var(--text-muted);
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
    text-decoration: none;
}

.btn-action-delete:hover {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
}

.custom-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    justify-content: center;
    align-items: flex-start;
    padding-top: 60px;
    overflow-y: auto;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.custom-modal-overlay.active {
    display: flex;
    opacity: 1;
}

.custom-modal {
    background: var(--surface-light);
    border-radius: 12px;
    width: 100%;
    max-width: 600px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    transform: translateY(-20px);
    transition: transform 0.3s ease;
    margin-bottom: 60px;
}

.custom-modal-overlay.active .custom-modal {
    transform: translateY(0);
}

.custom-modal-header {
    padding: 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: space-between;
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

.custom-modal-body {
    padding: 24px;
}

.custom-modal-footer {
    padding: 20px 24px;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.note-editor {
    border: 1px solid var(--border-color) !important;
    border-radius: 10px !important;
    overflow: hidden;
    background: var(--surface-light) !important;
}

.note-toolbar {
    background: var(--bg-light) !important;
    border-bottom: 1px solid var(--border-color) !important;
}

.note-editable {
    background: var(--surface-light) !important;
    color: var(--text-primary) !important;
    min-height: 200px;
}

.note-btn {
    background: transparent !important;
    color: var(--text-secondary) !important;
    border: none !important;
}

.note-btn:hover {
    background: rgba(0, 0, 0, 0.05) !important;
    color: var(--text-primary) !important;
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
    
    .form-section-card, .table-card {
        padding: 16px;
    }
    
    .checkboxes-row {
        flex-direction: column;
        gap: 16px;
    }
    
    .form-actions {
        justify-content: stretch;
    }
    
    .btn-primary-modern {
        width: 100%;
        justify-content: center;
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
const modalOverlay = document.getElementById('modalOverlay');

function abrirModal() {
    modalOverlay.style.display = 'flex';
    requestAnimationFrame(() => {
        modalOverlay.classList.add('active');
    });
    document.body.style.overflow = 'hidden';
}

function cerrarModal() {
    modalOverlay.classList.remove('active');
    setTimeout(() => {
        modalOverlay.style.display = 'none';
        document.body.style.overflow = '';
    }, 300);
}

modalOverlay.addEventListener('click', function(e) {
    if (e.target === modalOverlay) {
        cerrarModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
        cerrarModal();
    }
});

$(document).ready(function() {
    $('#summernote2').summernote({ height: 250 });

    $('#table').DataTable({
        ordering: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        }
    });

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });

    $('.editar-content').click(function(e) {
        const content = JSON.parse(e.target.closest('button').dataset.content);
        $('#modalContentLabel').text('Editar Texto');
        document.getElementById('idContent').value = content.id;
        document.getElementById('order').value = content.order;
        $('#summernote2').summernote('code', content.content1 || '');
    });

    $('.crear-content').click(function(e) {
        document.getElementById("formcontent").reset();
        $('#modalContentLabel').text('Crear Texto');
        $('#idContent').val('');
        $('#order').val('');
        $('#summernote2').summernote('code', '');
    });
});
</script>
@endpush