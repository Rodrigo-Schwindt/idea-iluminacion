@auth

<div class="navbar-bg "></div>
<nav class="navbar navbar-expand-lg main-navbar">
    <ul class="navbar-nav ml-auto ">
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-user">
                <img alt="image" src="{{ asset('img/avatar/avatar-1.png') }}" class="rounded-circle mr-1">
                <div class="d-sm-none d-lg-inline-block">
                    Hola, {{ substr(auth()->user()->name, 0, 10) }}
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item has-icon edit-profile" href="{{ route('profile.edit') }}">
                    <i class="fa fa-user"></i> Editar perfil
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>

<style>
.navbar-bg {
    height: 105px;
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    position: fixed;
    top: 0;
    left: 280px;
    right: 0;
    z-index: 998;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.main-navbar {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    position: fixed;
    top: 0;
    left: 280px;
    right: 0;
    z-index: 999;
}

.nav-link-user {
    color: #6b6b6b !important;
    transition: color 0.3s ease;
}

.nav-link-user:hover {
    color: #1a1a1a !important;
}

.nav-link-user img {
    border: 2px solid #e5e7eb;
    transition: border-color 0.3s ease;
}

.nav-link-user:hover img {
    border-color: #BC6935;
}

.dropdown-menu {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
    padding: 8px !important;
    margin-top: 12px !important;
}

.dropdown-title {
    color: #1a1a1a !important;
    background: linear-gradient(135deg, rgba(188, 105, 53, 0.05) 0%, transparent 100%);
    padding: 16px !important;
    margin: -8px -8px 8px -8px !important;
    border-radius: 12px 12px 0 0 !important;
    font-weight: 600;
}

.dropdown-item {
    color: #6b6b6b !important;
    border-radius: 8px !important;
    padding: 12px !important;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background: rgba(0, 0, 0, 0.05) !important;
    color: #1a1a1a !important;
}

.dropdown-item.text-danger {
    color: #ef4444 !important;
}

.dropdown-item.text-danger:hover {
    background: rgba(239, 68, 68, 0.08) !important;
    color: #ef4444 !important;
}

.dropdown-divider {
    border-top: 1px solid #e5e7eb !important;
    margin: 8px 0 !important;
}

.dropdown-item i {
    margin-right: 8px;
    width: 20px;
    text-align: center;
}

@media (max-width: 768px) {
    .navbar-bg,
    .main-navbar {
        left: 0;
    }
}
</style>
@endauth