@auth
<div class="modern-sidebar">
    <aside class="sidebar-wrapper">
        <div class="sidebar-header">
            <a href="/" class="brand-logo">
                @if($siteLogo)
                    <img src="{{ asset($siteLogo) }}" alt="Logo" class="logo-img">
                @else
                    <span class="brand-text">IDEA</span>
                @endif
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/home') ? 'active' : '' }}">
                        <a href="{{ url('admin/home') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                            </span>
                            <span class="nav-text">Home</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/product-categories*') ? 'active' : '' }}">
                        <a href="{{ url('admin/product-categories') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                            </span>
                            <span class="nav-text">Familias Productos</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/products*') ? 'active' : '' }}">
                        <a href="{{ url('admin/products') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M9 21h6"></path>
                                    <path d="M12 3a6 6 0 0 1 6 6c0 2.5-1.5 4.5-3 6H9c-1.5-1.5-3-3.5-3-6a6 6 0 0 1 6-6z"></path>
                                    <path d="M9 17h6"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Productos</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/comparador') ? 'active' : '' }}">
                        <a href="{{ url('admin/comparador') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                            </span>
                            <span class="nav-text">Comparador</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/proyectos') ? 'active' : '' }}">
                        <a href="{{ url('admin/proyectos') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Proyectos</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/inspiration') ? 'active' : '' }}">
                        <a href="{{ url('admin/inspiration') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Inspiración</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/quienes-somos') ? 'active' : '' }}">
                        <a href="{{ url('admin/quienes-somos') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Quienes Somos</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <span class="section-label">Blog</span>
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/blog-notas') ? 'active' : '' }}">
                        <a href="{{ url('admin/blog-notas') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </span>
                            <span class="nav-text">Notas</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/blog-agenda') ? 'active' : '' }}">
                        <a href="{{ url('admin/blog-agenda') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <span class="nav-text">Agenda</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/blog-videos') ? 'active' : '' }}">
                        <a href="{{ url('admin/blog-videos') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polygon points="23 7 16 12 23 17 23 7"></polygon>
                                    <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                                </svg>
                            </span>
                            <span class="nav-text">Videos</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/blog-academia') ? 'active' : '' }}">
                        <a href="{{ url('admin/blog-academia') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Academia</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="nav-section">
                <span class="section-label">Donde Comprar</span>
                <ul class="nav-list">

                    {{-- <li class="nav-item {{ Request::is('admin/productos') ? 'active' : '' }}">
                        <a href="{{ url('admin/products') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <path d="M16 8h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-2"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Productos</span>
                        </a>
                    </li> --}}
                    <li class="nav-item {{ Request::is('admin/donde-comprar') ? 'active' : '' }}">
                        <a href="{{ url('admin/donde-comprar') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Dónde Comprar</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::routeIs('admin.lugares.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.lugares.index') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </span>
                            <span class="nav-text">Lugares</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="nav-section">
                <span class="section-label">Gestión Perfiles</span>
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/intra') && !Request::is('admin/intra/mi-perfil') ? 'active' : '' }}">
                        <a href="{{ url('admin/intra') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                                    <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                                    <line x1="6" y1="6" x2="6.01" y2="6"></line>
                                    <line x1="6" y1="18" x2="6.01" y2="18"></line>
                                </svg>
                            </span>
                            <span class="nav-text">Intranet</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/intra/mi-perfil') ? 'active' : '' }}">
                        <a href="{{ url('admin/intra/mi-perfil') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <span class="nav-text">Mi Perfil Intra</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/sample-requests*') ? 'active' : '' }}">
                        <a href="{{ url('admin/sample-requests') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 8V21H3V8"></path>
                                    <path d="M1 3H23V8H1V3Z"></path>
                                    <path d="M10 12H14"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Solicitudes Muestra</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/asignacion-proyectos*') ? 'active' : '' }}">
                        <a href="{{ url('admin/asignacion-proyectos') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <polyline points="17 11 19 13 23 9"></polyline>
                                </svg>
                            </span>
                            <span class="nav-text">Asignar Proyectos</span>
                        </a>
                    </li>
                </ul>
            </div>
            {{-- <div class="nav-section">
                <span class="section-label">Zona Privada</span>
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/carrito-content*') ? 'active' : '' }}">
                        <a href="{{ route('carrito-content.index') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Contenido Carrito</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/pedidos*') ? 'active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </span>
                            <span class="nav-text">Pedidos</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/facturas*') ? 'active' : '' }}">
                        <a href="{{ route('admin.invoices.index') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Facturas</span>
                        </a>
                    </li>
                </ul>
            </div> --}}


            <div class="nav-section">
                <span class="section-label">Configuración</span>
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/contacto') ? 'active' : '' }}">
                        <a href="{{ url('admin/contacto') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <span class="nav-text">Contacto</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/newsletter') ? 'active' : '' }}">
                        <a href="{{ url('admin/newsletter') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                            </span>
                            <span class="nav-text">Newsletter</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/clientes') ? 'active' : '' }}">
                        <a href="{{ url('admin/clientes') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <span class="nav-text">Clientes</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/usuarios') ? 'active' : '' }}">
                        <a href="{{ url('admin/usuarios') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                            </span>
                            <span class="nav-text">Usuarios</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/cuenta-profesional') ? 'active' : '' }}">
                        <a href="{{ url('admin/cuenta-profesional') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Cuenta Profesional</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-section">
                {{-- <span class="section-label">Portal Cliente</span>
                <ul class="nav-list">
                    <li class="nav-item {{ Request::is('admin/cuenta-profesional') ? 'active' : '' }}">
                        <a href="{{ url('admin/cuenta-profesional') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Cuenta Profesional</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/intra/mi-perfil') ? 'active' : '' }}">
                        <a href="{{ url('admin/intra/mi-perfil') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <span class="nav-text">Mi Perfil</span>
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item {{ Request::is('admin/intra/mis-proyectos') ? 'active' : '' }}">
                        <a href="{{ url('admin/intra/mis-proyectos') }}" class="nav-link">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 3h7v7H3z"></path>
                                    <path d="M14 3h7v7h-7z"></path>
                                    <path d="M14 14h7v7h-7z"></path>
                                    <path d="M3 14h7v7H3z"></path>
                                </svg>
                            </span>
                            <span class="nav-text">Mis Proyectos</span>
                        </a>
                    </li> --}}
                </ul>
            </div>
        </nav>
    </aside>
