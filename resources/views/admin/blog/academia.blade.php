@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Blog Academia</h1>
    <p class="page-subtitle">Gestiona las secciones y notas del blog academia</p>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Sección 1</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="26">
      <input type="hidden" name="id" value="{{$section1->id}}">
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title1" value="{{$section1->title1}}" class="form-input-modern w-[100%] h-[50px] px-[10px] py-[5px] border border-gray-300 rounded-md" placeholder="Título del banner">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea name="content1" id="summernote1" cols="30" rows="5">{{$section1->content1}}</textarea>
          </div>
        </div>
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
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
            </div>
          </div>
          @if ($section1->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section1->img1) }}" class="preview-img" alt="Preview">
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
          Guardar
        </button>
      </div>
    </form>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Sección 2</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="27">
      <input type="hidden" name="id" value="{{$section2->id}}">
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <div class="file-upload-wrapper">
              <input type="file" name="img1" class="file-input" id="file2" accept="image/*">
              <label for="file2" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="file-text">Seleccionar imagen</span>
              </label>
            </div>
          </div>
          @if ($section2->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section2->img1) }}" class="preview-img" alt="Preview">
          </div>
          @endif
        </div>
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title1" value="{{$section2->title1}}" class="form-input-modern w-[100%] h-[50px] px-[10px] py-[5px] border border-gray-300 rounded-md" placeholder="Título de la sección">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea name="content1" id="summernote2" cols="30" rows="5">{{$section2->content1}}</textarea>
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
          Guardar
        </button>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Notas del Blog</h3>
    </div>

    <div class="table-wrapper">
      <table id="table" class="modern-table">
        <thead>
          <tr>
            <th>Título</th>
            <th>Seleccionar</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($notas as $item)
          <tr>
            <td>
              <div class="note-title">
                <strong>{{$item->content1}}</strong> {{$item->content2}}
              </div>
            </td>
            <td>
              <form action="{{ route('blog.academia-notas.store') }}" method="post">
                <label class="checkbox-label-table">
                  <input type="checkbox" name="contentid" value="{{$item->id}}" 
                    class="checkbox-input-table nota-checkbox"
                    @if(is_numeric(array_search($item->id, json_decode($section3->content1)))) checked @endif>
                  <span class="checkbox-custom-table"></span>
                </label>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="form-section-card">
    <div class="card-header-section" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
      <h3 class="section-title" style="margin-bottom:0;">Importar Glosario</h3>
      <a href="{{ route('blog.glosario.export-plantilla') }}" class="btn-secondary-modern" style="text-decoration:none;">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
          <polyline points="8 12 12 16 16 12"></polyline>
          <line x1="12" y1="8" x2="12" y2="16"></line>
        </svg>
        Descargar plantilla
      </a>
    </div>
    <form action="{{ route('blog.glosario.importar-excel') }}" method="post" enctype="multipart/form-data">
      @csrf

      <div class="form-group-modern">
        <label class="form-label">Archivo Excel</label>
        <div class="file-upload-wrapper">
          <input type="file" name="excel" class="file-input" id="fileExcel"
            accept=".xlsx,.xls,.csv" required>
          <label for="fileExcel" class="file-label">
            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="12" y1="18" x2="12" y2="12"></line>
              <line x1="9" y1="15" x2="15" y2="15"></line>
            </svg>
            <span class="file-text">Seleccionar archivo Excel</span>
          </label>
        </div>
        <small class="form-help-text">Formatos permitidos: .xlsx, .xls, .csv</small>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <polyline points="16 16 12 12 8 16"></polyline>
            <line x1="12" y1="12" x2="12" y2="21"></line>
            <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"></path>
            <polyline points="16 16 12 12 8 16"></polyline>
          </svg>
          Importar Glosario
        </button>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header" style="display: flex; align-items: center; justify-content: space-between;">
      <h3 class="table-title">Glosario ({{ $glosarios->count() }} términos)</h3>
      <button type="button" class="btn-primary-modern" id="btn-crear-glosario">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear término
      </button>
    </div>

    <div class="table-wrapper">
      <table id="tableGlosario" class="modern-table">
        <thead>
          <tr>
            <th>Letra</th>
            <th>Título</th>
            <th>Contenido</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($glosarios as $item)
          <tr>
            <td><span class="letra-badge">{{ $item->letra }}</span></td>
            <td><strong>{{ $item->titulo }}</strong></td>
            <td>{{ Str::limit($item->contenido, 80) }}</td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit btn-editar-glosario"
                  data-id="{{ $item->id }}"
                  data-letra="{{ $item->letra }}"
                  data-titulo="{{ $item->titulo }}"
                  data-contenido="{{ $item->contenido }}">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <form action="{{ route('blog.glosario.destroy', $item->id) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('¿Eliminar este término?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-action-delete">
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

  <div class="custom-modal-overlay" id="modalGlosario">
    <div class="custom-modal-dialog">
      <form action="{{ route('blog.glosario.store') }}" id="formGlosario" method="POST" class="modal-content-modern">
        @csrf
        <input type="hidden" name="_method" id="glosario-method" value="POST">
        <div class="modal-header-modern">
          <h5 class="modal-title-modern" id="modalGlosarioLabel">Crear término</h5>
          <button type="button" class="modal-close close-modal-glosario" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body-modern">
          <div class="form-group-modern">
            <label class="form-label">Letra</label>
            <input type="text" id="glosario-letra" name="letra" class="form-input-modern"
              placeholder="A" maxlength="5" required>
          </div>
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" id="glosario-titulo" name="titulo" class="form-input-modern"
              placeholder="Nombre del término" required>
          </div>
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea id="glosario-contenido" name="contenido" class="form-input-modern" rows="4"
              placeholder="Definición del término"></textarea>
          </div>
        </div>
        <div class="modal-footer-modern">
          <button type="button" class="btn-secondary-modern close-modal-glosario">Cerrar</button>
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
    min-height: 48px;
    padding: 12px 14px;
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-primary);
    font-size: 14px;
    line-height: 1.45;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.form-input-modern::placeholder {
    color: var(--text-muted);
}

