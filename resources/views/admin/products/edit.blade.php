@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div class="header-with-action">
      <div>
        <h1 class="page-title">Editar Producto</h1>
        <p class="page-subtitle">{{ $product->code }} — {{ $product->name }}</p>
      </div>
      <a href="{{ route('admin.products.index') . (request('_back_query') ? '?' . request('_back_query') : '') }}" class="btn-secondary-modern">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Volver
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert-modern alert-error-modern">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="18" height="18" style="flex-shrink:0">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
      </svg>
      <ul style="margin:0; padding-left: 16px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="product-edit-form" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="_back_query" value="{{ request('_back_query') }}">

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Información de Pimcore</h3>
        <span class="section-badge">Solo lectura</span>
      </div>
      <div class="info-grid">
        <div class="info-block">
          <span class="info-label">Código</span>
          <span class="info-value">{{ $product->code }}</span>
        </div>
        <div class="info-block">
          <span class="info-label">Categoría</span>
          <span class="info-value">{{ $product->category ?? '—' }}</span>
        </div>
        <div class="info-block">
          <span class="info-label">Marca</span>
          <span class="info-value">{{ $product->brand ?? '—' }}</span>
        </div>
        <div class="info-block">
          <span class="info-label">Precio</span>
          <span class="info-value">${{ number_format($product->price, 2) }}</span>
        </div>
        @if(isset($product->pimcore_data['texLDP']))
        <div class="info-block info-block-wide">
          <span class="info-label">Descripción original</span>
          <span class="info-value info-value-muted">{{ Str::limit($product->pimcore_data['texLDP'], 200) }}</span>
        </div>
        @endif
      </div>
    </div>

    @if($product->pimcore_image_url)
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Imagen de Pimcore</h3>
        <span class="section-badge">Solo lectura</span>
      </div>
      <div class="two-col-grid">
        <div>
          <img src="{{ $product->pimcore_image_url }}" class="pimcore-image-preview" alt="{{ $product->name }}">
        </div>
        <div style="display:flex; flex-direction:column; gap:16px;">
          <div class="info-block">
            <span class="info-label">Archivo</span>
            <span class="info-value">{{ $product->pimcore_image_filename }}</span>
          </div>
          <div class="info-block">
            <span class="info-label">URL</span>
            <a href="{{ $product->pimcore_image_url }}" target="_blank" class="link-modern">Ver imagen completa</a>
          </div>
          <div class="info-note">
            Esta es la imagen original de Pimcore. Puedes subir una imagen personalizada que la reemplazará en el frontend.
          </div>
        </div>
      </div>
    </div>
    @endif

    @if($product->isPadre() && $childColorGroups->isNotEmpty())
    <div class="form-section-card color-variant-card">
      <div class="card-header-section">
        <h3 class="section-title">Imágenes de Color (variantes)</h3>
        <span class="section-badge">{{ $childColorGroups->count() }} colores · {{ $childColorGroups->sum('count') }} variantes</span>
      </div>
      <div class="info-note" style="margin-bottom: 20px;">
        Subí una imagen por color y se aplicará automáticamente a <strong>todos los productos hijos</strong> que compartan ese color.
      </div>
      <div class="color-bulk-grid">
        @foreach($childColorGroups as $group)
        <div class="color-bulk-card">
          <input type="hidden" name="color_map[{{ $group->slug }}]" value="{{ $group->color }}">
          <div class="color-bulk-header">
            <span class="color-chip" style="font-size:12px; padding: 3px 10px;">{{ $group->color }}</span>
            <span class="color-bulk-count">{{ $group->count }} {{ $group->count == 1 ? 'producto' : 'productos' }}</span>
            @if($group->current_image)
              <span class="color-img-dot dot-ok" title="Tiene imagen">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </span>
            @else
              <span class="color-img-dot dot-warn" title="Sin imagen">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
              </span>
            @endif
          </div>
          @if($group->current_image)
            <div class="image-preview-card" style="margin: 10px 0;">
              <img src="{{ asset($group->current_image) }}" alt="{{ $group->color }}" style="width:100%; height:130px; object-fit:cover; border-radius:6px;">
            </div>
            <label for="remove_color_{{ $group->slug }}" class="checkbox-label-inline" style="margin-bottom: 10px;">
              <input type="checkbox" id="remove_color_{{ $group->slug }}" name="remove_color_images[{{ $group->slug }}]" class="checkbox-input-inline" value="1">
              <span class="checkbox-custom-inline" style="border-color:#ef4444;"></span>
              <span class="checkbox-text" style="color:#ef4444; font-size:12px;">Eliminar de todos</span>
            </label>
          @endif
          <div class="file-upload-wrapper">
            <input type="file" name="color_images[{{ $group->slug }}]" id="color_img_{{ $group->slug }}" class="file-input bulk-file-input" accept="image/*">
            <label for="color_img_{{ $group->slug }}" class="file-label file-label-color" style="padding: 12px 16px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;stroke-width:2;flex-shrink:0;">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text" style="font-size:12px;">{{ $group->current_image ? 'Cambiar imagen' : 'Subir imagen' }}</span>
            </label>
          </div>
          <small class="form-help-text" style="font-size:10px;">500×500 px · JPG, PNG, WEBP · Máx. 3 MB</small>
        </div>
        @endforeach
      </div>
    </div>
    @else
    @php $productColor = $product->pimcore_data['color'] ?? null; @endphp
    <div class="form-section-card color-variant-card">
      <div class="card-header-section">
        <h3 class="section-title">Imagen de Variante de Color</h3>
        @if($productColor)
          <span class="color-chip">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="14" height="14"><circle cx="12" cy="12" r="10"></circle></svg>
            {{ $productColor }}
          </span>
        @else
          <span class="section-badge">Sin color definido en Pimcore</span>
        @endif
      </div>
      <div class="info-note" style="margin-bottom: 20px;">
        Esta imagen se usará como foto principal de esta variante de color y tiene prioridad sobre la imagen de Pimcore y la imagen personalizada.
      </div>
      <div class="two-col-grid">
        <div class="form-group-modern" style="margin-bottom:0;">
          <label for="color_image" class="form-label">Subir imagen de color</label>
          <div class="file-upload-wrapper">
            <input type="file" name="color_image" id="color_image" class="file-input" accept="image/*">
            <label for="color_image" class="file-label file-label-color">
              <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="file-text">Seleccionar imagen</span>
            </label>
          </div>
          <small class="form-help-text">Tamaño recomendado: 500×500 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
        </div>
        <div class="form-group-modern" style="margin-bottom:0;">
          @if($product->color_image)
            <p class="form-label">Imagen de color actual</p>
            <div class="image-preview-card">
              <img src="{{ asset($product->color_image) }}" class="preview-img-large" alt="{{ $productColor ?? $product->name }}">
            </div>
            <label for="remove_color_image" class="checkbox-label-inline" style="margin-top: 12px;">
              <input type="checkbox" id="remove_color_image" name="remove_color_image" class="checkbox-input-inline" value="1">
              <span class="checkbox-custom-inline"></span>
              <span class="checkbox-text" style="color: #ef4444;">Eliminar imagen de color</span>
            </label>
          @else
            <p class="form-label">Imagen de color actual</p>
            <div class="info-note">
              Sin imagen de color. Se mostrará la imagen de Pimcore o la imagen personalizada.
            </div>
          @endif
        </div>
      </div>
    </div>
    @endif

    <div style="display:none">
      <div class="form-section-card">
        <div class="card-header-section">
          <h3 class="section-title">Personalización</h3>
        </div>

        <div class="form-group-modern">
          <label for="custom_title" class="form-label">Título Personalizado</label>
          <input type="text" id="custom_title" name="custom_title" class="form-input-modern"
            value="{{ old('custom_title', $product->custom_title) }}"
            placeholder="{{ $product->name }}">
          <small class="form-help-text">Título original de Pimcore: <strong>{{ $product->name }}</strong></small>
        </div>

        <div class="form-group-modern">
          <label for="summernote1" class="form-label">Descripción Personalizada</label>
          <textarea name="custom_description" id="summernote1" class="form-input-modern" rows="6"
            placeholder="Escribe la descripción personalizada del producto...">{{ old('custom_description', $product->custom_description) }}</textarea>
          @if(isset($product->pimcore_data['texLDP']))
            <small class="form-help-text">Descripción original: {{ Str::limit($product->pimcore_data['texLDP'], 120) }}</small>
          @endif
        </div>

        <div class="two-col-grid">
          <div class="form-group-modern">
            <label for="custom_image" class="form-label">Imagen Personalizada</label>
            <div class="file-upload-wrapper">
              <input type="file" name="custom_image" id="custom_image" class="file-input" accept="image/*">
              <label for="custom_image" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="file-text">Seleccionar imagen</span>
              </label>
            </div>
            <small class="form-help-text">Tamaño recomendado: 500×500 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
          </div>

          <div class="form-group-modern">
            @if($product->custom_image)
              <p class="form-label">Imagen actual</p>
              <div class="image-preview-card">
                <img src="{{ asset('storage/' . $product->custom_image) }}" class="preview-img-large" alt="{{ $product->name }}">
              </div>
              <label for="remove_image" class="checkbox-label-inline" style="margin-top: 12px;">
                <input type="checkbox" id="remove_image" name="remove_image" class="checkbox-input-inline" value="1">
                <span class="checkbox-custom-inline"></span>
                <span class="checkbox-text" style="color: #ef4444;">Eliminar imagen actual</span>
              </label>
            @else
              <p class="form-label">Imagen actual</p>
              <div class="info-note">
                No hay imagen personalizada. Se usará la imagen de Pimcore si existe.
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    @if($product->isPadre())
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Orden en el front</h3>
      </div>
      <div style="max-width:220px;">
        <label style="display:block; font-size:13px; font-weight:500; color:#6b6b6b; margin-bottom:6px;">Código de orden (ej: AA, AB, AAA)</label>
        <input type="text" name="sort_order" id="sort_order"
          value="{{ old('sort_order', $product->sort_order) }}"
          maxlength="10"
          placeholder="—"
          style="width:100%; padding:10px 14px; border:1px solid #e5e7eb; border-radius:8px; font-size:14px; font-weight:600; letter-spacing:2px; text-transform:uppercase;"
          oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '')">
        <p style="font-size:12px; color:#9ca3af; margin-top:6px;">Solo letras A-Z. Los productos con orden aparecen primero. Sin valor = al final.</p>
      </div>
    </div>
    @endif

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Estado y disponibilidad</h3>
      </div>
      <div style="display: flex; flex-direction: column; gap: 12px;">
        <label for="is_active" class="checkbox-label-inline">
          <input type="checkbox" id="is_active" name="is_active" class="checkbox-input-inline" value="1"
            {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
          <span class="checkbox-custom-inline"></span>
          <span class="checkbox-text">Producto activo</span>
        </label>
        @if($product->oculto_por_jerarquia)
          @php $ancestroOculto = \App\Support\OcultamientoJerarquico::ancestroOculto($product); @endphp
          <div style="background: #FFF4E5; border-left: 3px solid #BC6935; padding: 10px 12px; border-radius: 4px; font-size: 13px; color: #5a3a1a;">
            Oculto automáticamente porque
            @if($ancestroOculto)
              <a href="{{ route('admin.products.edit', $ancestroOculto) }}" style="color: #BC6935; font-weight: 600;">{{ $ancestroOculto->display_title }}</a>
            @else
              un producto superior
            @endif
            está inactivo. Para mostrarlo, activá ese producto.
          </div>
        @endif
        <label for="disponible" class="checkbox-label-inline">
          <input type="checkbox" id="disponible" name="disponible" class="checkbox-input-inline disponible-check" value="1"
            {{ old('disponible', $product->disponible ?? true) ? 'checked' : '' }}>
          <span class="checkbox-custom-inline disponible-custom"></span>
          <span class="checkbox-text">Disponible para la venta</span>
        </label>
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('admin.products.index') . (request('_back_query') ? '?' . request('_back_query') : '') }}" class="btn-secondary-modern">Cancelar</a>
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

  <div style="display:none">
    <div class="form-section-card">
      <div class="card-header-section collapsible-header">
        <h3 class="section-title">Datos de Pimcore</h3>
        <button type="button" class="toggle-btn" id="toggleBtn" onclick="togglePimcoreData()">
          <svg id="toggleIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="transition: transform 0.3s ease;">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
          Ver datos
        </button>
      </div>
      <div id="pimcore-data" style="display:none; margin-top: 16px;">
        <pre class="data-pre">{{ json_encode($product->pimcore_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
      </div>
    </div>
  </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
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
}

body { background: var(--bg-light); }

.modern-main-content {
    margin-left: 280px;
    padding: 100px 32px 32px;
    min-height: 100vh;
    background: var(--bg-light);
}

.content-header { margin-bottom: 32px; }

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

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

.alert-modern {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 24px;
}

.alert-error-modern {
    background: rgba(239, 68, 68, 0.08);
    color: #dc2626;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.form-section-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-sm);
}

.card-header-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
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

.section-badge {
    display: inline-block;
    padding: 4px 10px;
    background: var(--bg-light);
    color: var(--text-muted);
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.info-block {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.info-block-wide {
    grid-column: 1 / -1;
}

.info-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
}

.info-value {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
}

.info-value-muted {
    color: var(--text-secondary);
    font-weight: 400;
}

.two-col-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.pimcore-image-preview {
    width: 100%;
    max-height: 320px;
    object-fit: contain;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: var(--bg-light);
    padding: 8px;
}

.link-modern {
    color: var(--primary-color);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.link-modern:hover {
    text-decoration: underline;
}

.info-note {
    padding: 12px 16px;
    background: rgba(188, 105, 53, 0.06);
    border: 1px solid rgba(188, 105, 53, 0.15);
    border-radius: 8px;
    font-size: 13px;
    color: var(--text-secondary);
    line-height: 1.5;
}

.form-group-modern { margin-bottom: 24px; }

.form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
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
    box-sizing: border-box;
    font-family: inherit;
}

.form-input-modern:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

textarea.form-input-modern { resize: vertical; line-height: 1.6; }

.form-help-text {
    display: block;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 6px;
}

.file-upload-wrapper { position: relative; margin-bottom: 8px; }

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
    padding: 20px 24px;
    background: rgba(188, 105, 53, 0.05);
    border: 2px dashed rgba(188, 105, 53, 0.3);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--text-secondary);
}

.file-label:hover {
    background: rgba(188, 105, 53, 0.1);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.upload-icon {
    width: 24px;
    height: 24px;
    stroke-width: 2;
    transition: transform 0.3s ease;
}

.file-label:hover .upload-icon { transform: translateY(-3px); }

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
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
}

.checkbox-label-inline {
    display: flex;
    align-items: center;
    cursor: pointer;
    gap: 0;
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

.checkbox-input-inline:checked ~ .checkbox-custom-inline::after { display: block; }

.checkbox-text {
    font-size: 14px;
    color: var(--text-primary);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
}

.toggle-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: var(--bg-light);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.toggle-btn svg {
    width: 16px;
    height: 16px;
    stroke-width: 2;
}

.toggle-btn:hover {
    background: var(--surface-light);
    color: var(--text-primary);
}

.data-pre {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 20px;
    font-size: 12px;
    line-height: 1.6;
    max-height: 400px;
    overflow-y: auto;
    color: var(--text-primary);
    margin: 0;
}

.note-editable { background-color: white; }

.checkbox-input-inline.disponible-check:checked ~ .disponible-custom {
    background: #16a34a;
    border-color: #16a34a;
}

.color-variant-card {
    border-color: rgba(188, 105, 53, 0.25);
    background: linear-gradient(135deg, rgba(188, 105, 53, 0.02) 0%, var(--surface-light) 100%);
}

.color-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
    border: 1px solid rgba(188, 105, 53, 0.25);
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.file-label-color {
    background: rgba(188, 105, 53, 0.05);
    border-color: rgba(188, 105, 53, 0.25);
}

@media (max-width: 768px) {
    .modern-main-content { margin-left: 0; padding: 90px 16px 16px; }
    .page-title { font-size: 24px; }
    .header-with-action { flex-direction: column; align-items: stretch; }
    .info-grid { grid-template-columns: 1fr 1fr; }
    .two-col-grid { grid-template-columns: 1fr; }
    .form-section-card { padding: 16px; }
    .form-actions { flex-direction: column; }
    .btn-primary-modern, .btn-secondary-modern { justify-content: center; }
}
.color-bulk-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
    margin-top: 4px;
}
.color-bulk-card {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.color-bulk-header {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.color-bulk-count {
    font-size: 12px;
    color: var(--text-muted);
    margin-left: auto;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote1').summernote({
        height: 200,
        placeholder: 'Escribe la descripción personalizada del producto...',
        toolbar: [
            ['style', ['bold', 'underline', 'clear']],
            ['para', ['ul', 'ol']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).closest('.file-upload-wrapper').find('.file-text').text(fileName);
        }
    });
});

function togglePimcoreData() {
    const panel = document.getElementById('pimcore-data');
    const icon = document.getElementById('toggleIcon');
    const isOpen = panel.style.display !== 'none';
    panel.style.display = isOpen ? 'none' : 'block';
    icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>
@endpush
