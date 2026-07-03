@extends('layouts.app')
@section('content')
<div class="max-w-[1224px] mx-auto px-4 py-8 max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.downloads.index') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Subir Nuevo Archivo</h1>

    <form action="{{ route('admin.downloads.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Título *</label>
            <input type="text" name="title" value="{{ old('title') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Descripción</label>
            <textarea name="description" rows="3" 
                      class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Archivo *</label>
            <input type="file" name="file" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   required>
            <p class="text-gray-500 text-sm mt-1">Tamaño máximo: 50MB</p>
            @error('file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Categoría</label>
            <input type="text" name="category" value="{{ old('category') }}" 
                   placeholder="Ej: Manuales, Facturas, Documentación" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('category')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Fecha de Expiración</label>
            <input type="date" name="expires_at" value="{{ old('expires_at') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('expires_at')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                <span class="text-gray-700">Activo</span>
            </label>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Asignar a Clientes</label>
            <div class="border rounded-lg p-4 max-h-64 overflow-y-auto">
                @foreach($clientes as $cliente)
                <label class="flex items-center mb-2">
                    <input type="checkbox" name="clientes[]" value="{{ $cliente->id }}" 
                           class="mr-2">
                    <span class="text-gray-700">{{ $cliente->nombre }} {{ $cliente->apellido }} ({{ $cliente->email }})</span>
                </label>
                @endforeach
            </div>
            @error('clientes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Subir Archivo
            </button>
            <a href="{{ route('admin.downloads.index') }}" 
               class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection