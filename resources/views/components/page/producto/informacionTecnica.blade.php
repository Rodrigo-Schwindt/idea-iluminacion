<div class="grid grid-cols-1 md:grid-cols-2 gap-[24px] prod-anim">

<div class="text-center">
    <div class="p-4 h-[500px] max-[1199px]:h-auto bg-[#fff] rounded-lg" style="position: relative;">
        <a id="product-main-link"
           data-lightbox="product-main"
           href="{{ $product->display_image }}"
           style="display:inline-block;">
            <img id="product-main-image"
                 src="{{ $product->display_image }}"
                 class="h-[452px] max-[1199px]:h-auto max-[1199px]:max-h-[300px] w-auto max-[1199px]:w-full object-contain transition-opacity duration-300"
                 alt="{{ $product->name }}">
        </a>
        <div style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; border-radius: 6px; background: rgba(0,0,0,0.1); pointer-events: none; z-index: 1;"></div>
    </div>
    
    <div id="color-variants-container" class="mt-4 flex justify-center gap-[24px] items-center flex-wrap"
         style="{{ (!isset($hasColorVariants) || !$hasColorVariants) ? 'display:none;' : '' }}">
        @if(isset($hasColorVariants) && $hasColorVariants)
            @foreach($colorVariants as $variant)
                @php
                    $variantData = $variant->pimcore_data;
                    $colorName = $variantData['color'] ?? 'N/A';
                    $colorHex = \App\Models\ColorConfig::getHex($colorName);
                    $isActive = $variant->id === $product->id;
                @endphp
                <button
                    type="button"
                    data-product-id="{{ $variant->id }}"
                    class="color-selector {{ $isActive ? 'active' : '' }} w-[33px] h-[33px] rounded-full border-[2px] transition-all hover:scale-110"
                    style="background-color: {{ $colorHex }};
                           border-color: {{ $isActive ? '#BC6935' : '#fff' }};
                           {{ $isActive ? 'box-shadow: 0 0 0 2px white inset;' : '' }}"
                    title="{{ $colorName }}">
                </button>
            @endforeach
        @endif
    </div>
