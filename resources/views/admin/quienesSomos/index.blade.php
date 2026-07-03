@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div>
      <h1 class="page-title">Quienes Somos</h1>
      <p class="page-subtitle">Edita las secciones, premios y linea de tiempo de la pagina institucional.</p>
    </div>
  </div>

  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="form-section-card">
    @csrf
    <input type="hidden" name="section_id" value="7">
    <input type="hidden" name="id" value="{{ $section1->id }}">

    <div class="card-header-section">
      <h3 class="section-title">Hero principal</h3>
      <p class="section-hint">Texto principal, imagen de apertura e icono destacado.</p>
    </div>

    <div class="editor-grid">
      <div class="form-group-modern">
        <label class="form-label">Contenido</label>
        <textarea name="content1" id="summernote1" rows="8">{{ $section1->content1 }}</textarea>
      </div>

      <div class="media-stack">
        <div class="form-group-modern">
          <label class="form-label">Imagen principal</label>
          <div class="file-upload-wrapper">
            <input type="file" name="img1" id="img1" class="file-input" accept="image/*">
            <label for="img1" class="file-label">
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
            <img src="{{ asset($section1->img1) }}" class="preview-img" alt="Imagen principal">
          </div>
        @endif

        <div class="form-group-modern">
          <label class="form-label">Icono</label>
          <div class="file-upload-wrapper">
            <input type="file" name="icon" id="icon" class="file-input" accept="image/*">
            <label for="icon" class="file-label">
              <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text">Seleccionar icono</span>
            </label>
          </div>
          @error('icon')
            <p class="form-error">{{ $message }}</p>
          @enderror
        </div>

        @if ($section1->icon)
          <div class="icon-preview-card">
            <img src="{{ asset($section1->icon) }}" alt="Icono actual">
            <a href="{{ route('admin.content.delete-icon', ['content' => $section1->id]) }}"
               class="btn-danger-modern"
               onclick="return confirm('Eliminar este icono?')">
              Eliminar icono
            </a>
          </div>
        @endif
      </div>
    </div>

    <div class="form-actions">
      <button class="btn-primary-modern" type="submit">Guardar</button>
    </div>
  </form>

  @isset($section2s)
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Bloques informativos</h3>
        <p class="section-hint">Edita todos los bloques de contenido desde un mismo recuadro.</p>
      </div>

      <div class="info-blocks-stack">
        @foreach ($section2s as $key => $section2)
          <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="info-block-form">
        @csrf
        <input type="hidden" name="section_id" value="8">
        <input type="hidden" name="id" value="{{ $section2->id }}">

        <div class="info-block-header">
          <h4>Bloque informativo {{ $key + 1 }}</h4>
          <p class="section-hint">Titulo, descripcion e imagen de soporte.</p>
        </div>

        <div class="editor-grid">
          <div>
            <div class="form-group-modern">
              <label class="form-label">Titulo</label>
              <input type="text" name="content1" value="{{ $section2->content1 }}" class="form-input-modern" placeholder="Titulo">
            </div>
            <div class="form-group-modern">
              <label class="form-label">Descripcion</label>
              <textarea name="content2" id="summernote{{ $key + 2 }}" rows="8">{{ $section2->content2 }}</textarea>
            </div>
          </div>

          <div class="media-stack">
            <div class="form-group-modern">
              <label class="form-label">Imagen</label>
              <div class="file-upload-wrapper">
                <input type="file" name="img1" id="section2-img-{{ $key }}" class="file-input" accept="image/*">
                <label for="section2-img-{{ $key }}" class="file-label">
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
                <img src="{{ asset($section2->img1) }}" class="preview-img" alt="Bloque informativo">
              </div>
            @endif
          </div>
        </div>

        <div class="form-actions">
          <button class="btn-primary-modern" type="submit">Guardar</button>
        </div>
          </form>
        @endforeach
      </div>
    </div>
  @endisset

  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="form-section-card">
    @csrf
    <input type="hidden" name="section_id" value="9">
    <input type="hidden" name="id" value="{{ $section3->id }}">

    <div class="card-header-section">
      <h3 class="section-title">Seccion visual</h3>
      <p class="section-hint">Imagen y texto asociado.</p>
    </div>

    <div class="editor-grid">
      <div class="media-stack">
        <div class="form-group-modern">
          <label class="form-label">Imagen</label>
          <div class="file-upload-wrapper">
            <input type="file" name="img1" id="section3-img" class="file-input" accept="image/*">
            <label for="section3-img" class="file-label">
              <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text">Seleccionar imagen</span>
            </label>
          </div>
        </div>
        @if ($section3->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section3->img1) }}" class="preview-img" alt="Seccion visual">
          </div>
        @endif
      </div>

      <div>
        <div class="form-group-modern">
          <label class="form-label">Titulo</label>
          <input type="text" name="title1" value="{{ $section3->title1 }}" class="form-input-modern" placeholder="Ej: Por que [icono]?">
          <p class="field-hint">Usa [icono] para mostrar el logo en esa parte del titulo.</p>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Contenido</label>
          <textarea name="content1" id="summernote6" rows="8">{{ $section3->content1 }}</textarea>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn-primary-modern" type="submit">Guardar</button>
    </div>
  </form>

  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="form-section-card">
    @csrf
    <input type="hidden" name="section_id" value="10">
    <input type="hidden" name="id" value="{{ $section4->id }}">

    <div class="card-header-section">
      <h3 class="section-title">Textos institucionales</h3>
      <p class="section-hint">Dos columnas de contenido para la pagina.</p>
    </div>

    <div class="editor-grid">
      <div>
        <div class="form-group-modern">
          <label class="form-label">Titulo 1</label>
          <input type="text" name="title1" value="{{ $section4->title1 }}" class="form-input-modern" placeholder="Titulo de la primera columna">
        </div>

        <div class="form-group-modern">
          <label class="form-label">Contenido 1</label>
          <textarea name="content1" id="summernote7" rows="8">{{ $section4->content1 }}</textarea>
        </div>
      </div>

      <div>
        <div class="form-group-modern">
          <label class="form-label">Titulo 2</label>
          <input type="text" name="title2" value="{{ $section4->title2 }}" class="form-input-modern" placeholder="Titulo de la segunda columna">
        </div>

        <div class="form-group-modern">
          <label class="form-label">Contenido 2</label>
          <textarea name="content2" id="summernote8" rows="8">{{ $section4->content2 }}</textarea>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn-primary-modern" type="submit">Guardar</button>
    </div>
  </form>

  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="form-section-card">
    @csrf
    <input type="hidden" name="section_id" value="11">
    <input type="hidden" name="id" value="{{ $section5->id }}">

    <div class="card-header-section">
      <h3 class="section-title">Bloque destacado</h3>
      <p class="section-hint">Contenido destacado con imagen.</p>
    </div>

    <div class="editor-grid">
      <div>
        <div class="form-group-modern">
          <label class="form-label">Titulo</label>
          <input type="text" name="title1" value="{{ $section5->title1 }}" class="form-input-modern" placeholder="Titulo del bloque destacado">
        </div>

        <div class="form-group-modern">
          <label class="form-label">Contenido</label>
          <textarea name="content1" id="summernote9" rows="8">{{ $section5->content1 }}</textarea>
        </div>
      </div>

      <div class="media-stack">
        <div class="form-group-modern">
          <label class="form-label">Imagen</label>
          <div class="file-upload-wrapper">
            <input type="file" name="img1" id="section5-img" class="file-input" accept="image/*">
            <label for="section5-img" class="file-label">
              <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text">Seleccionar imagen</span>
            </label>
          </div>
        </div>
        @if ($section5->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section5->img1) }}" class="preview-img" alt="Bloque destacado">
          </div>
        @endif
      </div>
    </div>

    <div class="form-actions">
      <button class="btn-primary-modern" type="submit">Guardar</button>
    </div>
  </form>

  <div class="table-card">
    <div class="table-header">
      <div>
        <h3 class="table-title">Premios</h3>
        <p class="section-hint">Administra los premios mostrados en Quienes Somos.</p>
      </div>
      <button type="button" class="btn-primary-modern crear-premio">Crear premio</button>
    </div>

    <div class="table-wrapper">
      <table id="table" class="modern-table">
        <thead>
          <tr>
            <th>Titulo</th>
            <th>Contenido</th>
            <th>Seccion</th>
            <th>Imagen</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($section6s as $item)
            <tr>
              <td>{{ $item->title1 }}</td>
              <td><div class="table-content">{!! $item->content1 !!}</div></td>
              <td>{{ $item->content2 }}</td>
              <td>
                @if ($item->img1)
                  <img src="{{ asset($item->img1) }}" class="table-img" alt="Premio">
                @else
                  <span class="no-image">Sin imagen</span>
                @endif
              </td>
              <td>
                <div class="action-buttons">
                  <a href="{{ route('admin.content.delete', ['content' => $item]) }}"
                     class="btn-action-delete"
                     onclick="return confirm('Eliminar este premio?')"
                     title="Eliminar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </a>
                  <button type="button"
                          class="btn-action-edit editar-premio"
                          data-premio='@json($item)'
                          title="Editar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="form-section-card">
    @csrf
    <input type="hidden" name="section_id" value="13">
    <input type="hidden" name="id" value="{{ $section7->id }}">

    <div class="card-header-section">
      <h3 class="section-title">Linea de tiempo</h3>
      <p class="section-hint">Imagen utilizada para la linea de tiempo institucional.</p>
    </div>

    <div class="media-stack">
      <div class="form-group-modern">
        <label class="form-label">Imagen</label>
        <div class="file-upload-wrapper">
          <input type="file" name="img1" id="timeline-img" class="file-input" accept="image/*">
          <label for="timeline-img" class="file-label">
            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="17 8 12 3 7 8"></polyline>
              <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <span class="file-text">Seleccionar imagen</span>
          </label>
        </div>
      </div>
      @if ($section7->img1)
        <div class="image-preview-card image-preview-wide">
          <img src="{{ asset($section7->img1) }}" class="preview-img" alt="Linea de tiempo">
        </div>
      @endif
    </div>

    <div class="form-actions">
      <button class="btn-primary-modern" type="submit">Guardar</button>
    </div>
  </form>
