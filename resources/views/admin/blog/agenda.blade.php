@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Gestión de Blog</h1>
    <p class="page-subtitle">Administra las secciones y contenido del blog</p>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Banner Principal</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="19">
      <input type="hidden" name="id" value="{{$section1->id}}">
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title1" value="{{$section1->title1}}" class="form-input-modern" placeholder="Título del banner">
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
                                        <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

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
      <h3 class="section-title">Título Sección 1</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="20">
      <input type="hidden" name="id" value="{{$section2->id}}">
      
      <div class="form-group-modern">
        <label class="form-label">Título</label>
        <input type="text" name="content1" value="{{$section2->content1}}" class="form-input-modern" 
          placeholder="Título de la sección">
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
      <h3 class="table-title">{{$section2->content1}}</h3>
      <button type="button" class="btn-primary-modern crear-content" data-modal="modalContent">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear
      </button>
    </div>

    <div class="table-wrapper">
      <table id="table" class="modern-table">
        <thead>
          <tr>
            <th>Título</th>
            <th>Imagen</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($section3s as $item)
          <tr>
            <td>
              <div class="content-cell">
                <strong>{{$item->content1}}</strong>
                <p>{{$item->content2}}</p>
              </div>
            </td>
            <td>
              @if ($item->img1)
              <img src="{{ asset($item->img1) }}" class="table-img" alt="">
              @else
              <div class="no-image-small">Sin imagen</div>
              @endif
            </td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-content" data-content="{{$item}}"
                  data-modal="modalContent">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <a href="{{ route('admin.content.delete', ['content'=>$item]) }}" class="btn-action-delete"
                  onclick="return confirm('¿Eliminar este elemento?')">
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

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Título Sección 2</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="22">
      <input type="hidden" name="id" value="{{$section4->id}}">
      
      <div class="form-group-modern">
        <label class="form-label">Título</label>
        <input type="text" name="content1" value="{{$section4->content1}}" class="form-input-modern" 
          placeholder="Título de la sección">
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
      <h3 class="table-title">{{$section4->content1}}</h3>
      <button type="button" class="btn-primary-modern crear-content2" data-modal="modalContent2">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Crear
      </button>
    </div>

    <div class="table-wrapper">
      <table id="table2" class="modern-table">
        <thead>
          <tr>
            <th>Título</th>
            <th>Fecha</th>
            <th>Imagen</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($section5s as $item)
          <tr>
            <td>
              <div class="content-cell">
                <strong>{{$item->content1}}</strong>
                <p>{{$item->content2}}</p>
              </div>
            </td>
            <td>
              <span class="date-badge">{{$item->content3}}</span>
            </td>
            <td>
              @if ($item->img1)
              <img src="{{ asset($item->img1) }}" class="table-img" alt="">
              @else
              <div class="no-image-small">Sin imagen</div>
              @endif
            </td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-content2" data-content="{{$item}}"
                  data-modal="modalContent2">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <a href="{{ route('admin.content.delete', ['content'=>$item]) }}" class="btn-action-delete"
                  onclick="return confirm('¿Eliminar este elemento?')">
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

  <div class="custom-modal-overlay" id="modalContent">
    <div class="custom-modal-dialog">
      <form action="{{ route('admin.content.store') }}" id="formcontent" method="post" enctype="multipart/form-data"
        class="modal-content-modern">
        <div class="modal-header-modern">
          <h5 class="modal-title-modern" id="modalContentLabel">Crear/Editar Contenido</h5>
          <button type="button" class="modal-close close-modal" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body-modern">
          @csrf
          <input type="hidden" name="section_id" value="21">
          <input type="hidden" name="id" id="idContent" value="">

          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="number" id="order" name="order" class="form-input-modern" min="1">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" id="content1" name="content1" class="form-input-modern"
              placeholder="Título del contenido">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Descripción</label>
            <input type="text" id="content2" name="content2" class="form-input-modern"
              placeholder="Descripción">
          </div>

          <div class="form-group-modern">
            <label class="form-label">URL</label>
            <input type="text" id="content3" name="content3" class="form-input-modern"
              placeholder="https://...">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="img1" class="form-input-modern">
                                      <small class="form-help-text">Tamaño recomendado: 1000×1200px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

          </div>
        </div>
        <div class="modal-footer-modern">
          <button type="button" class="btn-secondary-modern close-modal">Cerrar</button>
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

  <div class="custom-modal-overlay" id="modalContent2">
    <div class="custom-modal-dialog">
      <form action="{{ route('admin.content.store') }}" id="2formcontent" method="post" enctype="multipart/form-data"
        class="modal-content-modern">
        <div class="modal-header-modern">
          <h5 class="modal-title-modern" id="modalContent2Label">Crear/Editar Contenido</h5>
          <button type="button" class="modal-close close-modal" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body-modern">
          @csrf
          <input type="hidden" name="section_id" value="23">
          <input type="hidden" name="id" id="2idContent" value="">

          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="number" id="2order" name="order" class="form-input-modern" min="1">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" id="2content1" name="content1" class="form-input-modern"
              placeholder="Título del contenido">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Descripción</label>
            <input type="text" id="2content2" name="content2" class="form-input-modern"
              placeholder="Descripción">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Fecha</label>
            <input type="date" id="2content3" name="content3" class="form-input-modern">
          </div>

          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="img1" class="form-input-modern">
                                      <small class="form-help-text">Tamaño recomendado: 1000×1200 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

          </div>
        </div>
        <div class="modal-footer-modern">
          <button type="button" class="btn-secondary-modern close-modal">Cerrar</button>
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
}

