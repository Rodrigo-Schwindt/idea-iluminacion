@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <h1 class="page-title">Editar Proyecto</h1>
    <p class="page-subtitle">Gestiona toda la información del proyecto</p>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Información General</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="90">
      <input type="hidden" name="id" value="{{$section1->id}}">
      <input type="hidden" name="proyecto_id" value="{{$section1->id}}">
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Cliente</label>
            <select name="content7" class="form-select-modern">
              <option value="" selected disabled>Seleccionar Cliente</option>
              @foreach ($clientes as $c)
              <option value="{{$c->id}}" @if ($section1->content7 == $c->id) selected @endif>
                {{$c->nombre}} {{$c->apellido}}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Tipo de Proyecto</label>
            <input type="text" name="tipo" class="form-input-modern" value="{{ $section1->tipo }}" 
              placeholder="Ej: Residencial, Comercial...">
          </div>
        </div>
      </div>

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
                class="checkbox-input"
                @if(in_array($category->id, $selectedCategories ?? [])) checked @endif>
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

      <div class="subsection-divider"></div>

      <h4 class="subsection-title">Banner del Proyecto</h4>
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Contenido del Banner</label>
            <textarea name="content1" id="summernote1" cols="30" rows="5">{{$section1->content1}}</textarea>
          </div>
          
          <div class="row">
            <div class="col-sm-12 col-md-6">
              <div class="form-group-modern">
                <label class="checkbox-label-inline">
                  <input type="checkbox" name="content5" value="1" class="checkbox-input-inline"
                    @if($section1->content5 == 1) checked @endif>
                  <span class="checkbox-custom-inline"></span>
                  <span class="checkbox-text">Es destacado</span>
                </label>
              </div>
            </div>
            <div class="col-sm-12 col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Orden</label>
                <input type="text" name="order" value="{{ $section1->order }}" 
                  class="form-input-modern" min="1">
              </div>
            </div>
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
          @if ($section1->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section1->img1) }}" class="preview-img" alt="Preview">
          </div>
          @endif
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern btn-large">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Guardar Cliente, Productos y Banner
        </button>
      </div>
    </form>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Información del Proyecto</h3>
    </div>
<form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="section_id" value="91">
    <input type="hidden" name="id" value="{{$section2->id}}">
    <input type="hidden" name="proyecto_id" value="{{$section1->id}}">
    
    <div class="row">
        <div class="col-sm-12 col-md-6">
            <div class="form-group-modern">
                <label class="form-label">Título</label>
                <input type="text" 
                       name="title1" 
                       class="form-input-modern" 
                       value="{{ $section2->title1 }}" 
                       placeholder="Ingrese el título">
            </div>

            <div class="form-group-modern">
                <label class="form-label">Descripción</label>
                <textarea name="content1" id="summernote2" cols="30" rows="10">{{$section2->content1}}</textarea>
            </div>
        </div>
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
                                  <small class="form-help-text">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>

                </div>
            </div>
            @if ($section2->img1)
            <div class="image-preview-card">
                <img src="{{ asset($section2->img1) }}" class="preview-img" alt="Preview">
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
            Guardar Info Proyecto
        </button>
    </div>
