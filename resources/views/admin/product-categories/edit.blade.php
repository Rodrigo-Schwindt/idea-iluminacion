@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <form action="{{ route('admin.product-categories.update', $productCategory) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="content-header">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h2 class="page-title">Editar Categoría: {{ $productCategory->name }}</h2>
          <p class="page-subtitle">Configura el contenido y diseño para esta familia de productos</p>
        </div>
        <div class="col-md-4 text-right">
          <a href="{{ route('admin.product-categories.index') }}" class="btn-secondary-modern">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Volver
          </a>
        </div>
      </div>
    </div>

    @if ($errors->any())
      <div class="alert-modern error mb-4">
        <div class="alert-content">
          <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    @if($sections['category_banner'] ?? false)
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Banner & Información Principal</h3>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título de Categoría</label>
            <input type="text" name="category_title" class="form-control-modern" value="{{ old('category_title', $productCategory->category_title) }}">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen Banner</label>
            <div class="file-upload-wrapper">
              <input type="file" name="category_banner" class="file-input" id="banner_input" accept="image/*">
              <label for="banner_input" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="file-text">Seleccionar Banner</span>
              </label>
            </div>
            <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
            @if($productCategory->category_banner)
              <input type="hidden" name="delete_category_banner" value="0" id="del_category_banner">
              <div class="image-preview-card" id="preview_category_banner">
                <button type="button" class="delete-current-img" onclick="deleteCurrentImage('category_banner')">&times;</button>
                <img src="{{ asset($productCategory->category_banner) }}" class="preview-img">
              </div>
            @endif
          </div>
        </div>
        <div class="col-12">
          <div class="form-group-modern">
            <label class="form-label">Descripción</label>
            <textarea name="category_description" class="summernote">{{ old('category_description', $productCategory->category_description) }}</textarea>
          </div>
        </div>
      </div>
    </div>
    @endif

    @if($sections['downloads'] ?? false)
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Descargas y Recursos</h3>
      </div>
      <div class="row">
        @foreach(['download', 'download2', 'download3', 'download4'] as $index => $field)
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Archivo Descargable {{ $index + 1 }}</label>
            <div class="file-upload-wrapper">
              <input type="file" name="{{ $field }}" class="file-input" id="file_{{ $field }}">
              <label for="file_{{ $field }}" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="7 10 12 15 17 10"></polyline>
                  <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span class="file-text">Seleccionar Archivo</span>
              </label>
            </div>
            @if($productCategory->$field)
              <a href="{{ asset($productCategory->$field) }}" target="_blank" class="file-link-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="14" height="14"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                Ver archivo actual
              </a>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    @if($sections['custom_fields'] ?? false)
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Campos Personalizados e Imágenes de Carrusel</h3>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Título Personalizado</label>
            <input type="text" name="custom_title" class="form-control-modern" value="{{ old('custom_title', $productCategory->custom_title) }}">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen Principal</label>
            <div class="file-upload-wrapper">
              <input type="file" name="custom_image" class="file-input" id="custom_image_input" accept="image/*">
              <label for="custom_image_input" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                <span class="file-text">Seleccionar Imagen</span>
              </label>
            </div>
            <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
            @if($productCategory->custom_image)
              <input type="hidden" name="delete_custom_image" value="0" id="del_custom_image">
              <div class="image-preview-card" id="preview_custom_image">
                <button type="button" class="delete-current-img" onclick="deleteCurrentImage('custom_image')">&times;</button>
                <img src="{{ asset($productCategory->custom_image) }}" class="preview-img">
              </div>
            @endif
          </div>
        </div>

        @if($sections['custom_carousel'] ?? false)
        <div class="col-12 mb-4">
            <label class="form-label">Galería del Carrusel </label>
            <div class="carousel-dynamic-grid" id="carousel-grid">
                @for($i = 1; $i <= 9; $i++)
                    @php $field = "custom_imageca$i"; $posField = "custom_imageca{$i}_position"; @endphp
                    <div class="carousel-item-slot {{ $productCategory->$field ? 'has-image' : 'empty' }}" data-index="{{ $i }}">
                        @if($productCategory->$field)
                            <input type="hidden" name="delete_custom_imageca{{ $i }}" value="0" id="del_ca{{ $i }}">
                            <img src="{{ asset($productCategory->$field) }}" class="img-fluid">
                            <button type="button" class="remove-img-btn" onclick="removeImage({{ $i }})">&times;</button>
                        @else
                            <div class="add-img-placeholder" onclick="document.getElementById('input_ca{{ $i }}').click()">
                                <span>+</span>
                            </div>
                        @endif
                        <input type="file" name="custom_imageca{{ $i }}" id="input_ca{{ $i }}" class="d-none carousel-input" onchange="previewCarouselImage(this, {{ $i }})" accept="image/*">
                        <div class="carousel-position-ctrl">
                            <select name="custom_imageca{{ $i }}_position" class="carousel-pos-select">
                                <option value="top" {{ ($productCategory->$posField ?? 'center') === 'top' ? 'selected' : '' }}>↑ Arriba</option>
                                <option value="center" {{ ($productCategory->$posField ?? 'center') === 'center' ? 'selected' : '' }}>⊙ Centro</option>
                                <option value="bottom" {{ ($productCategory->$posField ?? 'center') === 'bottom' ? 'selected' : '' }}>↓ Abajo</option>
                            </select>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
        @endif

        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Alineación de imagen principal</label>
            <div class="pos-toggle-group">
              @foreach(['top' => '↑ Arriba', 'center' => '⊙ Centro', 'bottom' => '↓ Abajo'] as $val => $label)
                <label class="pos-toggle-btn {{ ($productCategory->custom_image_position ?? 'center') === $val ? 'active' : '' }}">
                  <input type="radio" name="custom_image_position" value="{{ $val }}" {{ ($productCategory->custom_image_position ?? 'center') === $val ? 'checked' : '' }}>
                  {{ $label }}
                </label>
              @endforeach
            </div>
          </div>
        </div>

        <div class="col-12">
          <div class="form-group-modern">
            <label class="form-label">Descripción Personalizada</label>
            <textarea name="custom_description" class="summernote">{{ old('custom_description', $productCategory->custom_description) }}</textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">URL Botón "Más Info"</label>
            <input type="url" name="custom_url" class="form-control-modern" value="{{ old('custom_url', $productCategory->custom_url) }}" placeholder="https://">
          </div>
        </div>
      </div>
    </div>
    @endif

    @foreach(['custom1', 'custom2', 'custom3'] as $idx => $sectionName)
      @if($sections[$sectionName] ?? false)
      <div class="form-section-card">
        <div class="card-header-section">
          <h3 class="section-title">Sección Personalizada {{ $idx + 1 }}</h3>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Título</label>
              <input type="text" name="{{ $sectionName }}_title" class="form-control-modern" value="{{ old($sectionName.'_title', $productCategory->{$sectionName.'_title'}) }}">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Imagen</label>
              <div class="file-upload-wrapper">
                <input type="file" name="{{ $sectionName }}_image" class="file-input" id="file_{{ $sectionName }}" accept="image/*">
                <label for="file_{{ $sectionName }}" class="file-label">
                  <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                  <span class="file-text">Seleccionar Imagen</span>
                </label>
              </div>
              <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
              @if($productCategory->{$sectionName.'_image'})
                <input type="hidden" name="delete_{{ $sectionName }}_image" value="0" id="del_{{ $sectionName }}_image">
                <div class="image-preview-card" id="preview_{{ $sectionName }}_image">
                  <button type="button" class="delete-current-img" onclick="deleteCurrentImage('{{ $sectionName }}_image')">&times;</button>
                  <img src="{{ asset($productCategory->{$sectionName.'_image'}) }}" class="preview-img">
                </div>
              @endif
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Alineación de imagen</label>
              <div class="pos-toggle-group">
                @foreach(['top' => '↑ Arriba', 'center' => '⊙ Centro', 'bottom' => '↓ Abajo'] as $val => $label)
                  <label class="pos-toggle-btn {{ ($productCategory->{$sectionName.'_image_position'} ?? 'center') === $val ? 'active' : '' }}">
                    <input type="radio" name="{{ $sectionName }}_image_position" value="{{ $val }}" {{ ($productCategory->{$sectionName.'_image_position'} ?? 'center') === $val ? 'checked' : '' }}>
                    {{ $label }}
                  </label>
                @endforeach
              </div>
            </div>
          </div>

          @if(in_array($sectionName, ['custom1', 'custom2']))
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">URL Botón "Más Info"</label>
              <input type="url" name="{{ $sectionName }}_url" class="form-control-modern" value="{{ old($sectionName.'_url', $productCategory->{$sectionName.'_url'}) }}" placeholder="https://">
            </div>
          </div>
          @endif
          @if($sectionName === 'custom1' && ($sections['custom1_carousel'] ?? false))
          <div class="col-12 mb-4">
            <label class="form-label">Galería del Carrusel </label>
            <div class="carousel-dynamic-grid" id="carousel-grid-s5">
              @for($i = 1; $i <= 9; $i++)
                @php $field = "custom_imageca$i"; $posField = "custom_imageca{$i}_position"; @endphp
                <div class="carousel-item-slot {{ $productCategory->$field ? 'has-image' : 'empty' }}" data-index="{{ $i }}">
                  @if($productCategory->$field)
                    <input type="hidden" name="delete_custom_imageca{{ $i }}" value="0" id="del_ca{{ $i }}">
                    <img src="{{ asset($productCategory->$field) }}" class="img-fluid">
                    <button type="button" class="remove-img-btn" onclick="removeImage({{ $i }})">&times;</button>
                  @else
                    <div class="add-img-placeholder" onclick="document.getElementById('input_ca{{ $i }}').click()">
                      <span>+</span>
                    </div>
                  @endif
                  <input type="file" name="custom_imageca{{ $i }}" id="input_ca{{ $i }}" class="d-none carousel-input" onchange="previewCarouselImage(this, {{ $i }})" accept="image/*">
                  <div class="carousel-position-ctrl">
                    <select name="custom_imageca{{ $i }}_position" class="carousel-pos-select">
                      <option value="top" {{ ($productCategory->$posField ?? 'center') === 'top' ? 'selected' : '' }}>↑ Arriba</option>
                      <option value="center" {{ ($productCategory->$posField ?? 'center') === 'center' ? 'selected' : '' }}>⊙ Centro</option>
                      <option value="bottom" {{ ($productCategory->$posField ?? 'center') === 'bottom' ? 'selected' : '' }}>↓ Abajo</option>
                    </select>
                  </div>
                </div>
              @endfor
            </div>
          </div>
          @endif
          <div class="col-12">
            <div class="form-group-modern">
              <label class="form-label">Descripción</label>
              <textarea name="{{ $sectionName }}_description" class="summernote">{{ old($sectionName.'_description', $productCategory->{$sectionName.'_description'}) }}</textarea>
            </div>
          </div>
        </div>
      </div>
      @endif
    @endforeach

    @if(($sections['buddy'] ?? false) || ($sections['buddy2'] ?? false) || ($sections['buddy3'] ?? false))
    <div class="buddy-group-wrapper">
      <div class="buddy-group-header">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="18" height="18"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
        Componente Cortina — 3 paneles
      </div>
    @endif
    @foreach(['buddy', 'buddy2', 'buddy3'] as $idx => $buddyName)
      @if($sections[$buddyName] ?? false)
      <div class="form-section-card buddy-group-card">
        <div class="card-header-section">
          <h3 class="section-title">Panel {{ $idx + 1 }}</h3>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Título Principal</label>
              <input type="text" name="{{ $buddyName }}_title" class="form-control-modern" value="{{ old($buddyName.'_title', $productCategory->{$buddyName.'_title'}) }}">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Subtítulo / Título 2</label>
              <input type="text" name="{{ $buddyName }}_title2" class="form-control-modern" value="{{ old($buddyName.'_title2', $productCategory->{$buddyName.'_title2'}) }}">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Imagen 1</label>
              <div class="file-upload-wrapper">
                <input type="file" name="{{ $buddyName }}_image" class="file-input" id="{{ $buddyName }}_img1" accept="image/*">
                <label for="{{ $buddyName }}_img1" class="file-label">
                  <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                  <span class="file-text">Seleccionar Imagen 1</span>
                </label>
              </div>
              <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
              @if($productCategory->{$buddyName.'_image'})
                <input type="hidden" name="delete_{{ $buddyName }}_image" value="0" id="del_{{ $buddyName }}_image">
                <div class="image-preview-card" id="preview_{{ $buddyName }}_image">
                  <button type="button" class="delete-current-img" onclick="deleteCurrentImage('{{ $buddyName }}_image')">&times;</button>
                  <img src="{{ asset($productCategory->{$buddyName.'_image'}) }}" class="preview-img">
                </div>
              @endif
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group-modern">
              <label class="form-label">Imagen 2</label>
              <div class="file-upload-wrapper">
                <input type="file" name="{{ $buddyName }}_image2" class="file-input" id="{{ $buddyName }}_img2" accept="image/*">
                <label for="{{ $buddyName }}_img2" class="file-label">
                  <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                  <span class="file-text">Seleccionar Imagen 2</span>
                </label>
              </div>
              <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
              @if($productCategory->{$buddyName.'_image2'})
                <input type="hidden" name="delete_{{ $buddyName }}_image2" value="0" id="del_{{ $buddyName }}_image2">
                <div class="image-preview-card" id="preview_{{ $buddyName }}_image2">
                  <button type="button" class="delete-current-img" onclick="deleteCurrentImage('{{ $buddyName }}_image2')">&times;</button>
                  <img src="{{ asset($productCategory->{$buddyName.'_image2'}) }}" class="preview-img">
                </div>
              @endif
            </div>
          </div>
          <div class="col-12">
            <div class="form-group-modern">
              <label class="form-label">Descripción</label>
              <textarea name="{{ $buddyName }}_description" class="summernote">{{ old($buddyName.'_description', $productCategory->{$buddyName.'_description'}) }}</textarea>
            </div>
          </div>
        </div>
      </div>
      @endif
    @endforeach
    @if(($sections['buddy'] ?? false) || ($sections['buddy2'] ?? false) || ($sections['buddy3'] ?? false))
    </div>
    @endif

    @if(($sections['custom4_image'] ?? false) || ($sections['custom5_image'] ?? false))
    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Imágenes Extra</h3>
      </div>
      <div class="">
                @if($sections['custom5_image'] ?? false)
        <div class="">
          <div class="form-group-modern">
            <label class="form-label">Imagen 4</label>
            <div class="file-upload-wrapper">
              <input type="file" name="custom5_image" class="file-input" id="c5_img" accept="image/*">
              <label for="c5_img" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                <span class="file-text">Seleccionar Imagen</span>
              </label>
            </div>
            <small class="form-help-text">Tamaño recomendado: 1366×1200 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
            @if($productCategory->custom5_image)
              <input type="hidden" name="delete_custom5_image" value="0" id="del_custom5_image">
              <div class="image-preview-card" id="preview_custom5_image">
                <button type="button" class="delete-current-img" onclick="deleteCurrentImage('custom5_image')">&times;</button>
                <img src="{{ asset($productCategory->custom5_image) }}" class="preview-img">
              </div>
            @endif
            <div class="pos-toggle-group mt-2">
              @foreach(['top' => '↑ Arriba', 'center' => '⊙ Centro', 'bottom' => '↓ Abajo'] as $val => $label)
                <label class="pos-toggle-btn {{ ($productCategory->custom5_image_position ?? 'center') === $val ? 'active' : '' }}">
                  <input type="radio" name="custom5_image_position" value="{{ $val }}" {{ ($productCategory->custom5_image_position ?? 'center') === $val ? 'checked' : '' }}>
                  {{ $label }}
                </label>
              @endforeach
            </div>
          </div>
        </div>
        @endif
        @if($sections['custom4_image'] ?? false)
        <div class="">
          <div class="form-group-modern">
            <label class="form-label">Imagen 5</label>
            <div class="file-upload-wrapper">
              <input type="file" name="custom4_image" class="file-input" id="c4_img" accept="image/*">
              <label for="c4_img" class="file-label">
                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                <span class="file-text">Seleccionar Imagen</span>
              </label>
            </div>
            <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
            @if($productCategory->custom4_image)
              <input type="hidden" name="delete_custom4_image" value="0" id="del_custom4_image">
              <div class="image-preview-card" id="preview_custom4_image">
                <button type="button" class="delete-current-img" onclick="deleteCurrentImage('custom4_image')">&times;</button>
                <img src="{{ asset($productCategory->custom4_image) }}" class="preview-img">
              </div>
            @endif
            <div class="pos-toggle-group mt-2">
              @foreach(['top' => '↑ Arriba', 'center' => '⊙ Centro', 'bottom' => '↓ Abajo'] as $val => $label)
                <label class="pos-toggle-btn {{ ($productCategory->custom4_image_position ?? 'center') === $val ? 'active' : '' }}">
                  <input type="radio" name="custom4_image_position" value="{{ $val }}" {{ ($productCategory->custom4_image_position ?? 'center') === $val ? 'checked' : '' }}>
                  {{ $label }}
                </label>
              @endforeach
            </div>
          </div>
        </div>
        @endif


      </div>
    </div>
    @endif

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Configuración de Estado</h3>
      </div>
      <div class="d-flex align-items-center">
        <label class="switch-modern">
          <input type="hidden" name="is_active" value="0">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', $productCategory->is_active) ? 'checked' : '' }}>
          <span class="slider"></span>
        </label>
        <span class="ml-3 font-weight-bold">Categoría Activa en el sitio</span>
      </div>
    </div>

    <div class="form-actions-footer">
      <a href="{{ route('admin.product-categories.index') }}" class="btn-secondary-modern mr-3">Cancelar</a>
      <button type="submit" class="btn-primary-modern large">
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
  --border-color: #e5e7eb;
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; font-family: Arial, Helvetica, sans-serif !important; }
.note-editable p,.note-editable p span  { margin: 0 0 10px !important; font-size: 20px !important;  }

