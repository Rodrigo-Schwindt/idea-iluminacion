@php
    $isFedroFamily = str_contains(strtolower($product->family_name ?? ''), 'fedro');
    $fedroWatts = collect();
    $fedroShapes = collect();
    if ($isFedroFamily) {
        $fedroWatts = $carouselVariants->map(function($p) {
            $v = $p->pimcore_data['power'] ?? null;
            return ($v !== null && $v !== '') ? $v : null;
        })->filter()->unique()->sort()->values();
        $fedroShapes = $carouselVariants->map(function($p) {
            $dim = $p->pimcore_data['dimensions'] ?? '';
            if (empty($dim)) return null;
            return strpos($dim, "\xC3\x98") !== false ? 'Circular' : 'Cuadrado';
        })->filter()->unique()->values();
    }
    $showFedroFilters = $isFedroFamily && ($fedroWatts->count() > 1 || $fedroShapes->count() > 1);
    $carouselMtClass = $showFedroFilters ? 'mt-[16px]' : 'mt-[40px] max-[1199px]:mt-[24px]';
@endphp

@if($showFedroFilters)
<div class="fedro-filters flex gap-[24px] mt-[40px] max-[1199px]:mt-[24px]">
    @if($fedroWatts->count() > 1)
    <div class="relative fedro-custom-select">
        <input type="hidden" id="fedro-val-watts" value="">
        <div class="fedro-trigger">
            <span class="fedro-trigger-text">Potencia</span>
            <svg class="fedro-arrow" width="12" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
            </svg>
        </div>
        <div class="fedro-options hidden">
            <div class="fedro-option" data-value="">Potencia</div>
            @foreach($fedroWatts as $w)
            <div class="fedro-option" data-value="{{ $w }}">{{ $w }} W</div>
            @endforeach
        </div>
    </div>
    @endif
    @if($fedroShapes->count() > 1)
    <div class="relative fedro-custom-select">
        <input type="hidden" id="fedro-val-forma" value="">
        <div class="fedro-trigger">
            <span class="fedro-trigger-text">Forma</span>
            <svg class="fedro-arrow" width="12" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
            </svg>
        </div>
        <div class="fedro-options hidden">
            <div class="fedro-option" data-value="">Forma</div>
            @foreach($fedroShapes as $s)
            <div class="fedro-option" data-value="{{ $s }}">{{ $s }}</div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif

<style>
    @media (max-width: 700px) {
        .product-name-mobile { width: 95px !important; }
    }
</style>

