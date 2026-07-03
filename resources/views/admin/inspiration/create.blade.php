@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div class="header-with-action">
      <div>
        <h1 class="page-title">Crear Inspiración</h1>
        <p class="page-subtitle">Completa los datos para crear una nueva inspiración</p>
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

  <div class="form-section-card">
    <form action="{{ route('admin.inspiration.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-input-modern" 
              placeholder="Título de la inspiración" required>
          </div>

          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="text" name="order" class="form-input-modern order-input" 
              placeholder="Ej: A, AA, AB, AC, B, BA" maxlength="2">
            <small class="form-help-text">Usa letras para ordenar (máximo 2 caracteres)</small>
          </div>

          <div class="form-group-modern">
            <label class="checkbox-label-inline">
              <input type="checkbox" name="is_active" value="1" class="checkbox-input-inline" 
                id="is_active" checked>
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
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern btn-large">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Crear y Continuar
        </button>
      </div>
    </form>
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

.form-section-card:hover {
    border-color: rgba(188, 105, 53, 0.4);
    box-shadow: var(--shadow-md);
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

.btn-primary-modern.btn-large {
    padding: 14px 28px;
    font-size: 15px;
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
    white-space: nowrap;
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
<script>
$(document).ready(function() {
    $('.order-input').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });
});
</script>
@endpush