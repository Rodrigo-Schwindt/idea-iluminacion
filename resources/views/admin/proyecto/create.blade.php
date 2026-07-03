@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Crear Nuevo Proyecto</h1>
    <p class="page-subtitle">Completa la información para crear un nuevo proyecto</p>
  </div>

  <div class="form-section-card">
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="90">
      <input type="hidden" name="proyecto_id" value="1">
      <input type="hidden" name="id" value="">
      
      <div class="card-header-section">
        <h3 class="section-title">Información General</h3>
      </div>

      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Cliente</label>
            <select name="content7" class="form-select-modern" required>
              <option value="" selected disabled>Seleccionar Cliente</option>
              @foreach ($clientes as $c)
                <option value="{{$c->id}}">{{$c->nombre}} {{$c->apellido}}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Tipo de Proyecto</label>
            <input type="text" name="tipo" class="form-input-modern" 
              placeholder="Ej: Residencial, Comercial...">
          </div>
        </div>
      </div>

      <div class="subsection-divider"></div>

      <h4 class="subsection-title">Banner del Proyecto</h4>

      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Contenido del Banner</label>
            <textarea name="content1" id="summernote1" cols="30" rows="5"></textarea>
          </div>
        </div>
        
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen del Banner</label>
            <div class="file-upload-wrapper">
              <input type="file" name="img1" class="file-input" id="file1" accept="image/*">
              <label for="file1" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="file-text">Seleccionar imagen</span>
              </label>
                            <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

            </div>
          </div>
        </div>
        
      </div>

      <div class="subsection-divider"></div>

      <div class="families-section">
        <h4 class="subsection-title">Familias de Productos Asociadas</h4>
        
        <div class="form-group-modern">
          <label class="form-label">Buscar Familias</label>
          <div class="search-input-wrapper">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="searchCategory" class="form-input-modern search-input" 
              placeholder="Buscar por nombre de familia...">
          </div>
        </div>
        
        <div class="categories-list">
          @foreach ($categories as $category)
          <div class="category-item" data-name="{{ strtolower($category->name) }}">
            <label class="checkbox-label">
              <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                class="checkbox-input" id="category{{ $category->id }}">
              <span class="checkbox-custom"></span>
              <span class="checkbox-text">
                <strong>{{ $category->name }}</strong>
                <span class="text-muted">({{ $category->products_count }} productos)</span>
              </span>
            </label>
          </div>
          @endforeach
        </div>

        <div class="categories-actions">
          <button type="button" class="btn-secondary-modern" id="selectAll">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            Seleccionar todas
          </button>
          <button type="button" class="btn-secondary-modern" id="deselectAll">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
            Deseleccionar todas
          </button>
          <span class="selected-count">
            Seleccionadas: <strong id="selectedCount">0</strong>
          </span>
        </div>
      </div>

      <div class="form-actions">
        <a href="{{ route('admin.proyecto.index') }}" class="btn-secondary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
          Cancelar
        </a>
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Guardar Proyecto
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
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

.subsection-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 24px 0 16px;
}

.subsection-divider {
    height: 1px;
    background: var(--border-color);
    margin: 32px 0;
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

.form-input-modern, .form-select-modern {
    width: 100%;
    padding: 12px 16px;
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.form-input-modern:focus, .form-select-modern:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.form-select-modern {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b6b6b' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 18px;
    padding-right: 40px;
}

.families-section {
    background: rgba(188, 105, 53, 0.03);
    border: 1px solid rgba(188, 105, 53, 0.1);
    border-radius: 10px;
    padding: 20px;
    margin: 24px 0;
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

.categories-list {
    max-height: 400px;
    overflow-y: auto;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--surface-light);
    padding: 8px;
    margin-bottom: 16px;
}

.categories-list::-webkit-scrollbar {
    width: 8px;
}

.categories-list::-webkit-scrollbar-track {
    background: transparent;
}

.categories-list::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 4px;
}

.categories-list::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.2);
}

.category-item {
    padding: 12px;
    border-bottom: 1px solid var(--border-color);
    transition: background-color 0.2s;
}

.category-item:last-child {
    border-bottom: none;
}

.category-item:hover {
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

.checkbox-text {
    font-size: 14px;
    color: var(--text-primary);
}

.text-muted {
    color: var(--text-muted);
}

.categories-actions {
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

.file-upload-wrapper {
    position: relative;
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

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 32px;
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

.btn-primary-modern:active {
    transform: translateY(0);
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

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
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
    min-height: 150px;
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

@media (max-width: 768px) {
    .modern-main-content {
        margin-left: 0;
        padding: 90px 16px 16px;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .form-section-card {
        padding: 16px;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote1').summernote({ height: 150 });

    function updateCount() {
        const count = $('input[name="categories[]"]:checked').length;
        $('#selectedCount').text(count);
    }

    $('input[name="categories[]"]').change(updateCount);

    $('#selectAll').click(function() {
        $('.category-item:visible input[type="checkbox"]').prop('checked', true);
        updateCount();
    });

    $('#deselectAll').click(function() {
        $('.category-item:visible input[type="checkbox"]').prop('checked', false);
        updateCount();
    });

    $('#searchCategory').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        
        $('.category-item').each(function() {
            const name = $(this).data('name');
            
            if (name.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        updateCount();
    });

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });

    updateCount();
});
</script>
@endpush