<div class="carrusel-outer prod-anim {{ $carouselMtClass }}">
    <button class="carr-btn carr-btn-prev carr-hidden" id="carr-btn-prev" aria-label="Anterior">
        <svg width="12" height="18" viewBox="0 0 8 14" fill="none"><path d="M7 1L1 7L7 13" stroke="#BC6935" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>

    <div class="carr-viewport">
        <div id="carrusel-variaciones" class="mb-1 pb-2">
            @foreach ($carouselVariants as $relatedProduct)
            @php
                $itemPower = $relatedProduct->pimcore_data['power'] ?? '';
                $itemDim   = $relatedProduct->pimcore_data['dimensions'] ?? '';
                $itemShape = empty($itemDim) ? '' : (strpos($itemDim, "\xC3\x98") !== false ? 'Circular' : 'Cuadrado');
            @endphp
            <div class="carousel-item-wrapper product-carousel-item {{ $relatedProduct->id == ($product->isPadre() ? $product->id : ($parentProduct->id ?? $product->id)) ? 'active' : '' }}" data-product-id="{{ $relatedProduct->id }}" data-power="{{ $itemPower }}" data-shape="{{ $itemShape }}" style="cursor:pointer;opacity:0.5;">
                <div class="carr-img-box">
                    @php
                        $carouselImg = $relatedProduct->getImagenPropia();
                        if (!$carouselImg) {
                            $primerHijo = $relatedProduct->getPrimerHijoConImagenPropia();
                            $carouselImg = $primerHijo?->display_image;
                        }
                        if (!$carouselImg) {
                            $carouselImg = $relatedProduct->display_image;
                        }
                        if (!$carouselImg) {
                            $primerHijo = $relatedProduct->getPrimerHijoConImagen();
                            $carouselImg = $primerHijo?->display_image;
                        }
                    @endphp
                    @if($carouselImg)
                        <img src="{{ $carouselImg }}" class="d-block" alt="{{ $relatedProduct->name }}" style="height:88%;object-fit:contain;">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#ccc;font-size:12px;background:#f5f5f5;">Sin imagen</div>
                    @endif
                    <div class="card-overlay" style="position:absolute;top:0;right:0;bottom:0;left:0;border-radius:6px;background:rgba(0,0,0,0.1);pointer-events:none;z-index:1;transition:background-color 0.3s ease;"></div>
                </div>
                <p class="product-name-mobile" style="color:#757575;font-size:12px;line-height:1.3;text-align:left;margin-top:8px;margin-bottom:0;word-break:break-word;">
                    {{ $relatedProduct->name }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    <button class="carr-btn carr-btn-next carr-hidden" id="carr-btn-next" aria-label="Siguiente">
        <svg width="12" height="18" viewBox="0 0 8 14" fill="none"><path d="M1 1L7 7L1 13" stroke="#BC6935" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</div>

@push('scripts')
<script>
    window.clienteLoggedIn = {{ Auth::guard('cliente')->check() ? 'true' : 'false' }};

    $(document).ready(function(){
        const currentPageProductId = Number(@json($product->isPadre() ? $product->id : (isset($parentProduct) && $parentProduct ? $parentProduct->id : $product->id)));

        @if($showFedroFilters)
        let _fedroOriginalItems = [];
        $('#carrusel-variaciones .carousel-item-wrapper').each(function() {
            _fedroOriginalItems.push($(this).clone(true));
        });
        @endif

        var carrIndex = 0;
        var _carrN = 1;
        var _carrItemW = 131;
        var _carrGap = 20;
        var _carrStep = 151;

        function carrGapBase() { return window.innerWidth <= 767 ? 12 : 20; }
        function carrMinItem() { return window.innerWidth <= 767 ? 95 : 120; }

        function carrViewportW() {
            var el = document.querySelector('.carr-viewport');
            return el ? el.offsetWidth : 0;
        }

        function carrCalcLayout() {
            var w = carrViewportW();
            var gap = carrGapBase();
            var minItem = carrMinItem();
            var total = carrTotal();
            var n = Math.max(1, Math.floor((w + gap) / (minItem + gap)));
            var itemW;
            if (total > 0 && total < n) {
                n = total;
                itemW = minItem;
            } else {
                itemW = Math.floor((w - (n - 1) * gap) / n);
            }
            _carrN    = n;
            _carrGap  = gap;
            _carrItemW = itemW;
            _carrStep = itemW + gap;
        }

        function carrApplyItemSizes() {
            var iw = _carrItemW + 'px';
            $('.carousel-item-wrapper').css('width', iw);
            $('.carr-img-box').css('width', iw);
            $('.product-name-mobile').css('width', iw);
            $('#carrusel-variaciones').css('gap', _carrGap + 'px');
        }

        function carrTotal() {
            return $('#carrusel-variaciones .carousel-item-wrapper').length;
        }

        function carrMaxIndex() {
            return Math.max(0, carrTotal() - _carrN);
        }

        function carrGo(idx) {
            carrIndex = Math.max(0, Math.min(idx, carrMaxIndex()));
            $('#carrusel-variaciones').css('transform', 'translateX(-' + (carrIndex * _carrStep) + 'px)');
            $('#carr-btn-prev').toggleClass('carr-hidden', carrIndex <= 0);
            $('#carr-btn-next').toggleClass('carr-hidden', carrIndex >= carrMaxIndex());
        }

        function initCarrusel() {
            carrCalcLayout();
            carrApplyItemSizes();
            carrIndex = 0;
            var $active = $('#carrusel-variaciones .product-carousel-item.active');
            if ($active.length) {
                var activeIdx = $active.index();
                if (activeIdx >= _carrN) {
                    carrIndex = Math.floor(activeIdx / _carrN) * _carrN;
                }
            }
            carrGo(carrIndex);
        }

        $('#carr-btn-prev').on('click', function() { carrGo(carrIndex - _carrN); });
        $('#carr-btn-next').on('click', function() { carrGo(carrIndex + _carrN); });

        $(window).on('resize.carr', function() {
            carrCalcLayout();
            carrApplyItemSizes();
            carrGo(Math.min(carrIndex, carrMaxIndex()));
        });

        var carrTouchX = 0;
        $('#carrusel-variaciones').on('touchstart', function(e) {
            carrTouchX = e.originalEvent.touches[0].clientX;
        }).on('touchend', function(e) {
            var dx = e.originalEvent.changedTouches[0].clientX - carrTouchX;
            if (Math.abs(dx) > 40) { carrGo(carrIndex + (dx < 0 ? _carrN : -_carrN)); }
        });

        setTimeout(initCarrusel, 100);

        @if($showFedroFilters)
        function applyFedroFilter() {
            const watts = String($('#fedro-val-watts').val() || '');
            const forma = String($('#fedro-val-forma').val() || '');

            $('#carrusel-variaciones').empty();

            _fedroOriginalItems.forEach(function($item) {
                const itemWatts = String($item.data('power') || '');
                const itemShape = String($item.data('shape') || '');
                const wattsMatch = watts === '' || itemWatts === watts;
                const formaMatch = forma === '' || itemShape === forma;
                if (wattsMatch && formaMatch) {
                    $('#carrusel-variaciones').append($item.clone(true));
                }
            });

            initCarrusel();

            const $active = $('#carrusel-variaciones .product-carousel-item[data-product-id="' + currentPageProductId + '"]');
            if ($active.length) { $active.addClass('active'); }
        }

        document.querySelectorAll('.fedro-custom-select').forEach(function(container) {
            const trigger  = container.querySelector('.fedro-trigger');
            const options  = container.querySelector('.fedro-options');
            const arrow    = container.querySelector('.fedro-arrow');
            const hidden   = container.querySelector('input[type="hidden"]');
            const label    = container.querySelector('.fedro-trigger-text');

            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = !options.classList.contains('hidden');
                document.querySelectorAll('.fedro-options').forEach(function(m) { m.classList.add('hidden'); });
                document.querySelectorAll('.fedro-arrow').forEach(function(a) { a.style.transform = ''; });
                if (!isOpen) {
                    options.classList.remove('hidden');
                    arrow.style.transform = 'rotate(180deg)';
                }
            });

            options.querySelectorAll('.fedro-option').forEach(function(opt) {
                opt.addEventListener('click', function() {
                    const val  = opt.dataset.value;
                    const text = opt.textContent.trim();
                    label.textContent = text;
                    hidden.value = val;
                    options.classList.add('hidden');
                    arrow.style.transform = '';
                    label.style.color = val ? '#111' : '';
                    options.querySelectorAll('.fedro-option').forEach(function(o) {
                        o.classList.toggle('fedro-option-active', o.dataset.value === val);
                    });
                    applyFedroFilter();
                });
            });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.fedro-custom-select')) {
                document.querySelectorAll('.fedro-options').forEach(function(m) { m.classList.add('hidden'); });
                document.querySelectorAll('.fedro-arrow').forEach(function(a) { a.style.transform = ''; });
            }
        });
        @endif

        $(document).on('click', '#carrusel-variaciones .product-carousel-item, #color-variants-container .color-selector', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const productId = $(this).data('product-id');
            const isColorSelector = $(this).hasClass('color-selector');
            if (productId) {
                console.debug('[producto] click padre', productId);
                window.loadProductData(productId, {
                    autoSelectFirstColor: !isColorSelector
                });
                window.loadArticulosData(productId);
            }
        });

        const $firstItem = $('#carrusel-variaciones .product-carousel-item').first();
        if ($firstItem.length) {
            const firstId = Number($firstItem.data('product-id'));
            $('.product-carousel-item').removeClass('active');
            $firstItem.addClass('active');
            window.loadProductData(firstId, { autoSelectFirstColor: true });
            window.loadArticulosData(firstId);
        }
    });

    const colorHexMap = @json(\App\Models\ColorConfig::getMap());
    const colorOrder = @json(\App\Models\ColorConfig::getOrderedNames());
    const defaultColorHex = '#CCCCCC';
    let currentProductRequest = null;
    let currentVariantsRequest = null;
    let currentArticulosRequest = null;

    function normalizeDisplayValue(key, value) {
        if (value == null) return '-';
        if (typeof value === 'string' || typeof value === 'number' || typeof value === 'boolean') {
            return value;
        }
        if (key === 'SUPERFICIE' && Array.isArray(value)) {
            const first = value[0];
            if (first && typeof first === 'object') {
                return first.surface || first.aplicationType || first.name || 'Techo';
            }
            return first || 'Techo';
        }
        if (Array.isArray(value)) {
            return value.join(', ');
        }
        return '-';
    }

    function renderColorVariants(variants, activeProductId) {
        const $container = $('#color-variants-container');
        $container.empty();
        if (variants.length > 1) {
            $container.show();
            variants.forEach(function(variant) {
                const colorName = variant.color || 'N/A';
                const colorHex = colorHexMap[colorName] || defaultColorHex;
                const isActive = Number(variant.id) === Number(activeProductId);
                const btn = document.createElement('button');
                btn.setAttribute('type', 'button');
                btn.setAttribute('data-product-id', variant.id);
                btn.setAttribute('title', colorName);
                btn.className = 'color-selector' + (isActive ? ' active' : '');
                btn.style.cssText = 'width:33px;height:33px;border-radius:50%;border-width:2px;border-style:solid;cursor:pointer;flex-shrink:0;background-color:' + colorHex + ';border-color:' + (isActive ? '#BC6935' : '#fff') + ';' + (isActive ? 'box-shadow:0 0 0 2px white inset;' : '');
                $container.append(btn);
            });
        } else {
            $container.hide();
        }
    }

    const articulosSelectFilters = {
        power: '#articulos-filter-power',
        flux: '#articulos-filter-flux',
        angle: '#articulos-filter-angle',
        colorK: '#articulos-filter-colorK',
        dim_value: '#articulos-filter-dim_value',
    };
    const articulosState = {
        children: [],
        catalogUrl: null,
        filters: {
            color: '',
            power: '',
            flux: '',
            angle: '',
            colorK: '',
            dim_value: '',
        }
    };
    const articulosDownloadIcon = '<svg width="14" height="17" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 6H10V0H4V6H0L7 13L14 6ZM0 15V17H14V15H0Z" fill="black"/></svg>';
    const ARTICULOS_INITIAL_ROWS = 5;
    let articulosAllFiltered = [];

    function escapeHtml(value) {
        const node = document.createElement('div');
        node.textContent = value == null ? '' : String(value);
        return node.innerHTML;
    }

    function normalizeArticuloValue(value) {
        if (value == null) return '';
        return String(value).trim();
    }

    function hasUsableArticuloValue(value) {
        const normalized = normalizeArticuloValue(value);
        return normalized !== '' && !['n/a', '-', 'null', 'undefined'].includes(normalized.toLowerCase());
    }

    function getArticuloValue(product, key) {
        return normalizeArticuloValue(product ? product[key] : '');
    }

    function parseArticuloNumber(value) {
        const normalized = normalizeArticuloValue(value).replace(/,/g, '').replace(/[^\d.-]/g, '');
        const parsed = Number(normalized);
        return Number.isFinite(parsed) ? parsed : null;
    }

    function sortArticuloValues(values) {
        return values.sort(function(a, b) {
            const numberA = parseArticuloNumber(a);
            const numberB = parseArticuloNumber(b);
            if (numberA !== null && numberB !== null) {
                return numberA - numberB;
            }
            return String(a).localeCompare(String(b), 'es', { numeric: true, sensitivity: 'base' });
        });
    }

    function getUniqueArticuloValues(children, key) {
        const values = [];
        children.forEach(function(product) {
            const value = getArticuloValue(product, key);
            if (hasUsableArticuloValue(value) && !values.includes(value)) {
                values.push(value);
            }
        });
        return sortArticuloValues(values);
    }

    function formatArticuloFilterLabel(key, value) {
        const normalized = normalizeArticuloValue(value);
        if (!normalized) return '';
        if (key === 'power') {
            return /w$/i.test(normalized) ? normalized : normalized + ' W';
        }
        if (key === 'flux') {
            return /lm/i.test(normalized) ? normalized : normalized + ' lm';
        }
        if (key === 'colorK') {
            return /k$/i.test(normalized) ? normalized : normalized + 'K';
        }
        if (key === 'lmW') {
            const eficiencia = parseFloat(normalized.replace(',', '.'));
            const redondeado = /^-?[\d.,]+$/.test(normalized) && !isNaN(eficiencia) ? String(Math.round(eficiencia)) : normalized;
            return /lm\/w/i.test(redondeado) ? redondeado : redondeado + ' lm/W';
        }
        if (key === 'angle' && /^-?[\d.,]+$/.test(normalized)) {
            return normalized + '\u00B0';
        }
        return normalized;
    }

    function renderArticuloActiveTags() {
        const $tagsList = $('#articulos-tags-list');
        if (!$tagsList.length) return;
        $tagsList.empty();
        Object.keys(articulosState.filters).forEach(function(key) {
            const value = articulosState.filters[key];
            if (!value) return;
            const label = key === 'color'
                ? normalizeArticuloValue(value).toUpperCase()
                : formatArticuloFilterLabel(key, value).toUpperCase();
            const $tag = $('<button type="button" class="articulos-active-tag"></button>');
            $tag.text('X ' + label);
            $tag.attr('data-filter-key', key);
            $tagsList.append($tag);
        });
    }

    function formatArticuloWithSuffix(value, suffix) {
        const normalized = normalizeArticuloValue(value);
        if (!normalized) return 'N/A';
        return normalized.toLowerCase().includes(suffix.toLowerCase()) ? normalized : normalized + ' ' + suffix;
    }

    function getArticuloFilterOptions() {
        return {
            color: getUniqueArticuloValues(articulosState.children, 'color'),
            power: getUniqueArticuloValues(articulosState.children, 'power'),
            flux: getUniqueArticuloValues(articulosState.children, 'flux'),
            angle: getUniqueArticuloValues(articulosState.children, 'angle'),
            colorK: getUniqueArticuloValues(articulosState.children, 'colorK'),
            dim_value: getUniqueArticuloValues(articulosState.children, 'dim_value'),
        };
    }

    function reconcileArticuloFilters(options) {
        Object.keys(articulosSelectFilters).forEach(function(key) {
            if (articulosState.filters[key] && !options[key].includes(articulosState.filters[key])) {
                articulosState.filters[key] = '';
            }
        });

        if (articulosState.filters.color && !options.color.includes(articulosState.filters.color)) {
            articulosState.filters.color = '';
        }
    }

    function closeArticuloSelects(exceptContainer) {
        document.querySelectorAll('.articulos-custom-select').forEach(function(container) {
            if (exceptContainer && container === exceptContainer) return;
            container.classList.remove('is-open');
            const optionsMenu = container.querySelector('.articulos-select-options');
            if (optionsMenu) {
                optionsMenu.classList.add('hidden');
            }
        });
    }

    function createArticuloSelectOption(value, label, isActive) {
        const option = document.createElement('div');
        option.className = 'articulos-select-option' + (isActive ? ' active' : '');
        option.dataset.value = value;
        option.textContent = label;
        return option;
    }

    function renderArticuloFilterOptions() {
        renderArticuloActiveTags();
        const options = getArticuloFilterOptions();
        reconcileArticuloFilters(options);

        Object.keys(articulosSelectFilters).forEach(function(key) {
            const input = document.querySelector(articulosSelectFilters[key]);
            if (!input) return;

            const container = input.closest('.articulos-custom-select');
            const trigger = container ? container.querySelector('.articulos-select-trigger') : null;
            const selectedText = container ? container.querySelector('.articulos-selected-text') : null;
            const optionsMenu = container ? container.querySelector('.articulos-select-options') : null;
            if (!container || !trigger || !selectedText || !optionsMenu) return;

            const currentValue = articulosState.filters[key] || '';
            input.value = currentValue;
            selectedText.textContent = currentValue ? formatArticuloFilterLabel(key, currentValue) : 'Seleccionar';

            optionsMenu.innerHTML = '';
            optionsMenu.appendChild(createArticuloSelectOption('', 'Seleccionar', currentValue === ''));
            options[key].forEach(function(value) {
                optionsMenu.appendChild(createArticuloSelectOption(
                    value,
                    formatArticuloFilterLabel(key, value),
                    currentValue === value
                ));
            });

            const isDisabled = options[key].length === 0;
            trigger.disabled = isDisabled;
            container.classList.toggle('is-disabled', isDisabled);
            container.classList.toggle('has-value', Boolean(currentValue));
            if (isDisabled) {
                container.classList.remove('is-open');
                optionsMenu.classList.add('hidden');
            }
        });

        const colorContainer = document.getElementById('articulos-filter-color-options');
        if (colorContainer) {
            colorContainer.innerHTML = '';
            if (options.color.length === 0) {
                const empty = document.createElement('span');
                empty.className = 'articulos-filter-empty';
                empty.textContent = 'Sin colores';
                colorContainer.appendChild(empty);
            } else {
                const sortedColors = options.color.slice().sort(function(a, b) {
                    const ia = colorOrder.indexOf(a);
                    const ib = colorOrder.indexOf(b);
                    return (ia === -1 ? 9999 : ia) - (ib === -1 ? 9999 : ib);
                });
                sortedColors.forEach(function(colorName) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'articulos-color-dot' + (articulosState.filters.color === colorName ? ' active' : '');
                    button.dataset.color = colorName;
                    button.title = colorName;
                    button.setAttribute('aria-label', colorName);
                    button.style.backgroundColor = colorHexMap[colorName] || defaultColorHex;
                    colorContainer.appendChild(button);
                });
            }
        }

        const hasActiveFilters = Object.keys(articulosState.filters).some(function(key) {
            return Boolean(articulosState.filters[key]);
        });
        $('#articulos-clear-filters').prop('disabled', !hasActiveFilters);
    }

    function getFilteredArticulos() {
        return articulosState.children.filter(function(product) {
            return Object.keys(articulosState.filters).every(function(key) {
                const filterValue = articulosState.filters[key];
                return !filterValue || getArticuloValue(product, key) === filterValue;
            });
        });
    }

    function renderArticulosTable(children, showAll) {
        const $body = $('#tabla-articulos-body');
        const $verMasWrap = $('#articulos-ver-mas-wrap');
        if (!$body.length) return;

        articulosAllFiltered = children;
        const toRender = showAll ? children : children.slice(0, ARTICULOS_INITIAL_ROWS);
        const hasMore = children.length > ARTICULOS_INITIAL_ROWS;

        if ($verMasWrap.length) {
            $verMasWrap.toggleClass('hidden', !hasMore);
            if (hasMore) {
                $('#articulos-ver-mas').text(showAll ? 'Ver menos' : 'Ver más').data('show-all', showAll);
            }
        }

        let html = '';
        if (articulosState.children.length === 0) {
            html = '<tr><td colspan="14" class="py-8 text-center text-gray-500">No hay productos disponibles en esta categoria</td></tr>';
        } else if (children.length === 0) {
            html = '<tr><td colspan="14" class="py-8 text-center text-gray-500">No hay articulos que coincidan con esos filtros</td></tr>';
        } else {
            toRender.forEach(function(prod) {
                const code = normalizeArticuloValue(prod.code) || 'N/A';
                const tech = normalizeArticuloValue(prod.tech) || 'LED';
                const driver = normalizeArticuloValue(prod.driver_format) || 'N/A';
                const dim = normalizeArticuloValue(prod.dim_value) || 'N/A';
                const colorK = hasUsableArticuloValue(prod.colorK) ? formatArticuloFilterLabel('colorK', prod.colorK) : 'N/A';
                const angle = normalizeArticuloValue(prod.angle) || 'N/A';
                const flux = hasUsableArticuloValue(prod.flux) ? formatArticuloFilterLabel('flux', prod.flux) : 'N/A';
                const cri = normalizeArticuloValue(prod.criValue) || 'N/A';
                const power = hasUsableArticuloValue(prod.power) ? formatArticuloWithSuffix(prod.power, 'W') : 'N/A';
                const lmW = hasUsableArticuloValue(prod.lmW) ? formatArticuloFilterLabel('lmW', prod.lmW) : 'N/A';
                const dimensions = normalizeArticuloValue(prod.dimensions) || 'N/A';
                const ipValue = normalizeArticuloValue(prod.ipValue);
                const ip = ipValue ? (/^ip/i.test(ipValue) ? ipValue : 'IP' + ipValue) : 'N/A';
                const color = normalizeArticuloValue(prod.color) || 'N/A';

                const dlItems = [];
                if (prod.ficha_download_url) dlItems.push(`<a href="${escapeHtml(prod.ficha_download_url)}" target="_blank" class="art-dl-item">Ficha Técnica</a>`);
                if (prod.cad_url) dlItems.push(`<a href="${escapeHtml(prod.cad_url)}" target="_blank" class="art-dl-item">Bloque Cad</a>`);
                if (prod.ies_url) dlItems.push(`<a href="${escapeHtml(prod.ies_url)}" target="_blank" class="art-dl-item">IES</a>`);
                if (prod.two_d_url) dlItems.push(`<a href="${escapeHtml(prod.two_d_url)}" target="_blank" class="art-dl-item">CAD 2D/3D</a>`);
                if (prod.instructions_url) dlItems.push(`<a href="${escapeHtml(prod.instructions_url)}" target="_blank" class="art-dl-item">Instrucciones</a>`);
                if (prod.sticker_url) dlItems.push(`<a href="${escapeHtml(prod.sticker_url)}" target="_blank" class="art-dl-item">Catálogo</a>`);

                const descargasCell = dlItems.length > 0
                    ? `<div class="art-dl-wrap"><button type="button" class="art-dl-trigger" title="Descargas">${articulosDownloadIcon}</button><div class="art-dl-dropdown"><div class="art-dl-title">Descargas</div>${dlItems.join('')}</div></div>`
                    : '<span class="text-gray-400">-</span>';

                html += `<tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                    <td class="py-3 px-2">${escapeHtml(code)}</td>
                    <td class="py-3 px-2">${escapeHtml(tech)}</td>
                    <td class="py-3 px-2">${escapeHtml(driver)}</td>
                    <td class="py-3 px-2">${escapeHtml(dim)}</td>
                    <td class="py-3 px-2">${escapeHtml(colorK)}</td>
                    <td class="py-3 px-2">${escapeHtml(angle)}</td>
                    <td class="py-3 px-2">${escapeHtml(flux)}</td>
                    <td class="py-3 px-2">${escapeHtml(cri)}</td>
                    <td class="py-3 px-2">${escapeHtml(power)}</td>
                    <td class="py-3 px-2">${escapeHtml(lmW)}</td>
                    <td class="py-3 px-2">${escapeHtml(dimensions)}</td>
                    <td class="py-3 px-2">${escapeHtml(ip)}</td>
                    <td class="py-3 px-2">${escapeHtml(color)}</td>
                    <td class="py-3 px-2 text-center">${descargasCell}</td>
                </tr>`;
            });
        }

        $body.html(html);
    }

    function refreshArticulosFiltersAndTable() {
        renderArticuloFilterOptions();
        renderArticulosTable(getFilteredArticulos(), false);
    }

    function setArticulosDataset(children, catalogUrl) {
        closeArticuloSelects();
        articulosState.children = Array.isArray(children) ? children : [];
        articulosState.catalogUrl = catalogUrl || null;
        refreshArticulosFiltersAndTable();
    }

    $(document).on('click', '.articulos-select-trigger', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (this.disabled) return;

        const container = this.closest('.articulos-custom-select');
        const optionsMenu = container ? container.querySelector('.articulos-select-options') : null;
        if (!container || !optionsMenu) return;

        const isOpen = container.classList.contains('is-open');
        closeArticuloSelects(container);

        container.classList.toggle('is-open', !isOpen);
        optionsMenu.classList.toggle('hidden', isOpen);
    });

    $(document).on('click', '.articulos-select-option', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const container = this.closest('.articulos-custom-select');
        const key = container ? container.dataset.articulosSelect : null;
        if (!Object.prototype.hasOwnProperty.call(articulosState.filters, key)) return;

        articulosState.filters[key] = normalizeArticuloValue(this.dataset.value);
        closeArticuloSelects();
        refreshArticulosFiltersAndTable();
    });

    $(document).on('click', '.articulos-color-dot', function() {
        const color = normalizeArticuloValue($(this).data('color'));
        articulosState.filters.color = articulosState.filters.color === color ? '' : color;
        closeArticuloSelects();
        refreshArticulosFiltersAndTable();
    });

    function closeArtDlPortal() {
        $(window).off('scroll.artdl');
        var $p = $('#art-dl-portal');
        if (!$p.length) return;
        $p.removeClass('is-visible');
        setTimeout(function() { $p.remove(); }, 200);
    }

    $(document).on('click', '.art-dl-trigger', function(e) {
        e.stopPropagation();
        var triggerEl = this;
        var $existing = $('#art-dl-portal');
        var isSame = $existing.length && $existing.data('trigger') === triggerEl;

        closeArtDlPortal();
        if (isSame) return;

        var $dropdown = $(triggerEl).siblings('.art-dl-dropdown');
        var rect = triggerEl.getBoundingClientRect();
        var DROPDOWN_MAX_H = 300;
        var minW = 180;
        var vw = window.innerWidth;
        var spaceBelow = window.innerHeight - rect.bottom >= DROPDOWN_MAX_H + 8;

        var left = rect.right - minW;
        if (left + minW > vw - 8) left = vw - minW - 8;
        if (left < 8) left = 8;

        var $portal = $('<div id="art-dl-portal" class="art-dl-portal"></div>');
        $portal.html($dropdown.html());
        if (spaceBelow) {
            $portal.css({ top: (rect.bottom + 4) + 'px', bottom: 'auto', left: left + 'px' });
        } else {
            $portal.css({ bottom: (window.innerHeight - rect.top + 4) + 'px', top: 'auto', left: left + 'px' });
        }
        $portal.data('trigger', triggerEl);
        $portal.appendTo('body');

        $(window).on('scroll.artdl', function() { closeArtDlPortal(); });
        $portal[0].offsetHeight;
        $portal.addClass('is-visible');
    });

    $(document).on('click', '#art-dl-portal', function(e) {
        e.stopPropagation();
    });

    $(document).on('click', function() {
        closeArtDlPortal();
    });


    $(document).on('click', '#articulos-filtros-toggle', function() {
        $('#articulos-filter-panel').slideToggle(200);
        $(this).toggleClass('is-open');
    });

    $(document).on('click', '.articulos-active-tag', function() {
        const key = $(this).data('filter-key');
        if (Object.prototype.hasOwnProperty.call(articulosState.filters, key)) {
            articulosState.filters[key] = '';
            closeArticuloSelects();
            refreshArticulosFiltersAndTable();
        }
    });

    $(document).on('click', '#articulos-ver-mas', function() {
        const isShowingAll = $(this).data('show-all') === true;
        renderArticulosTable(articulosAllFiltered, !isShowingAll);
    });

    $(document).on('click', '#articulos-clear-filters', function() {
        Object.keys(articulosState.filters).forEach(function(key) {
            articulosState.filters[key] = '';
        });
        closeArticuloSelects();
        refreshArticulosFiltersAndTable();
    });

    $(document).on('click', function(e) {
        if (!e.target.closest('.articulos-custom-select')) {
            closeArticuloSelects();
        }
    });

    window.loadProductData = function(productId, options) {
        if (!productId) {
            return;
        }

        const requestedProductId = Number(productId);
        const config = options || {};
        const autoSelectFirstColor = config.autoSelectFirstColor !== false;

        if (currentProductRequest && currentProductRequest.readyState !== 4) {
            currentProductRequest.abort();
        }
        if (currentVariantsRequest && currentVariantsRequest.readyState !== 4) {
            currentVariantsRequest.abort();
        }

        $('#product-main-image').css('opacity', '0.5');
        const $carouselItem = $('#carrusel-variaciones .product-carousel-item[data-product-id="' + requestedProductId + '"]');
        if ($carouselItem.length) {
            $('.product-carousel-item').removeClass('active');
            $carouselItem.addClass('active');
        }

        currentVariantsRequest = $.ajax({
            url: '/api/comparador/color-variants/' + requestedProductId,
            method: 'GET',
            dataType: 'json',
            timeout: 15000,
            success: function(variantsData) {
                const variants = variantsData.variants || [];
                const hasActiveVariant = variants.some(function(variant) {
                    return Number(variant.id) === requestedProductId;
                });

                let finalProductId = requestedProductId;
                if (autoSelectFirstColor && variants.length > 0 && !hasActiveVariant) {
                    const firstVariantId = Number(variants[0].id);
                    if (firstVariantId) {
                        finalProductId = firstVariantId;
                    }
                }

                currentProductRequest = $.ajax({
                    url: '/api/producto/' + finalProductId,
                    method: 'GET',
                    dataType: 'json',
                    timeout: 15000,
                    beforeSend: function() {
                        console.debug('[producto] request /api/producto/' + finalProductId);
                    },
                    success: function(data) {
                        try {
                            $('#product-main-image').attr('src', data.image || '/img/placeholder.png');

                            const tecnicaData = (data && typeof data === 'object' && data.tecnica && typeof data.tecnica === 'object')
                                ? data.tecnica
                                : {};
                            const generalData = (data && typeof data === 'object' && data.general && typeof data.general === 'object')
                                ? data.general
                                : {};

                            let tablaTecnicaHtml = '';
                            Object.keys(tecnicaData).forEach(function(key) {
                                const displayValue = normalizeDisplayValue(key, tecnicaData[key]);
                                tablaTecnicaHtml += `<tr><td class="w-[60%] border-b border-[#D9D9D9]">${key}</td><td class="text-right w-[40%] border-b border-[#D9D9D9] font-bold">${displayValue}</td></tr>`;
                            });
                            $('#tabla-tecnica').html(tablaTecnicaHtml);

                            let tablaGeneralHtml = '';
                            Object.keys(generalData).forEach(function(key) {
                                const displayValue = normalizeDisplayValue(key, generalData[key]);
                                tablaGeneralHtml += `<tr><td class="w-[60%] border-b border-[#D9D9D9]">${key}</td><td class="text-right w-[40%] border-b border-[#D9D9D9] font-bold">${displayValue}</td></tr>`;
                            });
                            $('#tabla-general').html(tablaGeneralHtml);

                            renderColorVariants(variants, finalProductId);
                            window.history.pushState({}, '', '/producto/' + finalProductId);
                        } catch (e) {
                            console.error('Error procesando datos de producto', e, data);
                        }
                    },
                    error: function(xhr, status) {
                        if (status !== 'abort') {
                            console.error('Error cargando producto', finalProductId, status, xhr);
                        }
                    },
                    complete: function() {
                        $('#product-main-image').css('opacity', '1');
                    }
                });
            },
            error: function(xhr, status) {
                if (status !== 'abort') {
                    console.error('Error cargando variantes de color', requestedProductId, status, xhr);
                }
                $('#product-main-image').css('opacity', '1');
            }
        });
    };

    window.loadArticulosData = function(padreId) {
        if (!padreId) return;
        if (currentArticulosRequest && currentArticulosRequest.readyState !== 4) {
            currentArticulosRequest.abort();
        }
        currentArticulosRequest = $.ajax({
            url: '/api/producto/' + padreId + '/hijos',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
        setArticulosDataset(data.children || [], data.catalog_download_url || null);
            },
            error: function(xhr, status) {
                if (status !== 'abort') {
                    console.error('Error cargando hijos de padre', padreId, status);
                }
            }
        });
    };
