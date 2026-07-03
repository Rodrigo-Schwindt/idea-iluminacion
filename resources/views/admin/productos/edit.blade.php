@extends('layouts.app')
@section('content')
<div class="main-content" style="overflow-x: hidden">
  <form action="{{ route('admin.producto.update') }}" method="post" enctype="multipart/form-data" class="mb-4"
    style="margin-top: 100px">
    @csrf
    <input type="hidden" name="id" value="{{$producto->id}}">
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Hero</h4>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="opciones[hero][text]" id="summernote1" cols="30"
          rows="5">{{$producto->opciones['hero']['text']}}</textarea>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <div class="mb-3">
          <input type="file" name="opciones[hero][image]" class="form-control">
        </div>
        @if (isset($producto->opciones['hero']['image']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['hero']['image']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Seccion 1</h4>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="opciones[section1][text]" id="summernote2" cols="30"
          rows="5">{{$producto->opciones['section1']['text']}}</textarea>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <div class="mb-3">
          <input type="file" name="opciones[section1][image]" class="form-control">
        </div>
        @if (isset($producto->opciones['section1']['image']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section1']['image']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Seccion 2</h4>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <div class="mb-3">
          <input type="file" name="opciones[section2][image]" class="form-control">
        </div>
        @if (isset($producto->opciones['section2']['image']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section2']['image']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="opciones[section2][text]" id="summernote3" cols="30"
          rows="5">{{$producto->opciones['section2']['text']}}</textarea>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Seccion 3</h4>
      </div>
      @foreach ($producto->opciones['section3'] as $key => $item)
        <div class="col-sm-12 col-md-6 mb-3">
          <div class="mb-3">
            <input type="file" name="opciones[section3][{{$key}}][image]" class="form-control">
          </div>
          @if (isset($producto->opciones["section3"][$key]['image']))
            <div class="mb-3">
              <img src="{{ asset($producto->opciones["section3"][$key]['image']) }}" class="img-fluid w-100 fondo">
            </div>
          @endif
        </div>
        <div class="col-sm-12 col-md-6 mb-3">
          <textarea name="opciones[section3][{{$key}}][text]" id="summernote{{$key + 4}}" cols="30"
            rows="5">{{$producto->opciones["section3"][$key]['text']}}</textarea>
        </div>
      @endforeach
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Seccion 4</h4>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <div class="mb-3">
          <input type="file" name="opciones[section4][image]" class="form-control">
        </div>
        @if (isset($producto->opciones['section4']['image']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section4']['image']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="opciones[section4][text]" id="summernote7" cols="30"
          rows="5">{{$producto->opciones['section4']['text']}}</textarea>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <h4>Seccion 5</h4>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <textarea name="opciones[section5][text]" id="summernote8" cols="30"
          rows="5">{{$producto->opciones['section5']['text']}}</textarea>
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <div class="mb-3">
          <input type="file" name="opciones[section5][image]" class="form-control">
        </div>
        @if (isset($producto->opciones['section5']['image']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section5']['image']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12 col-md-6 mb-3">
        <h4>Seccion 6</h4>
        <div class="mb-3">
          <input type="file" name="opciones[section6]" class="form-control">
        </div>
        @if (isset($producto->opciones['section6']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section6']) }}" class="img-fluid w-100 fondo">
        </div>
        @endif
      </div>
      <div class="col-sm-12 col-md-6 mb-3">
        <h4>Seccion 7</h4>
        <div class="mb-3">
          <input type="file" name="opciones[section7]" class="form-control">
        </div>
        @if (isset($producto->opciones['section7']))
        <div class="mb-3">
          <img src="{{ asset($producto->opciones['section7']) }}" class="img-fluid w-100 fondo">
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
    background-color: white
  }
</style>

@endpush
@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
  $(document).ready(function() {
      $('#summernote1',).summernote()
      $('#summernote2',).summernote()
      $('#summernote3',).summernote()
      $('#summernote4',).summernote()
      $('#summernote5',).summernote()
      $('#summernote6',).summernote()
      $('#summernote7',).summernote()
      $('#summernote8',).summernote()
    });
</script>
@endpush