@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Crear Nota</h1>
    <p class="page-subtitle">Completa la información para crear una nueva nota del blog</p>
  </div>

  <div class="form-section-card">
    <form action="{{ route('blog.storeNota') }}" id="formcontent" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="18">
      <input type="hidden" name="id" id="idContent" value="">

      <div class="row">
        <div class="col-sm-12">
          <div class="checkboxes-row">
            <label class="checkbox-label-inline">
              <input type="checkbox" id="content5" name="content5" class="checkbox-input-inline">
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text">Destacado</span>
            </label>
            
            <label class="checkbox-label-inline">
              <input type="checkbox" id="content6" name="content6" class="checkbox-input-inline">
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text">Mostrar en Home</span>
            </label>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="number" id="order" name="order" class="form-input-modern" 
              placeholder="Número de orden" min="1">
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título 1</label>
            <input type="text" id="content1" name="content1" class="form-input-modern" 
              placeholder="Título principal" required>
          </div>
        </div>

        <div class="col-sm-12">
          <div class="form-group-modern">
            <label class="form-label">Descripción</label>
            <input type="text" id="content2" name="content2" class="form-input-modern" 
              placeholder="Descripción de la nota">
          </div>
        </div>

        <div class="col-sm-12">
          <div class="form-group-modern">
            <label class="form-label">Título 2</label>
            <input type="text" id="content3" name="content3" class="form-input-modern" 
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
                <span class="file-text">Seleccionar imagen para card</span>
              </label>
            </div>
            <small class="form-help-text">Imagen que se muestra en el listado de notas</small>
          </div>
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
                <span class="file-text">Seleccionar imagen para modal</span>
              </label>
            </div>
            <small class="form-help-text">Imagen que se muestra al abrir la nota</small>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Guardar Nota
        </button>
      </div>
    </form>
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

.form-help-text {
    display: block;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 6px;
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
    padding: 14px 28px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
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

.btn-primary-modern:active {
    transform: translateY(0);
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
}
</style>
@endpush

@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
$(document).ready(function() {
    // Initialize summernote if needed for future use
    if ($('#summernote1').length) $('#summernote1').summernote();
    if ($('#summernote2').length) $('#summernote2').summernote();
    if ($('#summernote3').length) $('#summernote3').summernote();

    // Initialize DataTable if exists
    if ($('#table').length) {
        $('#table').DataTable({
            ordering: false,
            language: {
                url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
            }
        });
    }

    // File input show filename
    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });

    // Edit content functionality (if used in parent page)
    $('.editar-content').click(function(e) {
        $('#content5').prop('checked', false);
        $('#content6').prop('checked', false);

        const content = JSON.parse(e.target.dataset.content);
        document.getElementById('idContent').value = content.id;
        document.getElementById('order').value = content.order;
        document.getElementById('content1').value = content.content1;
        document.getElementById('content2').value = content.content2;
        document.getElementById('content3').value = content.content3;
        
        if ($('#summernote2').length) {
            $('#summernote2').summernote('code', content.content4 || '');
        }
        if ($('#summernote3').length) {
            $('#summernote3').summernote('code', content.content7 || '');
        }

        if (content.content5 == 1) {
            $('#content5').prop('checked', true);
        }

        if (content.content6 == 1) {
            $('#content6').prop('checked', true);
        }
    });

    // Create content functionality (if used in parent page)
    $('.crear-content').click(function(e) {
        document.getElementById("formcontent").reset();
        $('#idContent').val('');
        if ($('#summernote2').length) {
            $('#summernote2').summernote('code', '');
        }
        if ($('#summernote3').length) {
            $('#summernote3').summernote('code', '');
        }
        $('#content5').prop('checked', false);
        $('#content6').prop('checked', false);
    });
});
</script>
@endpush