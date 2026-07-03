@extends('layouts.app')
@section('content')
<div class="main-content" style="overflow-x: hidden; margin-top: 100px">
  <table id="table" class="display" style="margin-top: 100px">
    <thead>
      <tr>
        <th>Titulo</th>
        <th>Accion</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($productos as $item)
      <tr>
        <td><strong>{{$item->content1}}</strong> {{$item->content2}}</td>
        <td>
          <a href="{{ route('admin.producto.edit', ['id'=> $item]) }}" class="btn btn-primary"><i class="far fa-edit"></i></a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>  
</div>
@endsection
@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />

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
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
  $(document).ready( function () {
    $('#table').DataTable({
      language: {
        url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json',
    }
  })});
</script>
@endpush