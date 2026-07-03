{{-- @php $docProduct = $sourceProduct ?? $product; @endphp

<div class="flex flex-col lg:flex-row justify-end items-stretch lg:items-center gap-[24px] max-[1199px]:gap-[10px] prod-anim">
    @auth('cliente')
        @if($docProduct->cad_url)
        <a href="{{ route('producto.descargar', [$product->id, 'cad']) }}" target="_blank"
            class="text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] border border-black flex gap-[10px]"
            style="color: black; border: 1px solid black; border-radius:6px">
            <img src='/download.svg' alt='download' class="w-[14px] h-[17px]">
            Descargar Bloques CAD
        </a>
        @endif

        @if($docProduct->catalog_url)
        <a href="{{ route('producto.descargar', [$product->id, 'catalogo']) }}" target="_blank"
            class="text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] border border-black flex gap-[10px]"
            style="color: black; border: 1px solid black; border-radius:6px">
            <img src='/download.svg' alt='download'>
            Descargar Catálogo
        </a>
        @endif

        @if($docProduct->photometric_url)
        <a href="{{ route('producto.descargar', [$product->id, 'fotometrico']) }}" target="_blank"
            class="text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] border border-black flex gap-[10px]"
            style="color: black; border: 1px solid black; border-radius:6px">
            <img src='/download.svg' alt='download'>
            Descargar Curvas Fotométricas
        </a>
        @endif

        <a href="{{ route('producto.descargar', [$product->id, 'ficha-tecnica']) }}" target="_blank"
            class="text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] border border-black flex gap-[10px]"
            style="color: black; border: 1px solid black; border-radius:6px">
            <img src='/download.svg' alt='download'>
            Descargar Ficha Técnica
        </a>
    @endauth

    @guest('cliente')
        @if($docProduct->cad_url)
        <button type="button" onclick="openLoginModal(event)"
            class="opacity-40 text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] flex gap-[10px] cursor-pointer"
            style="color: black; border: 1px solid black; border-radius:6px; background: none;">
            <img src='/download.svg' alt='download' class="w-[14px] h-[17px]">
            Descargar Bloques CAD
        </button>
        @endif

        @if($docProduct->catalog_url)
        <button type="button" onclick="openLoginModal(event)"
            class="opacity-40 text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] flex gap-[10px] cursor-pointer"
            style="color: black; border: 1px solid black; border-radius:6px; background: none;">
            <img src='/download.svg' alt='download'>
            Descargar Catálogo
        </button>
        @endif

        @if($docProduct->photometric_url)
        <button type="button" onclick="openLoginModal(event)"
            class="opacity-40 text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] flex gap-[10px] cursor-pointer"
            style="color: black; border: 1px solid black; border-radius:6px; background: none;">
            <img src='/download.svg' alt='download'>
            Descargar Curvas Fotométricas
        </button>
        @endif

        <a href="{{ route('producto.descargar', [$product->id, 'ficha-tecnica']) }}" target="_blank"
            class="text-black text-center text-[15px] max-[1199px]:text-[12px] justify-center items-center font-semibold leading-normal w-full lg:w-[270px] h-[41px] rounded-[4px] border border-black flex gap-[10px]"
            style="color: black; border: 1px solid black; border-radius:6px">
            <img src='/download.svg' alt='download'>
            Descargar Ficha Técnica
        </a>

        <button type="button" onclick="openLoginModal(event)"
            class="text-white text-center text-[15px] font-semibold leading-normal rounded-[20px] bg-black/60 w-full lg:w-[107px] h-[41px] justify-center flex items-center cursor-pointer"
            style="border: none; border-radius: 20px; background-color: #00000099;">
            Conseguir
        </button>
    @endguest
</div>

@guest('cliente')
@once
@push('css')
<style>
#loginModalOverlay {
    opacity: 0;
    transition: opacity 0.22s ease;
}
#loginModalOverlay .login-modal-card {
    transform: translateY(12px) scale(0.98);
    opacity: 0;
    transition: transform 0.24s ease, opacity 0.24s ease;
}
#loginModalOverlay.is-open {
    opacity: 1;
}
#loginModalOverlay.is-open .login-modal-card {
    transform: translateY(0) scale(1);
    opacity: 1;
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    if (window._loginModalInitFromDownloads) return;
    window._loginModalInitFromDownloads = true;

    const loginAction = @json(route('login.cliente'));
    const csrfToken = @json(csrf_token());
    const logoUrl = @json(asset('img/3a7a700cd6b2f213a810aa0b5405f76119e8049f.png'));
    const closeIconUrl = @json(asset('img/1686ca1b9013aa2f9daa9a36c5c331d2b089b244.png'));

    function buildOverlay() {
        const overlay = document.createElement('div');
        overlay.id = 'loginModalOverlay';
        overlay.style.display = 'none';
        overlay.style.position = 'fixed';
        overlay.style.inset = '0';
        overlay.style.background = 'rgba(0,0,0,0.5)';
        overlay.style.zIndex = '40';
        overlay.style.justifyContent = 'center';
        overlay.style.alignItems = 'center';
        overlay.innerHTML = `
            <form action="${loginAction}" method="POST" class="login-modal-card py-[37px] px-[53px] bg-white text-center z-50 relative w-[392px]" style="border-radius:16px; z-index:50; box-shadow:0 8px 32px rgba(0,0,0,0.2);">
                <input type="hidden" name="_token" value="${csrfToken}">
                <div class="mb-4 w-full flex justify-center">
                    <img src="${logoUrl}" alt="logo" class="brightness-0 h-auto max-h-[60px] w-[71px] object-contain">
                </div>
                <span onclick="closeLoginModal()" class="btn absolute" style="top:10px; right:10px; cursor:pointer;">
                    <img src="${closeIconUrl}" class="img-fluid mx-auto d-block" style="width:22px; height:23px" alt="close">
                </span>
                <h3 class="mb-3 text-black text-center text-[22px] font-semibold leading-normal">Iniciar sesion</h3>
                <div class="relative mb-3" style="border-bottom:1px solid #222; width:100%; margin:auto;">
                    <input type="email" name="email" class="border-0 p-2 ps-1 placeholder:text-[#757575]" placeholder="E-mail" style="width:80%" required>
                </div>
                <div class="relative mb-3" style="border-bottom:1px solid #222; width:100%; margin:auto;">
                    <input type="password" name="contrasena" class="border-0 p-2 ps-1 placeholder:text-[#757575]" placeholder="Contrasena" style="width:80%" required>
                </div>
                <button class="bg-dark text-white btn px-4 py-2 border-pill w-[141px]" style="border-radius:20px;">Ingresar</button>
                <p class="mt-3 text-black text-center text-[12px] font-light leading-normal">No tienes cuenta? <strong><a href="/solicita-tu-cuenta-profesional" class="text-decoration-none text-black text-center text-[12px] font-semibold leading-normal">solicita tu cuenta profesional</a></strong></p>
            </form>
        `;
        document.body.appendChild(overlay);
        return overlay;
    }

    function ensureOverlay() {
        let overlay = document.getElementById('loginModalOverlay');
        if (!overlay) {
            overlay = buildOverlay();
        } else {
            const card = overlay.querySelector('.login-modal-card') || overlay.querySelector('form');
            if (card && !card.classList.contains('login-modal-card')) {
                card.classList.add('login-modal-card');
            }
            if (overlay.parentElement !== document.body) {
                document.body.appendChild(overlay);
            }
        }
        return overlay;
    }

    window.openLoginModal = function (event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const overlay = ensureOverlay();
        overlay.style.display = 'flex';
        requestAnimationFrame(function () {
            overlay.classList.add('is-open');
        });
    };

    window.closeLoginModal = function () {
        const overlay = document.getElementById('loginModalOverlay');
        if (!overlay) return;
        overlay.classList.remove('is-open');
        setTimeout(function () {
            overlay.style.display = 'none';
        }, 220);
    };

    document.addEventListener('click', function (e) {
        const overlay = document.getElementById('loginModalOverlay');
        if (overlay && e.target === overlay) {
            window.closeLoginModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.closeLoginModal();
        }
    });
})();
</script>
@endpush
@endonce
@endguest --}}