</script>

<style>
    .carrusel-outer {
        display: flex;
        align-items: flex-start;
        gap: 0;
    }

    .carr-viewport {
        flex: 1;
        overflow: hidden;
        min-width: 0;
    }

    #carrusel-variaciones {
        display: flex;
        gap: 20px;
        align-items: flex-start;
        transition: transform 0.3s ease;
        will-change: transform;
    }

    .carousel-item-wrapper {
        flex-shrink: 0;
    }

    .carr-img-box {
        position: relative;
        height: 104px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-carousel-item.active {
        opacity: 1 !important;
    }

    .product-carousel-item.active .card-overlay {
        background: rgba(0,0,0,0) !important;
        border: 2px solid #BC6935;
    }

    #product-main-image {
        transition: opacity 0.3s ease;
    }

    @media (max-width: 767px) {
        .carr-img-box { height: 80px; }
    }

    .fedro-filters {
        flex-wrap: wrap;
    }

    .fedro-custom-select {
        position: relative;
        min-width: 131px;
    }

    .fedro-trigger {
        height: 32px;
        padding: 0 16px;
        border-radius: 5px;
        background: #D9D9D9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 300;
        color: #333;
        user-select: none;
    }

    .fedro-trigger-text {
        color: #111;
    }

    .fedro-trigger-text.has-value {
        color: #111;
    }

    .fedro-arrow {
        transition: transform 0.25s;
        flex-shrink: 0;
    }

    .fedro-options {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #F7F7F7;
        border-radius: 5px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        max-height: 220px;
        overflow-y: auto;
        z-index: 200;
    }

    .fedro-options::-webkit-scrollbar { width: 4px; }
    .fedro-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 4px; }

    .fedro-option {
        padding: 10px 14px;
        font-size: 14px;
        cursor: pointer;
        color: #333;
        transition: background 0.15s, color 0.15s;
    }

    .fedro-option:hover,
    .fedro-option.fedro-option-active {
        background: #BC6935;
        color: #fff;
    }

    .carrusel-outer {
        position: relative;
        padding-left: 0;
        padding-right: 0;
        box-sizing: border-box;
        overflow: visible;
    }

    .carr-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
     
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
        padding: 0;
        z-index: 10;
    }

    .carr-btn:hover {
        background: #fdf6f1;
    }

    .carr-btn-prev {
        left: -18px;
    }

    .carr-btn-next {
        right: -18px;
    }

    @media (max-width: 767px) {
        .carrusel-outer {
            padding-left: 0;
            padding-right: 0;
        }

        .carr-btn-prev {
            left: -10px;
        }

        .carr-btn-next {
            right: -10px;
        }
    }

    .carr-hidden {
        visibility: hidden;
        pointer-events: none;
    }
</style>
@endpush