</div>

<style>
:root {
    --primary-color: #BC6935;
    --primary-hover: #a35729;
    --sidebar-bg: #ffffff;
    --sidebar-surface: #f5f5f5;
    --text-primary: #1a1a1a;
    --text-secondary: #6b6b6b;
    --text-muted: #9ca3af;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.modern-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 280px;
    background: var(--sidebar-bg);
    z-index: 1000;
    overflow-y: auto;
    overflow-x: hidden;
    transition: width 0.3s ease;
    box-shadow: 2px 0 12px rgba(0, 0, 0, 0.05);
    border-right: 1px solid var(--border-color);
}

.modern-sidebar::-webkit-scrollbar {
    width: 6px;
}

.modern-sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.modern-sidebar::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}

.modern-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.2);
}

.sidebar-wrapper {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 0;
}

.sidebar-header {
    padding: 32px 24px;
    border-bottom: 1px solid var(--border-color);
    background: linear-gradient(135deg, rgba(188, 105, 53, 0.03) 0%, transparent 100%);
}

.brand-logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.brand-logo:hover {
    transform: translateX(4px);
}

.logo-img {
    max-height: 52px;
    width: auto;
    filter: brightness(0) saturate(100%);
}

.brand-text {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: 2px;
    position: relative;
}

.brand-text::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 40px;
    height: 3px;
    background: var(--primary-color);
    border-radius: 2px;
}

.sidebar-nav {
    flex: 1;
    padding: 24px 0;
}

.nav-section {
    margin-bottom: 32px;
    padding: 0 16px;
}

.section-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--text-muted);
    padding: 0 12px 12px;
    margin-bottom: 8px;
}

.nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.nav-item {
    margin-bottom: 4px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 12px;
    color: var(--text-secondary);
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 3px;
    height: 100%;
    background: var(--primary-color);
    transform: translateX(-3px);
    opacity: 0;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: var(--sidebar-surface);
    color: var(--text-primary);
    padding-left: 16px;
}

.nav-link:hover::before {
    transform: translateX(0);
    opacity: 1;
}

.nav-item.active .nav-link {
    background: linear-gradient(135deg, rgba(188, 105, 53, 0.08) 0%, rgba(188, 105, 53, 0.03) 100%);
    color: var(--primary-color);
    padding-left: 16px;
}

.nav-item.active .nav-link::before {
    transform: translateX(0);
    opacity: 1;
}

.nav-icon {
    width: 20px;
    height: 20px;
    min-width: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 14px;
    transition: transform 0.3s ease;
}

.nav-icon svg {
    width: 100%;
    height: 100%;
    stroke-width: 2;
}

.nav-link:hover .nav-icon {
    transform: scale(1.1);
}

.nav-item.active .nav-link .nav-icon {
    transform: scale(1.05);
}

.nav-text {
    font-size: 14px;
    font-weight: 500;
    white-space: nowrap;
    transition: transform 0.3s ease;
}

@media (max-width: 768px) {
    .modern-sidebar {
        width: 260px;
        transform: translateX(-100%);
    }
    
    .modern-sidebar.mobile-open {
        transform: translateX(0);
    }
}

.fade-in {
    animation: fadeIn 0.4s ease forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endauth
