@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="login-page">
    <div class="login-card">
        @if($siteLogo)
            <div class="login-logo">
                <img src="{{ asset($siteLogo) }}" alt="Logo" class="logo-img">
            </div>
        @else
            <div class="login-brand">IDEA</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="login-field">
                <label for="email">Email</label>
                <input id="email" type="email"
                    class="login-input @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}"
                    required autocomplete="email" autofocus
                    placeholder="usuario@ejemplo.com">
                @error('email')
                    <span class="login-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field">
                <label for="password">Contraseña</label>
                <div class="password-wrapper">
                    <input id="password" type="password"
                        class="login-input @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password"
                        placeholder="••••••••">
                    <button type="button" class="eye-btn" onclick="togglePassword()" tabindex="-1">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eye-off-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="login-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-remember">
                <label class="remember-label">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Recordarme</span>
                </label>
            </div>

            <button type="submit" class="login-btn">Ingresar</button>
        </form>
    </div>
</div>

<style>
.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
}

.login-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 48px 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    border: 1px solid #e5e7eb;
}

.login-logo {
    text-align: center;
    margin-bottom: 40px;
}

.logo-img {
    max-height: 52px;
    width: auto;
    filter: brightness(0) saturate(100%);
}

.login-brand {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #1a1a1a;
    margin-bottom: 40px;
    position: relative;
    display: inline-block;
    width: 100%;
}

.login-field {
    margin-bottom: 20px;
}

.login-field label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: #6b6b6b;
    margin-bottom: 8px;
}

.login-input {
    width: 100%;
    height: 44px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: 0 14px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    box-sizing: border-box;
}

.login-input:focus {
    border-color: #BC6935;
    box-shadow: 0 0 0 2px rgba(188,105,53,0.1);
}

.login-input.is-invalid {
    border-color: #dc3545;
}

.login-error {
    display: block;
    font-size: 12px;
    color: #dc3545;
    margin-top: 4px;
}

.password-wrapper {
    position: relative;
}

.password-wrapper .login-input {
    padding-right: 44px;
}

.eye-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #9ca3af;
    padding: 0;
    display: flex;
    align-items: center;
    transition: color 0.2s ease;
}

.eye-btn:hover {
    color: #1a1a1a;
}

.eye-btn svg {
    width: 18px;
    height: 18px;
}

.login-remember {
    margin-bottom: 24px;
}

.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #6b6b6b;
    cursor: pointer;
}

.remember-label input[type="checkbox"] {
    accent-color: #BC6935;
    width: 15px;
    height: 15px;
    cursor: pointer;
}

.login-btn {
    width: 100%;
    height: 44px;
    background: #BC6935;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease;
    letter-spacing: 0.5px;
}

.login-btn:hover {
    background: #a35729;
}
</style>

<script>
function togglePassword() {
    var input = document.getElementById('password');
    var eyeOn = document.getElementById('eye-icon');
    var eyeOff = document.getElementById('eye-off-icon');
    if (input.type === 'password') {
        input.type = 'text';
        eyeOn.style.display = 'none';
        eyeOff.style.display = 'block';
    } else {
        input.type = 'password';
        eyeOn.style.display = 'block';
        eyeOff.style.display = 'none';
    }
}
</script>
@endsection