</form>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Título de Sección</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="92">
      <input type="hidden" name="id" value="{{$section3->id}}">
      <input type="hidden" name="proyecto_id" value="{{$section1->id}}">
      
      <div class="form-group-modern">
        <label class="form-label">Título</label>
        <input type="text" class="form-input-modern" name="content1" value="{{$section3->content1}}"
          placeholder="Título de la sección">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Guardar Título
        </button>
      </div>
    </form>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">{{$section3->content1}}</h3>
      <button type="button" class="btn-primary-modern crear-content" onclick="abrirModal('crearContent')">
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
            <th>Contenido</th>
            <th>Imagen</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($section4s as $item)
          <tr>
            <td>{!!$item->content1!!}</td>
            <td>
              @if ($item->img1)
              <img src="{{ asset($item->img1) }}" class="table-img" alt="">
              @endif
            </td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-content" data-content="{{$item}}"
                  onclick="abrirModal('crearContent')">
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

  <div class="table-card">
    <div class="table-header">
      <h3 class="table-title">Imágenes del Proyecto</h3>
      <button type="button" class="btn-primary-modern crear-content2" onclick="abrirModal('modalContent2')">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
          <circle cx="8.5" cy="8.5" r="1.5"></circle>
          <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
        Subir Imagen
      </button>
    </div>

    <div class="table-wrapper">
      <table id="table2" class="modern-table">
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Orden</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($section5s as $item)
          <tr>
            <td>
              @if ($item->img1)
              <img src="{{ asset($item->img1) }}" class="table-img-large" alt="">
              @endif
            </td>
            <td>{{ $item->order }}</td>
            <td>
              <div class="action-buttons">
                <button type="button" class="btn-action-edit editar-content2" data-content="{{$item}}"
                  onclick="abrirModal('modalContent2')">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
                <a href="{{ route('admin.content.delete', ['content'=>$item]) }}" class="btn-action-delete"
                  onclick="return confirm('¿Eliminar esta imagen?')">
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
      <h3 class="section-title">Sección 95</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="95">
      <input type="hidden" name="id" value="{{$section6->id}}">
      <input type="hidden" name="proyecto_id" value="{{$section1->id}}">
      
      <div class="form-group-modern">
        <label class="form-label">Contenido</label>
        <textarea name="content1" id="summernote4" cols="30" rows="5">{{$section6->content1}}</textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
          </svg>
          Guardar Sección 95
        </button>
      </div>
    </form>
  </div>

  <div class="form-section-card">
    <div class="card-header-section">
      <h3 class="section-title">Sección 96</h3>
    </div>
    <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="section_id" value="96">
      <input type="hidden" name="id" value="{{$section7->id}}">
      <input type="hidden" name="proyecto_id" value="{{$section1->id}}">
      
      <div class="row">
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Contenido</label>
            <textarea name="content1" id="summernote5" cols="30" rows="5">{{$section7->content1}}</textarea>
          </div>
        </div>
        <div class="col-sm-12 col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <div class="file-upload-wrapper">
              <input type="file" name="img1" class="file-input" id="file7" accept="image/*">
              <label for="file7" class="file-label">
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
          @if ($section7->img1)
          <div class="image-preview-card">
            <img src="{{ asset($section7->img1) }}" class="preview-img" alt="Preview">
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
          Guardar Sección 96
        </button>
      </div>
    </form>
  </div>

  <dialog id="crearContent" aria-labelledby="crearContentLabel" class="custom-dialog custom-dialog-lg">
    <form action="{{ route('admin.content.store') }}" id="formcontent" method="post" enctype="multipart/form-data">
      <div class="modal-header-modern">
        <h5 class="modal-title-modern" id="crearContentLabel">Crear/Editar Contenido</h5>
        <button type="button" class="modal-close" onclick="cerrarModal('crearContent')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
      <div class="modal-body-modern">
        @csrf
        <input type="hidden" name="section_id" value="93">
        <input type="hidden" name="id" id="idContent" value="">
        <input type="hidden" name="proyecto_id" value="{{$section1->id}}">

        <div class="form-group-modern">
          <label class="form-label" for="order">Orden</label>
          <input type="number" id="order" name="order" min="1" class="form-input-modern">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="title1">Título</label>
          <input type="text" class="form-input-modern" id="title1" name="title1">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="summernote3">Contenido</label>
          <textarea name="content1" id="summernote3" cols="30" rows="10"></textarea>
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="content2">URL</label>
          <input type="text" class="form-input-modern" placeholder="https://" id="content2" name="content2">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="content3">Instagram</label>
          <input type="text" class="form-input-modern" placeholder="@usuario" id="content3" name="content3">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="content4">Localidad</label>
          <input type="text" class="form-input-modern" placeholder="Ciudad, País" id="content4" name="content4">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="content6">Teléfono</label>
          <input type="text" class="form-input-modern" placeholder="+54 9 11 1234-5678" id="content6" name="content6">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="content7">Correo</label>
          <input type="email" class="form-input-modern" placeholder="correo@ejemplo.com" id="content7" name="content7">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="img1modal">Imagen</label>
          <input type="file" id="img1modal" name="img1" class="form-input-modern">
        </div>
        <small class="form-help-text">Tamaño recomendado: 800×800 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
      </div>
      <div class="modal-footer-modern">
        <button type="button" class="btn-secondary-modern" onclick="cerrarModal('crearContent')">Cerrar</button>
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
  </dialog>

  <dialog id="modalContent2" aria-labelledby="modalContent2Label" class="custom-dialog">
    <form action="{{ route('admin.content.store') }}" id="2formcontent" method="post" enctype="multipart/form-data">
      <div class="modal-header-modern">
        <h5 class="modal-title-modern" id="modalContent2Label">Subir Imagen</h5>
        <button type="button" class="modal-close" onclick="cerrarModal('modalContent2')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
      <div class="modal-body-modern">
        @csrf
        <input type="hidden" name="section_id" value="94">
        <input type="hidden" name="id" id="2idContent" value="">
        <input type="hidden" name="proyecto_id" value="{{$section1->id}}">

        <div class="form-group-modern">
          <label class="form-label" for="2order">Orden</label>
          <input type="number" id="2order" name="order" min="1" class="form-input-modern">
        </div>

        <div class="form-group-modern">
          <label class="form-label" for="img1modal2">Imagen</label>
          <input type="file" id="img1modal2" name="img1" class="form-input-modern" required>
        </div>
        <small class="form-help-text">Tamaño recomendado: 980×1200 px · Formatos: JPG, PNG, WEBP · Máx. 3 MB</small>
      </div>
      <div class="modal-footer-modern">
        <button type="button" class="btn-secondary-modern" onclick="cerrarModal('modalContent2')">Cerrar</button>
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
  </dialog>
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

