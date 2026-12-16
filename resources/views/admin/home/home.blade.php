@extends('layouts.app')
@section('content')
<div class="modern-main-content">
  <form id="homeForm" action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="page-title m-0">Home</h1>
      <button type="button" id="addDynamicSection" class="btn-primary-modern">Agregar banner</button>
    </div>

    <p class="page-subtitle mb-4">Los primeros banners son dinamicos. Inspiracion, Proyectos y Blog se mantienen hardcodeados en la home.</p>

    <div id="dynamic-sections-wrapper">
      @foreach($sections as $index => $section)
        @php $isBaseSection = $loop->index < 3; @endphp
        <div class="form-section-card dynamic-section" data-base="{{ $isBaseSection ? '1' : '0' }}">
          <div class="card-header-section d-flex justify-content-between align-items-center">
            <h3 class="section-title m-0">Banner dinamico {{ $index + 1 }}</h3>
            <button type="button" class="btn-remove-dynamic js-remove-dynamic" aria-label="Eliminar banner">X</button>
          </div>

          <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section->id }}">
          <input type="hidden" name="sections[{{ $index }}][section_id]" value="{{ $section->section_id ?: 1 }}">
          <input type="hidden" name="sections[{{ $index }}][order]" value="{{ $section->order }}">
          <input type="hidden" name="sections[{{ $index }}][delete]" value="0" class="section-delete-flag">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Titulo</label>
                <input type="text" name="sections[{{ $index }}][title1]" class="form-control" value="{{ $section->title1 }}">
              </div>

              <div class="form-group-modern">
                <label class="form-label">Descripcion</label>
                <textarea name="sections[{{ $index }}][content1]" class="form-control" rows="3">{{ $section->content1 }}</textarea>
              </div>

              <div class="form-group-modern">
                <label class="form-label">URL Ver familia (opcional)</label>
                <input type="text" name="sections[{{ $index }}][content2]" class="form-control" value="{{ $section->content2 }}" placeholder="Si esta vacio usa /productos">
              </div>

              <div class="form-group-modern">
                <label class="form-label">URL Ver proyectos (opcional)</label>
                <input type="text" name="sections[{{ $index }}][content3]" class="form-control" value="{{ $section->content3 }}" placeholder="Si esta vacio usa /proyectos">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Imagen</label>
                <input type="file" name="sections[{{ $index }}][img1]" class="form-control" accept="image/*,video/*,.mp4,.m4v,.mov,.webm,.ogv,.avi,.mkv,.wmv,.mpg,.mpeg,.3gp">
                <p class="upload-hint">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP, MP4, MOV, WEBM · Máx. 50 MB</p>
              </div>

              @if ($section->img1)
                <div class="image-preview-card">
                  @if (\App\Support\Media::isVideo($section->img1))
                  <video src="{{ \App\Support\Media::url($section->img1) }}#t=0.1" class="preview-img" muted playsinline controls preload="metadata"></video>
                  @else
                  <img src="{{ \App\Support\Media::url($section->img1) }}" class="preview-img" alt="Preview banner">
                  @endif
                </div>
              @endif
            </div>
          </div>

          <div class="section-card-actions">
            <button type="submit" class="btn-primary-modern">Guardar cambios</button>
          </div>
        </div>
      @endforeach
    </div>

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Seccion fija: Inspiracion</h3>
      </div>
      <input type="hidden" name="sections[fixed_4][id]" value="{{ $section4->id }}">
      <input type="hidden" name="sections[fixed_4][section_id]" value="4">
      <input type="hidden" name="sections[fixed_4][order]" value="{{ $section4->order }}">
      <input type="hidden" name="sections[fixed_4][delete]" value="0">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Titulo</label>
            <input type="text" name="sections[fixed_4][title1]" class="form-control" value="{{ $section4->title1 }}">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Descripcion</label>
            <textarea name="sections[fixed_4][content1]" class="form-control" rows="3">{{ $section4->content1 }}</textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="sections[fixed_4][img1]" class="form-control" accept="image/*,video/*,.mp4,.m4v,.mov,.webm,.ogv,.avi,.mkv,.wmv,.mpg,.mpeg,.3gp">
            <p class="upload-hint">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP, MP4, MOV, WEBM · Máx. 50 MB</p>
          </div>
          @if ($section4->img1)
            <div class="image-preview-card">
              @if (\App\Support\Media::isVideo($section4->img1))
                  <video src="{{ \App\Support\Media::url($section4->img1) }}#t=0.1" class="preview-img" muted playsinline controls preload="metadata"></video>
                  @else
                  <img src="{{ \App\Support\Media::url($section4->img1) }}" class="preview-img" alt="Preview inspiracion">
                  @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="form-section-card">
      <div class="card-header-section">
        <h3 class="section-title">Seccion fija: Proyectos</h3>
      </div>
      <input type="hidden" name="sections[fixed_5][id]" value="{{ $section5->id }}">
      <input type="hidden" name="sections[fixed_5][section_id]" value="5">
      <input type="hidden" name="sections[fixed_5][order]" value="{{ $section5->order }}">
      <input type="hidden" name="sections[fixed_5][delete]" value="0">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Titulo</label>
            <input type="text" name="sections[fixed_5][title1]" class="form-control" value="{{ $section5->title1 }}">
          </div>
          <div class="form-group-modern">
            <label class="form-label">Descripcion</label>
            <textarea name="sections[fixed_5][content1]" class="form-control" rows="3">{{ $section5->content1 }}</textarea>
          </div>
          <div class="form-group-modern">
            <label class="form-label">URL Ver familia (opcional)</label>
            <input type="text" name="sections[fixed_5][content2]" class="form-control" value="{{ $section5->content2 }}" placeholder="Si esta vacio usa /productos">
          </div>
          <div class="form-group-modern">
            <label class="form-label">URL Ver proyectos (opcional)</label>
            <input type="text" name="sections[fixed_5][content3]" class="form-control" value="{{ $section5->content3 }}" placeholder="Si esta vacio usa /proyectos">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group-modern">
            <label class="form-label">Imagen</label>
            <input type="file" name="sections[fixed_5][img1]" class="form-control" accept="image/*,video/*,.mp4,.m4v,.mov,.webm,.ogv,.avi,.mkv,.wmv,.mpg,.mpeg,.3gp">
            <p class="upload-hint">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP, MP4, MOV, WEBM · Máx. 50 MB</p>
          </div>
          @if ($section5->img1)
            <div class="image-preview-card">
              @if (\App\Support\Media::isVideo($section5->img1))
                  <video src="{{ \App\Support\Media::url($section5->img1) }}#t=0.1" class="preview-img" muted playsinline controls preload="metadata"></video>
                  @else
                  <img src="{{ \App\Support\Media::url($section5->img1) }}" class="preview-img" alt="Preview proyectos">
                  @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-primary-modern">Guardar todo</button>
    </div>
  </form>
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
  --border-color: #e5e7eb;
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.modern-main-content {
  margin-left: 280px;
  padding: 100px 32px 32px;
  min-height: 100vh;
  background: var(--bg-light);
}

