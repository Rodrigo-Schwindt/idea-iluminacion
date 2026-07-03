@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h2 class="page-title">Dónde Comprar</h2>
    <p class="page-subtitle">Gestiona las secciones de la página Dónde Comprar</p>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Sección 1</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="97">
      <input type="hidden" name="id" value="{{$section1->id}}">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title1" value="{{$section1->title1}}" class="form-control" placeholder="Título de la sección">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea name="content1" id="summernote1" cols="30" rows="5">{{$section1->content1}}</textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="img1" class="form-control">
          </div>
          @if ($section1->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section1->img1) }}" class="preview-img">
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
      <input type="hidden" name="section_id" value="98">
      <input type="hidden" name="id" value="{{$section2->id}}">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título</label>
            <input type="text" name="title1" value="{{$section2->title1}}" class="form-control" placeholder="Título de la sección">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea name="content1" id="summernote2" cols="30" rows="5">{{$section2->content1}}</textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="img1" class="form-control">
          </div>
          @if ($section2->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section2->img1) }}" class="preview-img">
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

.image-preview-card {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 8px;
    margin-bottom: 16px;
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
<script>
$(document).ready(function() {
    $('#summernote1').summernote({ height: 200 });
    $('#summernote2').summernote({ height: 200 });
});
</script>
@endpush