</div>
  
    <div>
        
        @php
            $data = $product->pimcore_data ?? [];

            $allFamilyPadres = $carouselVariants ?? collect();

            $potenciaValues = $allFamilyPadres
                ->map(fn($p) => $p->pimcore_data['power'] ?? null)
                ->filter(fn($v) => !is_null($v) && $v !== '')
                ->unique()
                ->sortBy(fn($v) => (float) preg_replace('/[^0-9.]/', '', $v))
                ->map(fn($v) => preg_match('/^\d+(\.\d+)?$/', trim((string)$v)) ? trim($v) . 'W' : trim((string)$v))
                ->values();

            $tempColorValues = $allFamilyPadres
                ->map(fn($p) => $p->pimcore_data['colorK'] ?? null)
                ->filter(fn($v) => !is_null($v) && $v !== '')
                ->unique()
                ->sortBy(fn($v) => (float) preg_replace('/[^0-9.]/', '', $v))
                ->values();

            $dimValuesList = $allFamilyPadres
                ->map(fn($p) => $p->dim_value)
                ->filter(fn($v) => !is_null($v) && $v !== '' && strtoupper((string)$v) !== 'N/A')
                ->unique()
                ->sort()
                ->values();

            $potenciaStr = $potenciaValues->isNotEmpty() ? $potenciaValues->implode(' / ') : null;
            $tempColorStr = $tempColorValues->isNotEmpty() ? $tempColorValues->implode(' / ') : null;
            $dimStr = $dimValuesList->isNotEmpty() ? $dimValuesList->implode(' / ') : null;
        @endphp

        <table class="w-full mb-2 text-[14px] border-collapse">
            <thead class="border-b-2 border-black">
                <tr>
                    <th colspan="2" class="text-left text-black text-[16px] font-semibold leading-normal tracking-[3.68px]">INFORMACIÓN TÉCNICA</th>
                </tr>
            </thead>
            <tbody id="tabla-tecnica">
                @php
                    $tecnicaRaw = [
                        'POTENCIA' => $potenciaStr,
                        'TEMPERATURA DE COLOR' => $tempColorStr,
                        'DIMERIZACIÓN' => $dimStr,
                        'CRI' => $data['criValue'] ?? null,
                        'IP' => $data['ipValue'] ?? null,
                        'IK' => $data['ikValue'] ?? null,
                        'CLASE' => $data['classValue'] ?? null,
                        'TENSION' => $data['voltage'] ?? null,
                        'UGR' => $data['ugrValue'] ?? null,
                        'SDCM' => $data['sdcmValue'] ?? null,
                        'R9' => $data['r9Value'] ?? null,
                        'LED' => $data['Tech'] ?? null,
                    ];
                    $tecnica = array_filter($tecnicaRaw, fn($v) => !is_null($v) && $v !== '');
                @endphp
                @foreach($tecnica as $label => $value)
                <tr>
                    <td class="w-[60%] border-b border-[#D9D9D9]">{{ $label }}</td>
                    <td class="text-right w-[40%] border-b border-[#D9D9D9] font-bold">{{ $value }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="w-full text-[15px] border-collapse">
            <thead class="border-b-2 border-black">
                <tr>
                    <th colspan="2" class="text-left py-2">INFORMACIÓN GENERAL</th>
                </tr>
            </thead>
            <tbody id="tabla-general">
                @php
                    $surfaceVal = null;
                    if (!empty($data['surface'])) {
                        if (is_array($data['surface'])) {
                            $firstSurf = $data['surface'][0] ?? null;
                            $surfaceVal = is_array($firstSurf)
                                ? (($firstSurf['surface'] ?? '') ?: ($firstSurf['aplicationType'] ?? '') ?: (ucfirst((string) ($firstSurf['name'] ?? '')) ?: null))
                                : (is_string($firstSurf) && trim($firstSurf) !== '' ? $firstSurf : null);
                        } elseif (is_string($data['surface']) && trim($data['surface']) !== '') {
                            $surfaceVal = $data['surface'];
                        }
                    }
                    $generalRaw = [
                        'USO' => $data['use'] ?? null,
                        'SUPERFICIE' => $surfaceVal,
                        'ILUMINACION' => $data['typeOfLight'] ?? null,
                        'MEDIDAS' => $data['dimensions'] ?? null,
                        'CUT OUT' => $data['cutOut'] ?? null,
                        'PESO (KG)' => $data['weight'] ?? null,
                        'REGULACION' => $data['control'] ?? null,
                        'COLOR' => $data['color'] ?? null,
                    ];
                    $general = array_filter($generalRaw, fn($v) => !is_null($v) && $v !== '');
                @endphp
                @foreach($general as $label => $value)
                <tr>
                    <td class="w-[60%] border-b border-[#D9D9D9]">{{ $label }}</td>
                    <td class="text-right w-[40%] border-b border-[#D9D9D9] font-bold">{{ $value }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
.prod-anim {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity 0.72s cubic-bezier(0.16, 1, 0.3, 1), transform 0.72s cubic-bezier(0.16, 1, 0.3, 1);
}
.prod-anim.prod-anim-in {
    opacity: 1;
    transform: translateY(0);
}
.prod-anim-delay-1 { transition-delay: 0.1s; }
.prod-anim-delay-2 { transition-delay: 0.2s; }
.prod-anim-delay-3 { transition-delay: 0.3s; }
.prod-anim-delay-4 { transition-delay: 0.4s; }

#product-main-image {
    object-fit: contain !important;
    object-position: center;
}
</style>

@push('css')
@once
<link href="{{ asset('/library/lightbox2/lightbox.css') }}" rel="stylesheet" />
<style>
a[data-lightbox] { cursor: zoom-in; }

.lightboxOverlay {
    position: fixed !important;
    width: 100% !important;
    height: 100% !important;
}

.lightbox {
    position: fixed !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    margin-top: 0 !important;
}

.lb-outerContainer {
    height: 80vh !important;
    width: fit-content !important;
    max-width: 90vw !important;
    margin: 0 auto !important;
    overflow: visible !important;
}

.lb-container {
    height: 80vh !important;
}

.lb-image {
    height: 80vh !important;
    width: auto !important;
    max-width: 90vw !important;
    border: none !important;
    display: block !important;
}

.lb-nav {
    height: 80vh !important;
}

.lb-prev,
.lb-next {
    height: 100% !important;
}
</style>
@endonce
@endpush

@push('scripts')
@once
<script src="{{ asset('/library/lightbox2/lightbox-plus-jquery.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lightbox !== 'undefined') {
        lightbox.option({'resizeDuration': 200, 'wrapAround': true});
    }

    function fixLightboxWidth() {
        var lbImg = document.querySelector('.lb-image');
        var lbOuter = document.querySelector('.lb-outerContainer');
        var lbData = document.querySelector('.lb-dataContainer');
        if (!lbImg || !lbOuter) return;

        var targetH = Math.floor(window.innerHeight * 0.8);
        var maxW = Math.floor(window.innerWidth * 0.9);
        var w;

        if (lbImg.naturalWidth && lbImg.naturalHeight) {
            w = Math.min(Math.floor(targetH * (lbImg.naturalWidth / lbImg.naturalHeight)), maxW);
        } else {
            w = maxW;
        }

        lbOuter.style.setProperty('width', w + 'px', 'important');
        if (lbData) lbData.style.setProperty('width', w + 'px', 'important');
    }

    var bodyObserver = new MutationObserver(function(mutations, obs) {
        var lbImg = document.querySelector('.lb-image');
        if (!lbImg) return;
        obs.disconnect();
        new MutationObserver(function(mutations) {
            mutations.forEach(function(m) {
                if (m.attributeName === 'src') {
                    if (m.target.complete && m.target.naturalWidth) {
                        fixLightboxWidth();
                    } else {
                        m.target.addEventListener('load', fixLightboxWidth, { once: true });
                    }
                }
            });
        }).observe(lbImg, { attributes: true, attributeFilter: ['src'] });
    });
    bodyObserver.observe(document.body, { childList: true, subtree: true });
});
</script>
@endonce
@endpush

@push('scripts')
<script>
(function() {
    var imgEl = document.getElementById('product-main-image');
    var linkEl = document.getElementById('product-main-link');
    if (imgEl && linkEl) {
        new MutationObserver(function(mutations) {
            mutations.forEach(function(m) {
                if (m.attributeName === 'src') {
                    linkEl.href = imgEl.src;
                }
            });
        }).observe(imgEl, {attributes: true, attributeFilter: ['src']});
    }
})();
</script>
@endpush

@push('scripts')
<script>
(function () {
    if (window._prodAnimInit) return;
    window._prodAnimInit = true;
    function initProdAnim() {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('prod-anim-in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });
        document.querySelectorAll('.prod-anim').forEach(function (el) {
            observer.observe(el);
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProdAnim);
    } else {
        initProdAnim();
    }
})();
</script>
@endpush