.subsection-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 24px 0 16px;
    display: flex;
    align-items: center;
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
    padding: 10px 18px;
    background: var(--surface-light);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 13px;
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

.table-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.table-img-large {
    width: 130px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border-color);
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

.custom-dialog {
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
    padding: 0;
    width: 520px;
    max-width: 95vw;
    max-height: 90vh;
    overflow-y: auto;
}

.custom-dialog-lg {
    width: 780px;
}

.custom-dialog::backdrop {
    background: rgba(0, 0, 0, 0.5);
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

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    color: var(--text-secondary);
    font-size: 13px;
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
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
@endpush

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
$(document).ready(function() {
    $('#summernote1').summernote({ height: 150 });
    $('#summernote2').summernote({ height: 200 });
    $('#summernote3').summernote({ height: 200 });
    $('#summernote4').summernote({ height: 150 });
    $('#summernote5').summernote({ height: 150 });

    $('#table').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        },
        order: [[0, 'asc']]
    });

    $('#table2').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
        },
        order: [[1, 'asc']]
    });

    function updateCategoryCount() {
        const count = $('input[name="categories[]"]:checked').length;
        $('#selectedCount').text(count);
    }

    $('input[name="categories[]"]').change(updateCategoryCount);

    $('#selectAll').click(function() {
        $('.category-item:visible input[type="checkbox"]').prop('checked', true);
        updateCategoryCount();
    });

    $('#deselectAll').click(function() {
        $('.category-item:visible input[type="checkbox"]').prop('checked', false);
        updateCategoryCount();
    });

    $('#searchCategory').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.category-item').each(function() {
            const name = $(this).data('name') || '';
            if (name.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    updateCategoryCount();

    $('.file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('.file-label').find('.file-text').text(fileName);
        }
    });

    $('.crear-content').click(function(e) {
        document.getElementById("formcontent").reset();
        $('#idContent').val('');
        $('#summernote3').summernote('code', '');
        $('#crearContentLabel').text('Crear Contenido');
    });

    $('.editar-content').click(function(e) {
        const content = JSON.parse(e.target.closest('button').dataset.content);
        $('#crearContentLabel').text('Editar Contenido');
        $('#idContent').val(content.id);
        $('#order').val(content.order);
        $('#title1').val(content.title1 || '');
        $('#summernote3').summernote('code', content.content1 || '');
        $('#content2').val(content.content2 || '');
        $('#content3').val(content.content3 || '');
        $('#content4').val(content.content4 || '');
        $('#content6').val(content.content6 || '');
        $('#content7').val(content.content7 || '');
    });

    $('.crear-content2').click(function(e) {
        document.getElementById("2formcontent").reset();
        $('#2idContent').val('');
        $('#modalContent2Label').text('Subir Nueva Imagen');
    });

    $('.editar-content2').click(function(e) {
        const content = JSON.parse(e.target.closest('button').dataset.content);
        $('#modalContent2Label').text('Editar Imagen');
        $('#2idContent').val(content.id);
        $('#2order').val(content.order);
    });
});

function abrirModal(id) {
    document.getElementById(id).showModal();
}

function cerrarModal(id) {
    document.getElementById(id).close();
}
</script>
@endpush