</div>

<div class="custom-modal-overlay" id="premioModal" aria-hidden="true">
  <div class="custom-dialog">
    <form action="{{ route('admin.content.store') }}" id="formPremio" method="post" enctype="multipart/form-data" class="custom-panel">
      @csrf
      <input type="hidden" name="section_id" value="12">
      <input type="hidden" name="id" id="idPremio" value="">

      <div class="modal-header-modern">
        <div>
          <p class="modal-eyebrow">Premio</p>
          <h3 class="modal-title-modern" id="premioModalTitle">Crear premio</h3>
        </div>
        <button type="button" class="modal-close close-premio-modal" aria-label="Cerrar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>

      <div class="modal-body-modern">
        <div class="form-row">
          <div class="form-group-modern">
            <label class="form-label">Orden</label>
            <input type="text" id="order" name="order" class="form-input-modern">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Seccion</label>
            <input type="number" id="content2" name="content2" min="1" max="2" class="form-input-modern">
            <p class="field-hint">Usa 1 para mostrarlo en la card izquierda y 2 para mostrarlo en la card derecha.</p>
          </div>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Titulo</label>
          <input type="text" id="titlePremio" name="title1" class="form-input-modern" placeholder="Titulo del premio">
        </div>

        <div class="form-group-modern">
          <label class="form-label">Contenido</label>
          <textarea name="content1" id="summernote10" rows="8"></textarea>
        </div>

        <div class="form-group-modern">
          <label class="form-label">Imagen</label>
          <div class="file-upload-wrapper">
            <input type="file" name="img1" id="premio-img" class="file-input" accept="image/*">
            <label for="premio-img" class="file-label">
              <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text">Seleccionar imagen</span>
            </label>
          </div>
        </div>
      </div>

      <div class="modal-footer-modern">
        <button type="button" class="btn-secondary-modern close-premio-modal">Cerrar</button>
        <button type="submit" class="btn-primary-modern">Guardar</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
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

