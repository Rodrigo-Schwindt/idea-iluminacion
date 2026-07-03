@extends('layouts.app')
@section('content')
<div class="modern-main-content pl-40">

<form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
@csrf
<input type="hidden" name="section_id" value="34">
<input type="hidden" name="id" value="{{$section1->id}}">

<div class="form-section-card">
  <div class="card-header-section">
    <h3 class="section-title">Banner</h3>
  </div>

  <div class="modern-form-grid">
    <div>
      <label class="form-label">Título del banner</label>
      <input type="text" name="title1" value="{{ $section1->title1 }}" class="modern-input">

      <label class="form-label mt-4">Descripción</label>
      <textarea name="content1" id="summernote1">{{ $section1->content1 }}</textarea>
    </div>

    <div>
      <label class="form-label">Imagen</label>
      <div class="file-upload-wrapper">
        <input type="file" name="img1" class="file-input" id="file34" accept="image/*">
        <label for="file34" class="file-label">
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
    <h3 class="section-title">Términos y Condiciones</h3>
  </div>

  <div>
    <label class="form-label">Contenido de Términos y Condiciones</label>
    <textarea name="content2" id="summernote2">{{ $section1->content2 }}</textarea>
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
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
$(function() {
  $('#summernote1').summernote({ height: 200 });
  $('#summernote2').summernote({ height: 300 });

  $('.file-input').on('change', function() {
    const fileName = this.files[0]?.name;
    if (fileName) {
      $(this).siblings('.file-label').find('.file-text').text(fileName);
    }
  });
});
</script>
@endpush