.form-input-modern:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.12);
}

textarea.form-input-modern {
    min-height: 130px;
    resize: vertical;
}

.form-help-text {
    display: block;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 6px;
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

.preview-img {
    width: 100%;
    height: 200px;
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

.btn-primary-modern:active {
    transform: translateY(0);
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

.note-title {
    line-height: 1.6;
}

.note-title strong {
    font-weight: 600;
    color: var(--text-primary);
}

.checkbox-label-table {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin: 0;
}

.checkbox-input-table {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkbox-custom-table {
    position: relative;
    width: 24px;
    height: 24px;
    background: var(--surface-light);
    border: 2px solid var(--border-color);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.checkbox-input-table:checked ~ .checkbox-custom-table {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-custom-table::after {
    content: '';
    position: absolute;
    display: none;
    left: 7px;
    top: 3px;
    width: 6px;
    height: 11px;
    border: solid white;
    border-width: 0 2.5px 2.5px 0;
    transform: rotate(45deg);
}

.checkbox-input-table:checked ~ .checkbox-custom-table::after {
    display: block;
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

.letra-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;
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
    align-items: center;
}

.custom-modal-overlay.active {
    display: flex;
}

.custom-modal-dialog {
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    margin: 20px;
}

.modal-content-modern {
    background: var(--surface-light);
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.modal-header-modern {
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

.modal-body-modern {
    padding: 24px;
}

.modal-body-modern .form-group-modern:last-child {
    margin-bottom: 0;
}

#modalGlosario .form-label {
    color: var(--text-primary);
    font-weight: 600;
}

#modalGlosario .form-input-modern {
    background: #fbfbfb;
}

#modalGlosario .form-input-modern:focus {
    background: #fff;
}

.modal-footer-modern {
    padding: 20px 24px;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 12px;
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
function openGlosarioModal() {
    const modal = document.getElementById('modalGlosario');
    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('active'));
    document.body.style.overflow = 'hidden';
}

function closeGlosarioModal() {
    const modal = document.getElementById('modalGlosario');
    modal.classList.remove('active');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('click', function(e) {
    if (e.target.id === 'modalGlosario') closeGlosarioModal();
    if (e.target.closest('.close-modal-glosario')) closeGlosarioModal();
});

$(document).ready(function() {
    $('#summernote1').summernote({ height: 200 });
    $('#summernote2').summernote({ height: 200 });

    $('#table').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        }
    });

    $('#tableGlosario').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        },
        pageLength: 25
    });

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });

    document.addEventListener('change', function(event) {
        const input = event.target;
        if (input.classList.contains('nota-checkbox')) {
            guardarNota(input);
        }
    });

    const guardarNota = async (input) => {
        try {
            const d = new FormData();
            d.append('contentid', input.value);
            d.append('content_ckecked', input.checked);
            await axios.post('/admin/blog-academia/notas/post', d);
        } catch (error) {
            console.error(error);
        }
    }

    // Crear término
    document.getElementById('btn-crear-glosario').addEventListener('click', function() {
        const form = document.getElementById('formGlosario');
        form.action = "{{ route('blog.glosario.store') }}";
        document.getElementById('glosario-method').value = 'POST';
        document.getElementById('modalGlosarioLabel').textContent = 'Crear término';
        document.getElementById('glosario-letra').value = '';
        document.getElementById('glosario-titulo').value = '';
        document.getElementById('glosario-contenido').value = '';
        openGlosarioModal();
    });

    // Editar término
    document.querySelectorAll('.btn-editar-glosario').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const form = document.getElementById('formGlosario');
            form.action = "/admin/glosario/" + id;
            document.getElementById('glosario-method').value = 'PUT';
            document.getElementById('modalGlosarioLabel').textContent = 'Editar término';
            document.getElementById('glosario-letra').value = this.dataset.letra;
            document.getElementById('glosario-titulo').value = this.dataset.titulo;
            document.getElementById('glosario-contenido').value = this.dataset.contenido;
            openGlosarioModal();
        });
    });
});
</script>
@endpush
