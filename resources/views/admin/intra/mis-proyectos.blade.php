@extends('layouts.app')
@section('content')
<div class="main-content" style="overflow-x: hidden">
  <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data" class="mb-4"
    style="margin-top: 100px">
    @csrf
    <input type="hidden" name="section_id" value="40">
    <input type="hidden" name="id" value="{{$section1->id}}">
    <div class="row">
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="content1" id="summernote1" cols="30" rows="5">{{$section1->content1}}</textarea>
      </div>
      <div class="col-sm-12 col-md-6">
        <div class="mb-3">
          <input type="file" name="img1" class="form-control">
        </div>
        @if ($section1->img1)
        <div class="mb-3">
          <img src="{{ asset($section1->img1) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
    </div>
    <div class="text-right">
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection
@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">

<style>
  img.fondo {
    height: 200px;
    background-repeat: no-repeat;
    object-fit: cover;
  }

  .note-editable {
    background-color: white;
  }
</style>

@endpush
@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
  $(document).ready(function() {
        $('#summernote1',).summernote();
        $('#summernote2',).summernote();
        $('#summernote3',).summernote();
    });
</script>
@endpush