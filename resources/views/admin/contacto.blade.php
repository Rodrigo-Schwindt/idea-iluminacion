@extends('layouts.app')

@section('content')
<div class="modern-main-content pl-40">

<form action="{{ route('admin.contacto.update') }}" method="post" enctype="multipart/form-data">
@csrf

<input type="hidden" name="id1" value="{{$section1->id}}">
<input type="hidden" name="id2" value="{{$section2->id}}">
<input type="hidden" name="id3" value="{{$section3->id}}">

<div class="form-section-card">
  <div class="card-header-section">
    <h3 class="section-title">Configuración general</h3>
  </div>

  <div class="modern-form-grid">
    <div>
      <label class="form-label">Logo</label>
      <div class="file-upload-wrapper">
        <input type="file" name="icon" class="file-input" id="iconUpload" accept="image/*">
        <label for="iconUpload" class="file-label">
          <span class="file-text">Seleccionar Logo</span>
        </label>
      </div>

      @if ($section1->icon)
      <div class="image-preview-card bg-[#111]">
        <img src="{{ asset($section1->icon) }}" class="preview-img object-contain">
      </div>
      @endif

      <label class="form-label">WhatsApp (flotante)</label>
      <input type="text" name="wssp" value="{{ $section1->wssp }}" class="modern-input">

      <label class="form-label mt-4">Email (Newslatter)</label>
      <input type="email" name="newsletter_email" value="{{ $section1->title2 }}" class="modern-input" placeholder="email@ejemplo.com">

      <label class="form-label mt-4">Facebook</label>
      <input type="url" name="facebook" value="{{ $section1->title3 }}" class="modern-input" placeholder="https://facebook.com/...">

      <label class="form-label mt-4">Pinterest</label>
      <input type="url" name="pinterest" value="{{ $section1->title4 }}" class="modern-input" placeholder="https://pinterest.com/...">

      <label class="form-label mt-4">LinkedIn</label>
      <input type="url" name="linkedin" value="{{ $section1->title5 }}" class="modern-input" placeholder="https://linkedin.com/...">

      <label class="form-label mt-4">Instagram</label>
      <input type="url" name="instagram" value="{{ $section1->title6 }}" class="modern-input" placeholder="https://instagram.com/...">
    </div>
  </div>
</div>

<div class="form-section-card">
  <div class="card-header-section">
    <h3 class="section-title">Sección 1</h3>
  </div>

  <div class="modern-form-grid">
    <div>
      <label class="form-label">Título</label>
      <input type="text" name="s1_title" value="{{ $section1->title1 }}" class="modern-input">

      <label class="form-label mt-4">Contenido</label>
      <textarea name="s1_content" id="summernote1">{{$section1->content1}}</textarea>
    </div>

    <div>
      <label class="form-label">Imagen</label>
      <div class="file-upload-wrapper">
        <input type="file" name="s1_img" class="file-input" id="file29" accept="image/*">
        <label for="file29" class="file-label">
          <span class="file-text">Seleccionar imagen</span>
        </label>
      </div>

      @if ($section1->img1)
      <div class="image-preview-card">
        <img src="{{ asset($section1->img1) }}" class="preview-img">
      </div>
      @endif
    </div>
  </div>
</div>

<div class="form-section-card">
  <div class="card-header-section">
    <h3 class="section-title">Sección 2</h3>
  </div>

  <div class="modern-form-grid">
    <div>
      <label class="form-label">Título</label>
      <input type="text" name="s2_title" value="{{ $section2->title1 }}" class="modern-input">

      <label class="form-label mt-4">Dirección</label>
      <textarea name="s2_content1" id="summernote2a">{{$section2->content1}}</textarea>

      <label class="form-label mt-4">Teléfono</label>
      <textarea name="s2_content2" id="summernote2b">{{$section2->content2}}</textarea>

      <label class="form-label mt-4">Celular</label>
      <textarea name="s2_content3" id="summernote2c">{{$section2->content3}}</textarea>

      <label class="form-label mt-4">Mail</label>
      <textarea name="s2_content4" id="summernote2d">{{$section2->content4}}</textarea>
    </div>

    <div>
      <label class="form-label">Imagen</label>
      <div class="file-upload-wrapper">
        <input type="file" name="s2_img" class="file-input" id="file30" accept="image/*">
        <label for="file30" class="file-label">
          <span class="file-text">Seleccionar imagen</span>
        </label>
      </div>

      @if ($section2->img1)
      <div class="image-preview-card">
        <img src="{{ asset($section2->img1) }}" class="preview-img">
      </div>
      @endif
    </div>
  </div>
</div>

<div class="form-section-card">
  <div class="card-header-section">
    <h3 class="section-title">Sección 3</h3>
  </div>

  <div class="modern-form-grid">
    <div>
      <label class="form-label">Título</label>
      <input type="text" name="s3_title" value="{{ $section3->title1 }}" class="modern-input">

      <label class="form-label mt-4">Contenido</label>
      <textarea name="s3_content" id="summernote3">{{$section3->content1}}</textarea>
    </div>

    <div>
      <label class="form-label">Imagen</label>
      <div class="file-upload-wrapper">
        <input type="file" name="s3_img" class="file-input" id="file31" accept="image/*">
        <label for="file31" class="file-label">
          <span class="file-text">Seleccionar imagen</span>
        </label>
      </div>

      @if ($section3->img1)
      <div class="image-preview-card">
        <img src="{{ asset($section3->img1) }}" class="preview-img">
      </div>
      @endif
    </div>
  </div>
</div>

<div class="form-actions" style="margin-top: 24px;">
  <button type="submit" class="btn-primary-modern">
    Guardar todo
  </button>
</div>

</form>

</div>
@endsection


@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">

<style>
.modern-main-content {
  padding: 100px 32px 32px;
  background: #f5f5f5;
}

.form-section-card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  border: 1px solid #e5e7eb;
}

.card-header-section {
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid #e5e7eb;
}

.section-title {
  font-size: 18px;
  font-weight: 600;
}

.modern-form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}

.form-label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 8px;
  color: #6b7280;
  text-transform: uppercase;
}

.file-upload-wrapper {
  position: relative;
  margin-bottom: 16px;
}

.file-input {
  display: none;
}

.file-label {
  display: block;
  padding: 14px;
  border: 2px dashed #BC6935;
  border-radius: 10px;
  text-align: center;
  cursor: pointer;
  color: #BC6935;
}

.image-preview-card {
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 8px;
  margin-bottom: 16px;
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

.btn-primary-modern {
  background: #BC6935;
  color: white;
  border: none;
  padding: 12px 22px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
}

.btn-primary-modern:hover {
  background: #a35729;
}

.modern-input {
  width: 100%;
  height: 44px;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  padding: 0 14px;
  font-size: 14px;
  outline: none;
}

.modern-input:focus {
  border-color: #BC6935;
  box-shadow: 0 0 0 2px rgba(188,105,53,0.1);
}

.mt-4 {
  margin-top: 16px;
}
</style>
@endpush


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
$(function() {
  $('#summernote1').summernote({ height: 200 });
  $('#summernote2a').summernote({ height: 120 });
  $('#summernote2b').summernote({ height: 120 });
  $('#summernote2c').summernote({ height: 120 });
  $('#summernote2d').summernote({ height: 120 });
  $('#summernote3').summernote({ height: 250 });

  $('.file-input').on('change', function() {
    const fileName = this.files[0]?.name;
    if (fileName) {
      $(this).siblings('.file-label').find('.file-text').text(fileName);
    }
  });
});
</script>
@endpush