.page-title {
  font-size: 32px;
  font-weight: 700;
}

.page-subtitle {
  color: var(--text-secondary);
}

.form-section-card {
  background: var(--surface-light);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: var(--shadow-sm);
}

.dynamic-section {
  position: relative;
}

.dynamic-section-enter {
  animation: dynamicSectionEnter 220ms ease-out;
}

.dynamic-section-exit {
  animation: dynamicSectionExit 150ms ease-in forwards;
}

@keyframes dynamicSectionEnter {
  from { opacity: 0; transform: translateY(-8px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes dynamicSectionExit {
  from { opacity: 1; transform: translateY(0); }
  to { opacity: 0; transform: translateY(-6px); }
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
}

.btn-remove-dynamic {
  width: 30px;
  height: 30px;
  border: 1px solid #d1d5db;
  border-radius: 999px;
  background: #fff;
  color: #6b7280;
  font-size: 13px;
  font-weight: 700;
  line-height: 1;
  cursor: pointer;
  transition: all .15s ease;
}

.btn-remove-dynamic:hover {
  border-color: #ef4444;
  color: #ef4444;
  transform: scale(1.04);
}

.form-group-modern {
  margin-bottom: 20px;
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

.upload-hint {
  font-size: 11px;
  color: #9ca3af;
  margin-top: 6px;
  margin-bottom: 0;
}

.image-preview-card {
  background: var(--bg-light);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  padding: 8px;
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
}

.section-card-actions {
  display: flex;
  justify-content: flex-end;
  margin-top: 4px;
}

.btn-primary-modern {
  display: inline-flex;
  align-items: center;
  padding: 12px 20px;
  background: var(--primary-color);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.btn-primary-modern:hover {
  background: var(--primary-hover);
}

@media (max-width: 768px) {
  .modern-main-content {
    margin-left: 0;
    padding: 90px 16px 16px;
  }
}
</style>
@endpush

@push('scripts')
<script>
  (function () {
    const wrapper = document.getElementById('dynamic-sections-wrapper');
    const addBtn = document.getElementById('addDynamicSection');
    let nextIndex = {{ $sections->count() }};

    addBtn.addEventListener('click', function () {
      const sectionHtml = `
        <div class="form-section-card dynamic-section dynamic-section-enter" data-base="0">
          <div class="card-header-section d-flex justify-content-between align-items-center">
            <h3 class="section-title m-0">Banner dinamico ${nextIndex + 1}</h3>
            <button type="button" class="btn-remove-dynamic js-remove-dynamic" aria-label="Eliminar banner">X</button>
          </div>
          <input type="hidden" name="sections[${nextIndex}][id]" value="">
          <input type="hidden" name="sections[${nextIndex}][section_id]" value="1">
          <input type="hidden" name="sections[${nextIndex}][order]" value="">
          <input type="hidden" name="sections[${nextIndex}][delete]" value="0" class="section-delete-flag">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Titulo</label>
                <input type="text" name="sections[${nextIndex}][title1]" class="form-control">
              </div>
              <div class="form-group-modern">
                <label class="form-label">Descripcion</label>
                <textarea name="sections[${nextIndex}][content1]" class="form-control" rows="3"></textarea>
              </div>
              <div class="form-group-modern">
                <label class="form-label">URL Ver familia (opcional)</label>
                <input type="text" name="sections[${nextIndex}][content2]" class="form-control" placeholder="Si esta vacio usa /productos">
              </div>
              <div class="form-group-modern">
                <label class="form-label">URL Ver proyectos (opcional)</label>
                <input type="text" name="sections[${nextIndex}][content3]" class="form-control" placeholder="Si esta vacio usa /proyectos">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group-modern">
                <label class="form-label">Imagen</label>
                <input type="file" name="sections[${nextIndex}][img1]" class="form-control" accept="image/*,video/*,.mp4,.m4v,.mov,.webm,.ogv,.avi,.mkv,.wmv,.mpg,.mpeg,.3gp">
                <p class="upload-hint">Tamaño recomendado: 1366×505 px · Formatos: JPG, PNG, WEBP, MP4, MOV, WEBM · Máx. 50 MB</p>
              </div>
            </div>
          </div>
          <div class="section-card-actions">
            <button type="submit" class="btn-primary-modern">Guardar cambios</button>
          </div>
        </div>
      `;

      wrapper.insertAdjacentHTML('afterbegin', sectionHtml);
      const firstSection = wrapper.querySelector('.dynamic-section');
      if (firstSection) {
        firstSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }

      nextIndex++;
    });

    wrapper.addEventListener('click', function (event) {
      const removeBtn = event.target.closest('.js-remove-dynamic');
      if (!removeBtn) return;

      const card = removeBtn.closest('.dynamic-section');
      if (!card) return;

      const deleteInput = card.querySelector('.section-delete-flag');
      if (deleteInput) deleteInput.value = '1';

      const idInput = card.querySelector('input[name$="[id]"]');
      const hasStoredSection = idInput && idInput.value.trim() !== '';

      card.classList.add('dynamic-section-exit');
      setTimeout(function () {
        if (hasStoredSection) {
          card.style.display = 'none';
          return;
        }

        card.remove();
      }, 150);
    });
  })();
</script>
@endpush
