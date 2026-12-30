<link rel="stylesheet" href="{{ asset('css/header-page.css') }}">
@if($errors->any())
<div class="alert alert-danger mb-0">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<nav class="head navbar navbar-expand-lg navbar-light bg-dark">
    <div class="px-[26px] flex w-full justify-between items-center">
        <button class="btn btn-menu-open">
            <img src="/Menu.svg" alt="menu" class="img-fluid">
        </button>
        <a href="/">
        <img src="{{ $siteLogo ? asset($siteLogo) : asset('img/3a7a700cd6b2f213a810aa0b5405f76119e8049f.png') }}"
     alt="logo"
     class="img-fluid"
     style="width: 76px; height:10px">
        </a>

        <div class="d-flex justify-content-end align-items-center">
            <button type="button" class="btn text-white d-inline-flex align-items-center justify-content-center search-toggle-btn" onclick="openSearch()"><i class="fa-solid fa-magnifying-glass"></i></button>
            <div class="position-relative">
                <button class="btn text-white icon-modal-login"><i class="fa-regular fa-user"></i></button>
                @if (!Auth::guard('cliente')->check())
                <form action="{{ route('login.cliente') }}" method="POST" class="login py-[37px] px-[53px] bg-white text-center position-absolute w-[392px]" style="z-index: 1000;">
                    @csrf
                    <div class="mb-4 w-full flex justify-center ">
                        <img src="{{ $siteLogo ? asset($siteLogo) : asset('img/3a7a700cd6b2f213a810aa0b5405f76119e8049f.png') }}" alt="Idea Iluminación" class="brightness-0 h-auto max-h-[60px] w-[71px] object-contain"   >
                    </div>
                    <span class="btn position-absolute icon-modal-login" style="top: 10px; right:10px">
                        <img alt="Favoritos" src="{{ asset('img/1686ca1b9013aa2f9daa9a36c5c331d2b089b244.png') }}" class="img-fluid mx-auto d-block" style="width: 22px; height:23px">
                    </span>
                    <h3 class="mb-3 text-black text-center  text-[22px] font-semibold leading-normal">Iniciar sesión</h3>
                    <div class="position-relative mb-3" style="border-bottom: 1px solid #222 !important; width: 100%; margin: auto;">
                        <i class=" position-absolute" style="left: 0px; top: 50%; transform: translateY(-50%); color:#333;"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 13 13" fill="none">
<path d="M11.9173 3.24984C11.9173 2.654 11.4298 2.1665 10.834 2.1665H2.16732C1.57148 2.1665 1.08398 2.654 1.08398 3.24984M11.9173 3.24984V9.74984C11.9173 10.3457 11.4298 10.8332 10.834 10.8332H2.16732C1.57148 10.8332 1.08398 10.3457 1.08398 9.74984V3.24984M11.9173 3.24984L6.50065 7.0415L1.08398 3.24984" stroke="#757575" stroke-linecap="round" stroke-linejoin="round"/>
</svg></i>
                        <input type="email" name="email" class="border-0 p-2  ps-1 autofill:shadow-[inset_0_0_0px_1000px_white] placeholder:text-[#757575] " placeholder="E-mail" style=" width:80%">
                    </div>
                    <div class="position-relative mb-3" style="border-bottom: 1px solid #222 !important; width: 100%; margin: auto;">
                        <i class="position-absolute" style="left: 0px; top: 50%; transform: translateY(-50%); color:#333;"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 14" fill="none">
  <path d="M4.08333 6.4165V4.08317C4.08333 3.30962 4.39062 2.56776 4.93761 2.02078C5.48459 1.47379 6.22645 1.1665 7 1.1665C7.77355 1.1665 8.51541 1.47379 9.06239 2.02078C9.60938 2.56776 9.91667 3.30962 9.91667 4.08317V6.4165M2.91667 6.4165H11.0833C11.7277 6.4165 12.25 6.93884 12.25 7.58317V11.6665C12.25 12.3108 11.7277 12.8332 11.0833 12.8332H2.91667C2.27233 12.8332 1.75 12.3108 1.75 11.6665V7.58317C1.75 6.93884 2.27233 6.4165 2.91667 6.4165Z" stroke="#757575" stroke-linecap="round" stroke-linejoin="round"/>
