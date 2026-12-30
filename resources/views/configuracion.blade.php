@extends('layouts.apppage')
@section('title', 'Mi cuenta')
@section('noindex', '1')
@section('content')

<div class="bg-[#D9D9D9]">
  <div class="max-w-[1224px] mx-auto py-5 max-[1199px]:px-4">
    <h1 style="font-size: 42px" class="max-[1199px]:!text-[28px] font-light">¡Hola {{ $cliente->nombre }}!</h1>
  </div>
</div>

<div class="bg-[#fff]">
  <form action="{{ route('cliente.actualizar') }}" method="post" class="max-w-[1224px] mx-auto px-4 pt-[91px] pb-[44px] max-[1199px]:pt-[48px]">
    @csrf
    <div class="flex flex-col gap-y-12">

      <div class="text-[16px] font-semibold -mb-4"><i class="fa-regular fa-user mr-2"></i> Información personal</div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Nombre</label>
          <input type="text" name="nombre" value="{{ $cliente->nombre }}" class="custom-input-line">
        </div>
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Apellido</label>
          <input type="text" name="apellido" value="{{ $cliente->apellido }}" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Email</label>
          <input type="email" name="email" readonly value="{{ $cliente->email }}" class="custom-input-line">
        </div>
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Teléfono</label>
          <input type="text" name="telefono" value="{{ $cliente->telefono }}" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Dirección</label>
          <input type="text" name="direccion" value="{{ $cliente->direccion }}" class="custom-input-line">
        </div>
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Código Postal</label>
          <input type="text" name="codigo_postal" value="{{ $cliente->codigo_postal }}" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Perfil profesional</label>
          <select name="rol_id" class="custom-input-line">
            <option value="1" @if($cliente->rol_id == 1) selected @endif>Arquitecto/a</option>
            <option value="2" @if($cliente->rol_id == 2) selected @endif>Diseñador de Interiores</option>
            <option value="3" @if($cliente->rol_id == 3) selected @endif>Lighting Designer</option>
            <option value="4" @if($cliente->rol_id == 4) selected @endif>Paisajista</option>
            <!-- <option value="5" @if($cliente->rol_id == 5) selected @endif>Comercializador</option> -->
          </select>
        </div>
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Empresa</label>
          <input type="text" name="empresa" value="{{ $cliente->empresa }}" class="custom-input-line">
        </div>
      </div>

      <div class="text-[16px] font-semibold mt-4 -mb-4"><i class="fa-solid fa-lock mr-2"></i> Seguridad</div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Contraseña actual</label>
          <input type="password" name="contrasena" class="custom-input-line">
        </div>
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Nueva contraseña</label>
          <input type="password" name="password" class="custom-input-line">
        </div>
      </div>

      <div class="flex flex-wrap gap-x-[75px] gap-y-8 max-[1199px]:flex-col max-[1199px]:gap-x-0">
        <div class="w-full md:w-[30%] min-w-[411px] max-[1199px]:min-w-0 max-[1199px]:w-full">
          <label class="block text-black text-[16px] font-semibold leading-normal mb-3">Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="custom-input-line">
        </div>
      </div>

      <div>
        <button type="submit" class="px-12 py-2 text-white bg-[#00000099] rounded-[30px] hover:bg-black transition-colors duration-300">
          Guardar cambios
        </button>
      </div>

      <div>
        <div class="text-[16px] font-semibold mb-4"><i class="fa-solid fa-x mr-2"></i> Eliminación de cuenta</div>
        <button type="button" class="px-12 py-2 text-white bg-[#00000099] rounded-[30px] hover:bg-black transition-colors duration-300"
          data-bs-toggle="modal" data-bs-target="#staticBackdrop">
          Eliminar cuenta
        </button>
      </div>

    </div>
  </form>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
  aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <form action="{{ route('cliente.eliminar') }}" method="post" class="modal-dialog">
    @csrf
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Seguro de eliminar cuenta
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-danger">Eliminar</button>
      </div>
    </div>
  </form>
</div>

@endsection
<style>
  .custom-input-line {
    width: 100%;
    background-color: transparent;
    border: none;
    border-bottom: 1px solid #212529;
    padding: 0.5rem;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
    font-size: 16px;
  }
  .custom-input-line:focus {
    border-bottom-color: #000;
  }
  select.custom-input-line {
    background-color: transparent;
  }
</style>
@push('scripts')
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          montserrat: ['Montserrat', 'sans-serif'],
          inter: ['Inter', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
@endpush