body { background: var(--bg-light); }

.modern-main-content {
  margin-left: 280px;
  padding: 100px 32px 32px;
  min-height: 100vh;
  background: var(--bg-light);
}

.content-header { margin-bottom: 32px; }
.page-title { font-size: 32px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px; letter-spacing: -0.5px; }
.page-subtitle { font-size: 15px; color: var(--text-secondary); margin: 0; }

.form-section-card,
.table-card {
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: var(--shadow-sm);
}

.form-section-card:hover,
.table-card:hover {
  border-color: rgba(188, 105, 53, 0.4);
  box-shadow: var(--shadow-md);
}

.card-header-section,
.table-header {
  margin-bottom: 24px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border-color);
}

.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
}

.section-title,
.table-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin: 0 0 6px;
  display: flex;
  align-items: center;
}

.section-title::before,
.table-title::before {
  content: '';
  width: 4px;
  height: 20px;
  background: var(--primary-color);
  border-radius: 2px;
  margin-right: 12px;
}

.section-hint { margin: 0; color: var(--text-muted); font-size: 13px; }
.field-hint { margin: 8px 0 0; color: var(--text-muted); font-size: 12px; }
.info-blocks-stack { display: flex; flex-direction: column; gap: 0; }
.info-block-form { padding: 24px 0; border-bottom: 1px solid var(--border-color); }
.info-block-form:first-child { padding-top: 0; }
.info-block-form:last-child { padding-bottom: 0; border-bottom: none; }
.info-block-header { margin-bottom: 20px; }
.info-block-header h4 { margin: 0 0 6px; color: var(--text-primary); font-size: 16px; font-weight: 700; }
.editor-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(320px, 0.9fr); gap: 24px; align-items: start; }
.media-stack { display: flex; flex-direction: column; gap: 16px; }
.form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
.form-group-modern { margin-bottom: 20px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.form-error { color: #dc2626; font-size: 13px; margin: 8px 0 0; }

.form-input-modern {
  width: 100%;
  min-height: 44px;
  padding: 10px 14px;
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  color: var(--text-primary);
  font-size: 14px;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-input-modern:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.file-upload-wrapper { position: relative; }
.file-input { position: absolute; opacity: 0; width: 0; height: 0; }
.file-label {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  min-height: 54px;
  padding: 14px 20px;
  background: rgba(188, 105, 53, 0.08);
  border: 2px dashed rgba(188, 105, 53, 0.35);
  border-radius: 8px;
  cursor: pointer;
  color: var(--text-secondary);
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s ease;
}

.file-label:hover { background: rgba(188, 105, 53, 0.14); border-color: var(--primary-color); color: var(--primary-color); }
.upload-icon { width: 22px; height: 22px; stroke-width: 2; }

.image-preview-card,
.icon-preview-card {
  background: var(--bg-light);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 10px;
}

.preview-img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 6px;
  display: block;
}

.image-preview-wide .preview-img { height: auto; max-height: 420px; object-fit: contain; background: #fff; }
.icon-preview-card { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.icon-preview-card img { width: 92px; height: 92px; object-fit: contain; background: #fff; border-radius: 6px; padding: 8px; }

.form-actions { display: flex; justify-content: flex-end; margin-top: 20px; }
.btn-primary-modern,
.btn-secondary-modern,
.btn-danger-modern {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 42px;
  padding: 10px 20px;
  border-radius: 8px;
  border: 1px solid transparent;
  cursor: pointer;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
}

.btn-primary-modern { background: var(--primary-color); color: #fff; box-shadow: 0 2px 8px rgba(188, 105, 53, 0.2); }
.btn-primary-modern:hover { background: var(--primary-hover); color: #fff; transform: translateY(-1px); }
.btn-secondary-modern { background: #fff; color: var(--text-secondary); border-color: var(--border-color); }
.btn-secondary-modern:hover { background: var(--bg-light); color: var(--text-primary); }
.btn-danger-modern { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
.btn-danger-modern:hover { background: #fecaca; color: #7f1d1d; }

.table-wrapper { overflow-x: auto; }
.modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.modern-table thead th { background: var(--bg-light); color: var(--text-secondary); font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 16px; border-bottom: 2px solid var(--border-color); text-align: left; }
.modern-table tbody td { padding: 16px; border-bottom: 1px solid var(--border-color); color: var(--text-primary); font-size: 14px; vertical-align: middle; }
.table-content { max-width: 560px; color: var(--text-secondary); line-height: 1.45; }
.table-img { width: 120px; height: 82px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); }
.no-image { color: var(--text-muted); font-size: 13px; }
.action-buttons { display: flex; gap: 8px; align-items: center; }
.btn-action-edit,
.btn-action-delete {
  width: 36px;
  height: 36px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  border: 1px solid var(--border-color);
  background: #fff;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none;
}
.btn-action-edit { color: var(--primary-color); }
.btn-action-delete { color: #ef4444; }
.btn-action-edit:hover { background: rgba(188, 105, 53, 0.1); border-color: var(--primary-color); }
.btn-action-delete:hover { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; }
.btn-action-edit svg,
.btn-action-delete svg { width: 18px; height: 18px; stroke-width: 2; }

.custom-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(0, 0, 0, 0.48);
}

.custom-modal-overlay.active { display: flex; }
.custom-dialog { width: min(720px, 100%); max-height: 92vh; overflow-y: auto; }
.custom-panel { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22); }
.modal-header-modern,
.modal-footer-modern { padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px; border-bottom: 1px solid var(--border-color); }
.modal-footer-modern { justify-content: flex-end; border-bottom: none; border-top: 1px solid var(--border-color); }
.modal-body-modern { padding: 24px; }
.modal-eyebrow { margin: 0 0 4px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.6px; }
.modal-title-modern { margin: 0; color: var(--text-primary); font-size: 20px; font-weight: 700; }
.modal-close { width: 34px; height: 34px; border: none; background: transparent; color: var(--text-muted); border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.modal-close:hover { background: var(--bg-light); color: var(--text-primary); }
.modal-close svg { width: 20px; height: 20px; stroke-width: 2; }

.note-editor.note-frame { border: 1px solid var(--border-color) !important; border-radius: 8px !important; overflow: hidden; }
.note-toolbar { background: var(--bg-light) !important; border-bottom: 1px solid var(--border-color) !important; }
.note-editable { background: #fff !important; color: var(--text-primary) !important; min-height: 160px; }

@media (max-width: 1024px) {
  .modern-main-content { margin-left: 0; padding: 90px 16px 24px; }
  .editor-grid { grid-template-columns: 1fr; }
}

@media (max-width: 680px) {
  .form-section-card,
  .table-card { padding: 18px; }
  .table-header { align-items: flex-start; flex-direction: column; }
  .form-row { grid-template-columns: 1fr; }
  .icon-preview-card { flex-direction: column; align-items: flex-start; }
  .btn-primary-modern,
  .btn-secondary-modern { width: 100%; }
  .form-actions { justify-content: stretch; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('textarea[id^="summernote"]').forEach(function(editor) {
      if (typeof $ === 'undefined' || !$.fn.summernote) return;

      $('#' + editor.id).summernote({
        height: editor.id === 'summernote10' ? 220 : 180,
        toolbar: [
          ['style', ['bold', 'italic', 'underline', 'clear']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['insert', ['link']],
          ['view', ['codeview']]
        ]
      });
    });

    if (typeof DataTable !== 'undefined' && document.getElementById('table')) {
      new DataTable('#table', {
        language: {
          url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json'
        }
      });
    } else if (typeof $ !== 'undefined' && $.fn.DataTable && document.getElementById('table')) {
      $('#table').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json'
        }
      });
    }

    document.querySelectorAll('.file-input').forEach(function(input) {
      input.addEventListener('change', function() {
        const label = input.closest('.file-upload-wrapper')?.querySelector('.file-text');
        if (label) label.textContent = input.files.length ? input.files[0].name : 'Seleccionar archivo';
      });
    });

    const modal = document.getElementById('premioModal');
    const formPremio = document.getElementById('formPremio');
    const title = document.getElementById('premioModalTitle');
    const idPremio = document.getElementById('idPremio');
    const content2 = document.getElementById('content2');
    const order = document.getElementById('order');
    const titlePremio = document.getElementById('titlePremio');

    function openPremioModal() {
      modal?.classList.add('active');
      modal?.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }

    function closePremioModal() {
      modal?.classList.remove('active');
      modal?.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    document.querySelectorAll('.crear-premio').forEach(function(button) {
      button.addEventListener('click', function() {
        formPremio.reset();
        idPremio.value = '';
        content2.value = '';
        order.value = '';
        titlePremio.value = '';
        title.textContent = 'Crear premio';
        if (typeof $ !== 'undefined' && $.fn.summernote) $('#summernote10').summernote('code', '');
        openPremioModal();
      });
    });

    document.querySelectorAll('.editar-premio').forEach(function(button) {
      button.addEventListener('click', function() {
        const premio = JSON.parse(button.dataset.premio || '{}');
        idPremio.value = premio.id || '';
        content2.value = premio.content2 || '';
        order.value = premio.order || '';
        titlePremio.value = premio.title1 || '';
        title.textContent = 'Editar premio';
        if (typeof $ !== 'undefined' && $.fn.summernote) $('#summernote10').summernote('code', premio.content1 || '');
        openPremioModal();
      });
    });

    document.querySelectorAll('.close-premio-modal').forEach(function(button) {
      button.addEventListener('click', closePremioModal);
    });

    modal?.addEventListener('click', function(event) {
      if (event.target === modal) closePremioModal();
    });

    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') closePremioModal();
    });
  });
</script>
@endpush
