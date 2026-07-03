@extends('layouts.app')

@section('content')
<div class="admin-page">
  <div class="page-header">
    <h1 class="page-title">Crear usuario</h1>
  </div>

  <div class="form-card">
    <form method="POST" action="{{ route('admin.usuario.store') }}" class="ui-form">
      @csrf

      <div class="form-field">
        <label class="form-label">E-Mail</label>
        <input id="email" type="email" name="email"
               value="{{ old('email') }}"
               class="form-input @error('email') input-error @enderror"
               required autocomplete="email">
        @error('email')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field">
        <label class="form-label">Nombre</label>
        <input id="name" type="text" name="name"
               value="{{ old('name') }}"
               class="form-input @error('name') input-error @enderror"
               required autocomplete="name">
        @error('name')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-field">
        <label class="form-label">Contraseña</label>
        <input id="password" type="password" name="password"
               class="form-input @error('password') input-error @enderror"
               required>
        @error('password')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary-ui">
          Crear usuario
        </button>
      </div>
    </form>
  </div>
</div>
@endsection


@push('css')
<style>
.admin-page {
  margin-left: 280px;
  padding: 32px 40px;
}

.page-header {
  margin-bottom: 24px;
}

.page-title {
  font-size: 26px;
  font-weight: 600;
  color: #1a1a1a;
}

.form-card {
  background: white;
  border-radius: 12px;
  padding: 28px;
  border: 1px solid #e5e7eb;
  max-width: 640px;
}

.ui-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.form-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-label {
  font-size: 14px;
  font-weight: 500;
  color: #374151;
}

.form-input {
  height: 42px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  padding: 0 12px;
  font-size: 14px;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-input:focus {
  outline: none;
  border-color: #BC6935;
  box-shadow: 0 0 0 2px rgba(188,105,53,0.15);
}

.input-error {
  border-color: #dc2626;
}

.error-text {
  font-size: 13px;
  color: #dc2626;
}

.form-actions {
  margin-top: 10px;
}

.btn-primary-ui {
  background: #BC6935;
  color: white;
  height: 42px;
  padding: 0 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: background 0.2s ease;
}

.btn-primary-ui:hover {
  background: #a35729;
}

@media (max-width: 768px) {
  .admin-page {
    margin-left: 0;
    padding: 24px 16px;
  }

  .form-card {
    max-width: 100%;
  }
}
</style>
@endpush