</svg></i>
                        <input type="password" name="contrasena" class="border-0 p-2  ps-1 autofill:shadow-[inset_0_0_0px_1000px_white] placeholder:text-[#757575]" placeholder="Contraseña" style=" width:80%">
                    </div>
                    <button class="bg-dark text-white btn px-4 py-2 border-pill w-[141px] " style="border-radius: 20px;">Ingresar</button>
                    <p class="mt-3 text-black text-center text-[12px] font-light leading-normal">¿No tienes cuenta? <strong><a href="/solicita-tu-cuenta-profesional" class="text-decoration-none text-black text-center text-[12px] font-semibold leading-normal">solicita tu cuenta profesional</a></strong></p>
                </form>
                @else
                <div class="user-dropdown bg-white position-absolute" style="display: none; z-index: 1000; right: 0; top: 100%; min-width: 220px; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); overflow: hidden;">
<ul class="list-unstyled m-0 py-2">
    <li>
        <a href="/mi-perfil" class="user-dropdown-item d-flex align-items-center justify-content-between text-dark text-decoration-none text-[12px] px-4 py-3">
            <span>Mi perfil</span>
            <img src="/Group.svg" style="width: 24px !important; height: auto !important;" alt="arrow">
        </a>
    </li>
    <!-- <li style="border-top: 2px solid #e5e7eb;">
        <a href="/proceso-compra" class="user-dropdown-item d-flex align-items-center text-[12px] justify-content-between text-dark text-decoration-none px-4 py-6">
            <span>Proceso de compra</span>
            <img src="/Group.svg" style="width: 24px !important; height: auto !important;" alt="arrow">
        </a>
    </li> -->
    <li style="border-top: 2px solid #e5e7eb;">
        <a href="/configuracion" class="user-dropdown-item d-flex align-items-center text-[12px] justify-content-between text-dark text-decoration-none px-4 py-6">
            <span>Configuración</span>
            <img src="/Group.svg" style="width: 24px !important; height: auto !important;" alt="arrow">
        </a>
    </li>
    <li style="border-top: 2px solid #e5e7eb;">
        <a href="{{ route('logout.cliente') }}" class="user-dropdown-item d-flex align-items-center text-[12px] justify-content-between text-dark text-decoration-none px-4 py-3">
            <span>Cerrar sesión</span>
            <img src="/Group.svg" style="width: 24px !important; height: auto !important;" alt="arrow">
        </a>
    </li>
</ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</nav>
<div class="head-spacer {{ request()->routeIs('index') ? 'head-spacer-home' : '' }}" aria-hidden="true"></div>

<div id="search-dropdown" class="search-dropdown">
    <div class="search-dropdown-inner">
        <div class="search-dropdown-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="search-input" placeholder="Buscar productos..." autocomplete="off">
            <button class="search-dropdown-close" onclick="closeSearch()">&times;</button>
        </div>
        <div id="search-results" class="search-dropdown-results" data-lenis-prevent></div>
        <div id="search-loader" class="search-spinner" style="display: none;"></div>
    </div>
</div>

<div class="menu bg-white position-fixed top-0 rounded-r-[26px] overflow-hidden" style="display:none; z-index: 1050;">
    <ul class="list-unstyled">
        <li>
            <div class="d-flex align-items-center justify-content-between me-3">
                <div class="position-relative pt-[31px] pb-[32px]">
                    <div class="border-0 p-2 rounded ps-5"  ></div>
                </div>
                <span class="cursor-pointer btn-menu-close"><img src="/Xcircle.svg" alt="xmark"></span>
            </div>
        </li>
        <li class=""><a href="/" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Home</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/productos" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Productos</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/comparador" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Comparador</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/proyectos" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Proyectos</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/inspiracion" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Inspiracion</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/blog" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Blog</span><img src="/Group.svg" alt="arrow"></a></li>
        <li class=""><a href="/donde-comprar" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Donde comprar</span><img src="/Group.svg" alt="arrow"></a></li>
        {{-- <li class=""><a href="/quienes-somos" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Quienes somos</span><img src="/Group.svg" alt="arrow"></a></li> --}}
        <li class=""><a href="/contacto" class="menu-item-link d-flex align-items-center justify-content-between text-dark text-decoration-none py-[19px] ps-4 pe-3 w-100"><span>Contacto</span><img src="/Group.svg" alt="arrow"></a></li>
    </ul>