body { background: var(--bg-light); color: var(--text-primary); }
.modern-main-content { margin-left: 280px; padding: 100px 32px 100px; min-height: 100vh; }
.content-header { margin-bottom: 32px; }
.page-title { font-size: 28px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px; letter-spacing: -0.5px; }
.page-subtitle { font-size: 15px; color: var(--text-secondary); margin: 0; }
.form-section-card { background: var(--surface-light); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; transition: all 0.3s ease; box-shadow: var(--shadow-sm); }
.form-section-card:hover { border-color: rgba(188, 105, 53, 0.4); box-shadow: var(--shadow-md); }
.card-header-section { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); }
.section-title { font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0; display: flex; align-items: center; }
.section-title::before { content: ''; width: 4px; height: 20px; background: var(--primary-color); border-radius: 2px; margin-right: 12px; }
.form-group-modern { margin-bottom: 24px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.form-control-modern { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; color: var(--text-primary); transition: all 0.2s; }
.form-control-modern:focus { border-color: var(--primary-color); outline: none; box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1); }
.file-upload-wrapper { position: relative; margin-bottom: 8px; }
.form-help-text { display: block; font-size: 11px; color: #9ca3af; margin-top: 4px; margin-bottom: 12px; }
.file-input { position: absolute; opacity: 0; width: 0; height: 0; }
.file-label { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 16px 24px; background: rgba(188, 105, 53, 0.05); border: 2px dashed rgba(188, 105, 53, 0.2); border-radius: 10px; cursor: pointer; transition: all 0.3s ease; color: var(--text-secondary); }
.file-label:hover { background: rgba(188, 105, 53, 0.1); border-color: var(--primary-color); color: var(--primary-color); }
.upload-icon { width: 24px; height: 24px; stroke-width: 2; transition: transform 0.3s ease; }
.file-label:hover .upload-icon { transform: translateY(-3px); }
.file-text { font-size: 14px; font-weight: 500; }
.file-link-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: var(--primary-color); background: rgba(188, 105, 53, 0.1); padding: 4px 10px; border-radius: 20px; text-decoration: none; margin-top: 8px; }
.image-preview-card { background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 10px; padding: 8px; margin-bottom: 16px; position: relative; }
.delete-current-img { position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; padding: 0; line-height: 1; }
.delete-current-img:hover { background: #ef4444; }
.preview-img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
.btn-primary-modern { display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: var(--primary-color); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(188, 105, 53, 0.2); text-decoration: none; }
.btn-primary-modern:hover { background: var(--primary-hover); transform: translateY(-1px); color: white; }
.btn-primary-modern.large { padding: 14px 32px; font-size: 16px; }
.btn-secondary-modern { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; transition: all 0.2s; }
.btn-secondary-modern:hover { background: #f9fafb; border-color: #d1d5db; color: var(--text-primary); }
.btn-icon { width: 18px; height: 18px; stroke-width: 2; }
.switch-modern { position: relative; display: inline-block; width: 50px; height: 26px; }
.switch-modern input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
.slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
input:checked + .slider { background-color: var(--primary-color); }
input:checked + .slider:before { transform: translateX(24px); }
.form-actions-footer { position: fixed; bottom: 0; right: 0; left: 280px; background: white; padding: 16px 32px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; align-items: center; z-index: 100; }
.alert-modern { padding: 16px; border-radius: 8px; border-left: 4px solid #ef4444; background: white; box-shadow: var(--shadow-sm); }
.alert-modern.error { border-color: #ef4444; color: #ef4444; }

.carousel-dynamic-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; background: #f8f9fa; padding: 15px; border-radius: 10px; border: 1px solid var(--border-color); }
.carousel-item-slot { position: relative; aspect-ratio: 1/1; border: 2px dashed #ddd; border-radius: 8px; overflow: hidden; background: white; }
.carousel-item-slot.has-image { border-style: solid; border-color: var(--primary-color); }
.carousel-item-slot img { width: 100%; height: 100%; object-fit: cover; }
.add-img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 24px; color: #bbb; }
.add-img-placeholder:hover { background: #f0f0f0; color: var(--primary-color); }
.remove-img-btn { position: absolute; top: 5px; right: 5px; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 50%; width: 22px; height: 22px; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; }
.small-preview { width: 150px !important; margin-top: 10px; }
.d-none { display: none; }

@media (max-width: 768px) { .modern-main-content { margin-left: 0; padding: 90px 16px 80px; } .form-actions-footer { left: 0; padding: 16px; justify-content: space-between; } }

.buddy-group-wrapper { border: 2px solid rgba(188, 105, 53, 0.35); border-radius: 14px; padding: 0 12px 12px; margin-bottom: 24px; background: rgba(188, 105, 53, 0.03); }
.buddy-group-header { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.6px; padding: 12px 4px 16px; border-bottom: 1px dashed rgba(188, 105, 53, 0.25); margin-bottom: 16px; }
.buddy-group-card { border-color: rgba(188, 105, 53, 0.18) !important; margin-bottom: 12px !important; }
.buddy-group-card:last-of-type { margin-bottom: 0 !important; }

.pos-toggle-group { display: flex; gap: 8px; flex-wrap: wrap; }
.pos-toggle-btn { display: flex; align-items: center; gap: 6px; padding: 6px 14px; border: 1px solid var(--border-color); border-radius: 20px; font-size: 12px; font-weight: 500; cursor: pointer; transition: all 0.2s; color: var(--text-secondary); background: white; }
.pos-toggle-btn:has(input:checked), .pos-toggle-btn.active { border-color: var(--primary-color); background: rgba(188,105,53,0.08); color: var(--primary-color); }
.pos-toggle-btn input[type="radio"] { display: none; }

.carousel-position-ctrl { position: absolute; bottom: 0; left: 0; right: 0; display: none; background: rgba(0,0,0,0.58); padding: 3px 4px; z-index: 5; }
.carousel-item-slot.has-image .carousel-position-ctrl { display: flex; }
.carousel-pos-select { font-size: 10px; background: transparent; color: white; border: none; width: 100%; cursor: pointer; text-align: center; }
.carousel-pos-select option { background: #333; color: white; }
</style>
@endpush

@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
$(document).ready(function() {
  $('.summernote').summernote({
    height: 200,
    styleTags: ['p', { title: 'Header 1', tag: 'h1', className: '', value: 'h1' }, { title: 'Header 2', tag: 'h2', className: '', value: 'h2' }, { title: 'Header 3', tag: 'h3', className: '', value: 'h3' }, { title: 'Header 4', tag: 'h4', className: '', value: 'h4' }],
    toolbar: [['style', ['style']], ['font', ['bold', 'italic', 'underline', 'clear']], ['para', ['ul', 'ol', 'paragraph']], ['insert', ['link']]]
  });

  $('.file-input').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    if (fileName) {
      $(this).siblings('.file-label').find('.file-text').text(fileName);
      $(this).siblings('.file-label').css({'border-color': '#BC6935', 'color': '#BC6935'});
    }
  });
});

function previewCarouselImage(input, index) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    const slot = $(`.carousel-item-slot[data-index="${index}"]`);
    reader.onload = function(e) {
      slot.removeClass('empty').addClass('has-image');
      slot.find('.add-img-placeholder').hide();
      slot.find('img, .remove-img-btn').remove();
      slot.append(`<img src="${e.target.result}" class="img-fluid"><button type="button" class="remove-img-btn" onclick="removeImage(${index})">&times;</button>`);
    }
    reader.readAsDataURL(input.files[0]);
  }
}

function removeImage(index) {
  const slot = $(`.carousel-item-slot[data-index="${index}"]`);
  $(`#input_ca${index}`).val('');
  const delInput = document.getElementById('del_ca' + index);
  if (delInput) delInput.value = '1';
  slot.removeClass('has-image').addClass('empty');
  slot.find('img, .remove-img-btn').remove();
  slot.find('.carousel-pos-select').val('center');
  if(slot.find('.add-img-placeholder').length === 0) {
    slot.append(`<div class="add-img-placeholder" onclick="document.getElementById('input_ca${index}').click()"><span>+</span></div>`);
  } else {
    slot.find('.add-img-placeholder').show();
  }
}

function deleteCurrentImage(field) {
  document.getElementById('del_' + field).value = '1';
  document.getElementById('preview_' + field).style.display = 'none';
}
</script>
@endpush