.content-cell strong {
    font-weight: 600;
    color: var(--text-primary);
    display: block;
    margin-bottom: 4px;
}

.content-cell p {
    margin: 0;
    color: var(--text-secondary);
}

.table-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.no-image-small {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-light);
    border: 1px dashed var(--border-color);
    border-radius: 8px;
    font-size: 11px;
    color: var(--text-muted);
}

.date-badge {
    display: inline-block;
    padding: 6px 12px;
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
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
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.custom-modal-overlay.active {
    display: flex;
    opacity: 1;
}

.custom-modal-dialog {
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    margin: 20px;
    transform: translateY(-20px);
    transition: transform 0.3s ease;
}

.custom-modal-overlay.active .custom-modal-dialog {
    transform: translateY(0);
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

.modal-footer-modern {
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
function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('active'));
    document.body.style.overflow = 'hidden';
}

function closeModal(el) {
    const modal = el.closest('.custom-modal-overlay');
    if (!modal) return;
    modal.classList.remove('active');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
    document.body.style.overflow = '';
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('custom-modal-overlay')) {
        closeModal(e.target);
    }
    const closeBtn = e.target.closest('.close-modal');
    if (closeBtn) {
        closeModal(closeBtn);
    }
});

$(document).ready(function() {
    $('#summernote1').summernote({ height: 200 });

    $('#table').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        }
    });

    $('#table2').DataTable({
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

    $('.crear-content').click(function(e) {
        document.getElementById("formcontent").reset();
        document.getElementById('idContent').value = '';
        document.getElementById('modalContentLabel').textContent = 'Crear Contenido';
        openModal('modalContent');
    });

    $('.editar-content').click(function(e) {
        const content = JSON.parse(e.target.closest('button').dataset.content);
        document.getElementById('modalContentLabel').textContent = 'Editar Contenido';
        document.getElementById('idContent').value = content.id;
        document.getElementById('order').value = content.order;
        document.getElementById('content1').value = content.content1;
        document.getElementById('content2').value = content.content2;
        document.getElementById('content3').value = content.content3;
        openModal('modalContent');
    });

    $('.crear-content2').click(function(e) {
        document.getElementById("2formcontent").reset();
        document.getElementById('2idContent').value = '';
        document.getElementById('modalContent2Label').textContent = 'Crear Contenido';
        openModal('modalContent2');
    });

    $('.editar-content2').click(function(e) {
        const content = JSON.parse(e.target.closest('button').dataset.content);
        document.getElementById('modalContent2Label').textContent = 'Editar Contenido';
        document.getElementById('2idContent').value = content.id;
        document.getElementById('2order').value = content.order;
        document.getElementById('2content1').value = content.content1;
        document.getElementById('2content2').value = content.content2;
        document.getElementById('2content3').value = content.content3;
        openModal('modalContent2');
    });
});
</script>
@endpush