</div>

<style>
.head {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1040;
    height: 110px;
    min-height: 110px;
    transform: translateY(0);
    transition: height 0.28s ease, min-height 0.28s ease, transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.34s ease;
    will-change: transform;
}
.head .container {
    height: 100%;
}
.head.header-compact {
    height: 70px;
    min-height: 70px;
}
.head.header-hidden {
    transform: translateY(-100%);
}
.head.header-visible {
    transform: translateY(0);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
}
.head-spacer {
    height: 110px;
}
.head-spacer-home {
    display: none;
}
.menu { transform: translateX(-100%); transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1); }
.menu.active { transform: translateX(0); }
.menu.closing { transform: translateX(-100%); }
.menu-item-link { position: relative; transition: all 0.3s ease; cursor: pointer; }
.menu-item-link:hover { transform: translateX(8px); color: #BC6935 !important; }
.menu-item-link:hover a { background: linear-gradient(180deg, rgba(188, 105, 53, 0) 0%, rgba(255, 255, 255, 0.95) 50%, rgba(188, 105, 53, 0) 100%); }
.menu-item-link:hover a img { transform: translateX(3px); transition: transform 0.3s ease; }

.search-dropdown { position: fixed; top: 109px; left: 0; right: 0; z-index: 11000; background: linear-gradient(to bottom, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.4) 100%);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px); box-shadow: 0 8px 32px rgba(0,0,0,0.5); visibility: hidden; pointer-events: none; }
.head.header-compact ~ .search-dropdown {
    top: 70px;
}
.search-dropdown.active { visibility: visible; pointer-events: auto; }
.search-dropdown-inner { max-width: 1000px; margin: 0 auto; padding: 18px 24px; opacity: 0; transform: translateY(-12px); transition: transform 0.3s ease, opacity 0.3s ease; }
.search-dropdown.active .search-dropdown-inner { opacity: 1; transform: translateY(0); }
.search-dropdown-input-wrap { display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #fff; padding-bottom: 14px; }
.search-dropdown-input-wrap i { color: #fff; font-size: 16px; }
#search-input { flex: 1; background: transparent; border: none; color: #fff; font-size: 16px; font-weight: 400; padding: 4px 0; outline: none; }
#search-input::placeholder { color: #fff; }
.search-see-all { display: block; grid-column: 1 / -1; margin-top: 12px; padding: 10px 0; color: #fff; font-size: 14px; text-align: right; text-decoration: none; opacity: 0.85; }
.search-see-all:hover { color: #BC6935; opacity: 1; }
.search-dropdown-close { background: none; border: none; color: rgba(255,255,255,0.5); font-size: 24px; cursor: pointer; padding: 0 4px; line-height: 1; }
.search-dropdown-close:hover { color: #fff; }
.search-dropdown-results { max-height: 350px; overflow-y: scroll; margin-top: 10px; padding-right: 4px; }
.search-dropdown-results::-webkit-scrollbar { width: 3px; }
.search-dropdown-results::-webkit-scrollbar-track { background: transparent; }
.search-dropdown-results::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
.search-card { display: flex; align-items: center; gap: 14px; padding: 10px 8px; text-decoration: none !important; transition: background 0.2s ease; border-radius: 8px; }
.search-card:hover { background: rgba(255,255,255,0.08); }
.search-card img { width: 50px; height: 50px; object-fit: contain; border-radius: 6px; background: #fff; padding: 3px; }
.search-card h4 { color: #fff; margin: 0; font-size: 17px; font-weight: 400; line-height: 1.3; }
.search-card span { color: #BC6935; font-size: 14px; font-weight: 600; letter-spacing: 0.5px; }
.search-spinner { width: 28px; height: 28px; border: 2px solid rgba(255,255,255,0.1); border-top-color: #BC6935; border-radius: 50%; animation: spin 0.8s linear infinite; margin: 20px auto; }
@keyframes spin { to { transform: rotate(360deg); } }
.search-no-results { text-align: center; color: rgba(255,255,255,0.4); padding: 20px 0; font-size: 14px; }
.search-toggle-btn { min-width: 40px; min-height: 40px; }

.login {
    display: block !important;
    visibility: hidden;
    opacity: 0;
    pointer-events: none;
    transform: translateY(-14px) scale(0.98);
    transform-origin: top right;
    transition: opacity 0.26s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0.26s, box-shadow 0.26s ease;
    box-shadow: 0 18px 48px rgba(0, 0, 0, 0);
}
.login.active {
    visibility: visible;
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0) scale(1);
    transition-delay: 0s;
    box-shadow: 0 18px 48px rgba(0, 0, 0, 0.18);
}

.user-dropdown { transform: translateY(-10px); opacity: 0; transition: all 0.25s ease; pointer-events: none; }
.user-dropdown.active { display: block !important; transform: translateY(0); opacity: 1; pointer-events: auto; }
.user-dropdown-item { position: relative; transition: all 0.3s ease; font-size: 14px; font-weight: 500; }
.user-dropdown-item:hover { background: linear-gradient(90deg, rgba(188, 105, 53, 0.08) 0%, rgba(255, 255, 255, 0) 100%); transform: translateX(4px); color: #BC6935 !important; }
.user-dropdown-item:hover img { transform: translateX(3px); transition: transform 0.3s ease; }
.user-dropdown-item img { width: 12px; height: 12px; opacity: 0.4; }
.user-dropdown-item:hover img { opacity: 1; }
</style>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = { theme: { extend: { fontFamily: { montserrat: ['Montserrat', 'sans-serif'], inter: ['Inter', 'sans-serif'] } } } }

    function openSearch() {
        const header = document.querySelector('.head');
        const loginForm = document.querySelector('.login');
        const userDropdown = document.querySelector('.user-dropdown');
        const menu = document.querySelector('.menu');

        loginForm?.classList.remove('active');
        userDropdown?.classList.remove('active');
        if (menu) {
            menu.classList.remove('active', 'closing');
            menu.style.display = 'none';
        }

        header?.classList.remove('header-hidden');
        header?.classList.add('header-visible', 'header-interaction-open');
        if ((window.scrollY || window.pageYOffset || 0) > 110) {
            header?.classList.add('header-compact');
        }
        document.getElementById('search-dropdown').classList.add('active');
        setTimeout(() => document.getElementById('search-input').focus(), 300);
        if (typeof lenis !== 'undefined') lenis.stop();
    }

    function closeSearch() {
        document.querySelector('.head')?.classList.remove('header-interaction-open');
        document.getElementById('search-dropdown').classList.remove('active');
        document.getElementById('search-input').value = '';
        document.getElementById('search-results').innerHTML = '';
        if (typeof lenis !== 'undefined') lenis.start();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnMenuOpen = document.querySelector('.btn-menu-open');
        const btnMenuClose = document.querySelector('.btn-menu-close');
        const menu = document.querySelector('.menu');
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        const loader = document.getElementById('search-loader');
        const iconLoginBtns = document.querySelectorAll('.icon-modal-login');
        const loginForm = document.querySelector('.login');
        const userDropdown = document.querySelector('.user-dropdown');
        const header = document.querySelector('.head');
        let debounceTimer;
        const headerHeight = header?.offsetHeight || 110;
        let lastScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        let scrollTicking = false;

        function showHeader() {
            header?.classList.remove('header-hidden');
            header?.classList.add('header-visible');
        }

        function hideHeader() {
            header?.classList.remove('header-visible');
            header?.classList.add('header-hidden');
        }

        function hasHeaderInteractionOpen() {
            const searchOpen = document.getElementById('search-dropdown')?.classList.contains('active');
            const menuOpen = menu?.classList.contains('active');
            const loginOpen = loginForm?.classList.contains('active');
            const userOpen = userDropdown?.classList.contains('active');
            return header?.classList.contains('header-interaction-open') || searchOpen || menuOpen || loginOpen || userOpen;
        }

        function updateHeaderOnScroll() {
            if (!header) return;

            const currentScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
            const delta = currentScrollY - lastScrollY;
            header.classList.toggle('header-compact', currentScrollY > headerHeight);

            if (currentScrollY <= headerHeight || hasHeaderInteractionOpen()) {
                showHeader();
            } else if (delta > 4) {
                hideHeader();
            } else if (delta < -3) {
                showHeader();
            }

            lastScrollY = currentScrollY;
            scrollTicking = false;
        }

        function requestHeaderUpdate() {
            if (scrollTicking) return;
            scrollTicking = true;
            requestAnimationFrame(updateHeaderOnScroll);
        }

        function openMenu() {
            closeSearch();
            header?.classList.add('header-interaction-open');
            showHeader();
            menu.style.display = 'block';
            menu.offsetHeight;
            setTimeout(() => { menu.classList.add('active'); menu.classList.remove('closing'); }, 10);
        }

        function closeMenu() {
            header?.classList.remove('header-interaction-open');
            menu.classList.add('closing');
            menu.classList.remove('active');
            setTimeout(() => { if (menu.classList.contains('closing')) { menu.style.display = 'none'; menu.classList.remove('closing'); } }, 350);
        }

        // Toggle login form or user dropdown
        iconLoginBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                closeSearch();
                if (loginForm) {
                    loginForm.classList.toggle('active');
                }
                if (userDropdown) {
                    userDropdown.classList.toggle('active');
                }
                if (loginForm?.classList.contains('active') || userDropdown?.classList.contains('active')) {
                    header?.classList.add('header-interaction-open');
                    showHeader();
                } else {
                    header?.classList.remove('header-interaction-open');
                }
            });
        });

        // Close dropdown/login when clicking outside
        document.addEventListener('click', (e) => {
            const userArea = document.querySelector('.icon-modal-login')?.closest('.position-relative');
            if (userArea && !userArea.contains(e.target)) {
                if (loginForm) loginForm.classList.remove('active');
                if (userDropdown) userDropdown.classList.remove('active');
                header?.classList.remove('header-interaction-open');
            }
        });

        btnMenuOpen?.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); openMenu(); });
        btnMenuClose?.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); closeMenu(); });
        document.addEventListener('click', (e) => { if (menu.classList.contains('active') && !menu.contains(e.target) && !btnMenuOpen.contains(e.target)) closeMenu(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSearch(); });
        window.addEventListener('scroll', requestHeaderUpdate, { passive: true });
        showHeader();

        if (searchInput) {
            searchInput.addEventListener('keydown', (e) => {
                if (e.key !== 'Enter') return;
                const query = searchInput.value.trim();
                if (query.length < 2) return;
                e.preventDefault();
                window.location.href = `/productos?buscar=${encodeURIComponent(query)}`;
            });

            searchInput.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                const query = e.target.value.trim();
                if (query.length < 2) { searchResults.innerHTML = ''; loader.style.display = 'none'; return; }
                debounceTimer = setTimeout(() => {
                    loader.style.display = 'block';
                    searchResults.innerHTML = '';
                    fetch(`/api/buscar-productos?nombre=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(products => {
                        loader.style.display = 'none';
                        if (products.length === 0) {
                            searchResults.innerHTML = '<p class="search-no-results">No se encontraron productos.</p>';
                            return;
                        }
                        searchResults.innerHTML = products.map(p => `
                            <a href="/producto/${p.id}" class="search-card">
                                <img src="${p.image_url || '/img/placeholder.png'}" alt="${p.name || 'Producto'}" onerror="this.src='/img/placeholder.png'">
                                <div>
                                    <span>${p.code || ''}</span>
                                    <h4>${p.name || 'Sin nombre'}</h4>
                                </div>
                            </a>
                        `).join('') + `
                            <a href="/productos?buscar=${encodeURIComponent(query)}" class="search-see-all">Ver todos los resultados para «${query.replace(/[<>&"]/g, '')}» →</a>
                        `;
                    })
                    .catch(() => { loader.style.display = 'none'; });
                }, 300);
            });
        }

        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('search-dropdown');
            if (dropdown.classList.contains('active') && !dropdown.contains(e.target) && !e.target.closest('.search-toggle-btn')) {
                closeSearch();
            }
        });
    });
</script>
