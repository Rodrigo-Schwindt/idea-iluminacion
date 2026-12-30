@if(isset($comparalosProducts) && $comparalosProducts->count() > 2)
@php
    $comparalosProductsCollection = collect($comparalosProducts ?? [])->values();
    $comparalosMorfologiasConResultados = $comparalosProductsCollection
        ->filter(fn($product) => !empty(data_get($product, 'id')) && trim((string) (
            data_get($product, 'name')
            ?: data_get($product, 'pimcore_data.name')
            ?: data_get($product, 'code')
            ?: data_get($product, 'pimcore_data.code')
            ?: ''
        )) !== '')
        ->map(fn($product) => trim((string) data_get($product, 'morfologia', '')))
        ->filter(fn($morfologia) => $morfologia !== '' && $morfologia !== 'N/A')
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="px-[26px] mx-auto my-5 prod-anim max-[1199px]:px-6" id="comparador">
  <div class="row">
    <div class="col-sm-12 ">
      <h3 class="text-black text-[35px] max-[1199px]:text-[24px] font-normal leading-normal mb-[20px]">¡COMPARALOS!</h3>
      <hr style="color: black;  opacity: .8; padding-top: 38px">
    </div>
  <div class="grid grid-cols-1 md:grid-cols-3 max-[1199px]:grid-cols-1 gap-[69px] max-[1199px]:gap-[28px] comparalos-columns">
    @for ($i = 1; $i <= 3; $i++)
    <div class="w-full comparalos-col comparalos-col-{{ $i }}">
      
<select name="morfologia_{{ $i }}" class="form-control  w-full mb-3 text-[16px] h-[43px] filter-morfologia" data-column="{{ $i }}">
    <option value="all" selected>Todas</option>
    @foreach($comparalosMorfologiasConResultados as $morfologia)
        <option value="{{ $morfologia }}">{{ $morfologia }}</option>
    @endforeach
</select>

      <div class="relative custom-product-select mb-[80px]" data-column="{{ $i }}">
        <div class="custom-product-trigger w-full h-[43px] flex justify-between items-center px-3 rounded-[5px] border border-[#757575] bg-[#F7F7F7] cursor-pointer text-[16px]" data-column="{{ $i }}">
          <span class="selected-product-text truncate pr-2" style="color: #9ca3af;">Seleccionar producto</span>
          <svg width="12" height="6" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg" class="product-arrow flex-shrink-0 transition-transform duration-300">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </div>
        <div class="product-options hidden absolute z-50 w-full mt-1 bg-[#F7F7F7] rounded-[5px] shadow-lg border border-[#757575]" style="max-height: 250px; overflow-y: auto;">
          <div class="sticky top-0 bg-[#F7F7F7] p-2 border-b border-[#e5e7eb]">
            <input type="text" class="product-search w-full px-2 py-1 text-[13px] bg-white border border-[#e5e7eb] rounded-[4px] outline-none" placeholder="Buscar...">
          </div>
          <div class="product-options-list"></div>
          <div class="no-results hidden px-3 py-2 text-[#999] text-[13px]">No se encontraron resultados</div>
        </div>
      </div>

      <div class="product-display-{{ $i }} mt-4 hidden">
        <div class="comparison-product-title-wrap">
          <h4 class="comparison-product-title"></h4>
        </div>
        <div class="text-center">
          <img alt="Imagen del producto" class="product-image block mx-auto max-w-[356px] h-[186px] object-contain">
        </div>
        
        <div class="product-colors pt-[57px]">
          <ul class="flex justify-center p-0 list-none"></ul>
        </div>

        <div class="text-center mt-3">

          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">FLUJO</div>
            <div class="product-flux font-bold text-center text-[25px] leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">LM/W</div>
            <div class="product-lmw font-bold text-center text-[25px] leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">UGR</div>
            <div class="product-ugr font-bold text-center text-[25px] leading-normal">-</div>
          </div>
          <div class="mb-2">
            <div class="text-[#757575] text-center text-[25px] font-normal leading-normal">ÁNGULO</div>
            <div class="product-angle font-bold text-center text-[25px] leading-normal">-</div>
          </div>
          
        </div>
        <div class="text-center mt-4">
          <a href="#" class="product-link no-underline px-4 py-[5px] rounded-[20px] inline-block" style="color: #BC6935; border: 1px solid #BC6935;">Ver más</a>
        </div>
      </div>
    </div>
    @endfor
  </div>

  

</div>

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/library/slick/slick-theme.css') }}" />
<link href="{{ asset('/library/lightbox2/lightbox.css') }}" rel="stylesheet" />
<style>
  .imagenPegada {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
  }

  select.form-control {
    background-color: #F7F7F7 !important;
    border: 1px solid #757575;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url('/img/vectorselect.svg');
    background-repeat: no-repeat;
    background-position: right 48px center;
    background-size: 12px;
    padding-right: 40px;
  }
.color-selector-comparador {
    box-sizing: border-box;
    display: block;
}
.product-colors ul {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 0;
    list-style: none;
    margin: 0;
}

.product-colors ul li {
    flex-shrink: 0;
}

.comparison-product-title-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 56px;
    margin-bottom: 20px;
    padding: 0 12px;
    text-align: center;
}

.comparison-product-title {
    width: 100%;
    margin: 0;
    color: #000;
    font-size: 26px;
    font-weight: 400;
    line-height: 1.15;
    word-break: break-word;
}

.color-selector-comparador:not(.active) {
    box-shadow: 0 0 0 2px transparent inset !important;
}
  .custom-product-select .product-options::-webkit-scrollbar { width: 5px; }
  .custom-product-select .product-options::-webkit-scrollbar-thumb { background: #BC6935; border-radius: 5px; }
  .custom-product-select .product-search:focus { border-color: #BC6935 !important; outline: none; }
  .product-arrow.rotate-180 { transform: rotate(180deg); }
  select.form-control:focus {
    border: 1px solid #757575;
  }

  .card-image {
    height: 365px;
    background-color: #DEDEDE;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
  }

  .card-image img {
    height: 200px;
  }

  .card-image:hover .img-1 {
    display: none;
  }

  .card-image:hover .img-2 {
    display: block !important;
    height: 100%;
  }

  .slick-slide {
    margin: 0 5px;
  }

  @media(max-width:992px) {
    .hero {
      width: 90%;
      margin: auto;
    }

    .imagenPegada {
      position: static;
    }
  }

  @media (max-width: 1199px) {
    #comparador .comparison-product-title {
      font-size: 22px !important;
    }
    #comparador .text-\[25px\] {
      font-size: 16px !important;
    }
    #comparador .product-power,
    #comparador .product-flux,
    #comparador .product-lmw,
    #comparador .product-ugr,
    #comparador .product-angle,
    #comparador .product-cri,
    #comparador .product-sdcm,
    #comparador .product-ik,
    #comparador .product-voltage {
      font-size: 16px !important;
    }
  }

  @media (max-width: 767px) {
    .comparalos-columns {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 10px !important;
      padding-left: 10px;
      padding-right: 10px;
    }

    .comparalos-col {
      width: 100% !important;
      min-width: 0 !important;
      flex: none !important;
    }

    .comparalos-col-3 {
      display: none !important;
    }

    .comparalos-col .text-\[25px\] {
      font-size: 22px !important;
    }

    .comparalos-col .comparison-product-title-wrap {
      margin-bottom: 14px !important;
      padding: 0 4px !important;
    }

    .comparalos-col .comparison-product-title {
      font-size: 18px !important;
      line-height: 1.2 !important;
    }

    .comparalos-col .product-image {
      width: 140px !important;
      height: 140px !important;
    }

    .comparalos-col .product-colors {
      padding-top: 16px !important;
    }

    [class^="color-name-display-"] {
      padding-bottom: 8px !important;
    }
  }
</style>
@endpush

@push('scripts')
<script src="{{ asset('/library/lightbox2/lightbox-plus-jquery.js') }}"></script>
<script type="text/javascript" src="{{ asset('/library/slick/slick.min.js') }}"></script>
<script>
  $(document).ready(function(){
    $('.card-carousel').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      dots: true,
      responsive: [
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1
          }
        }
      ]
    });
  });

  lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true
  })
</script>

<script>
const allProducts = @json($comparalosProductsCollection);
const comparableProducts = allProducts.filter(product => {
    const data = (product && product.pimcore_data) || {};
    return Boolean(product && product.id && (product.name || data.name || product.code || data.code || '').trim());
});
const shuffled = comparableProducts.sort(() => 0.5 - Math.random());
const initialProducts = shuffled.slice(0, 3);
let selectedProducts = {1: null, 2: null, 3: null};
let colorVariantsByColumn = {1: [], 2: [], 3: []};
let detailRequestsByColumn = {1: null, 2: null, 3: null};
let productDataByColumn = {1: {}, 2: {}, 3: {}};

function isTwoColumnMobile() {
    return window.innerWidth <= 767;
}

function getComparalosProductTitle(product) {
    if (!product) return '';
    const data = product.pimcore_data || {};
    return (product.name || data.name || product.code || data.code || '').trim();
}

function normalizeMorfologia(value) {
    return value == null ? '' : String(value).trim();
}

function getProductMorfologia(product) {
    return normalizeMorfologia(product && product.morfologia);
}

function isComparableProduct(product) {
    return Boolean(product && product.id && getComparalosProductTitle(product));
}

function getProductsByMorfologia(morfologia) {
    const selectedMorfologia = normalizeMorfologia(morfologia);

    if (!selectedMorfologia || selectedMorfologia === 'all') {
        return allProducts.filter(isComparableProduct);
    }

    return allProducts.filter(product => (
        isComparableProduct(product) && getProductMorfologia(product) === selectedMorfologia
    ));
}

function getAvailableMorfologias() {
    const seen = new Set();
    const morfologias = [];

    allProducts.forEach(product => {
        if (!isComparableProduct(product)) return;

        const morfologia = getProductMorfologia(product);
        if (!morfologia || morfologia === 'N/A' || seen.has(morfologia)) return;

        seen.add(morfologia);
        morfologias.push(morfologia);
    });

    return morfologias.sort((a, b) => a.localeCompare(b, 'es'));
}

function syncMorfologiaOptions() {
    const availableMorfologias = getAvailableMorfologias();

    $('.filter-morfologia').each(function() {
        const $select = $(this);
        const currentValue = normalizeMorfologia($select.val()) || 'all';

        $select.find('option:not([value="all"])').remove();

        availableMorfologias.forEach(morfologia => {
            $('<option>', { value: morfologia, text: morfologia }).appendTo($select);
        });

        $select.val(availableMorfologias.includes(currentValue) ? currentValue : 'all');
    });
}

function syncComparalosTitleHeights() {
    const $allTitles = $('#comparador .comparalos-columns .comparison-product-title-wrap');

    if (!$allTitles.length) return;

    $allTitles.css('height', 'auto');

    const $visibleTitles = $allTitles.filter(':visible');
    if (!$visibleTitles.length) return;

    let maxHeight = 0;

    $visibleTitles.each(function() {
        maxHeight = Math.max(maxHeight, $(this).outerHeight());
    });

    if (maxHeight > 0) {
        $visibleTitles.css('height', `${maxHeight}px`);
    }
}

$(document).ready(function() {
    syncMorfologiaOptions();

    for (let i = 1; i <= 3; i++) {
        updateProductSelect(i, getProductsByMorfologia('all'));
    }

    if (initialProducts && initialProducts.length > 0) {
        initialProducts.forEach((product, index) => {
            const column = index + 1;
            if (isTwoColumnMobile() && column === 3) return;
            syncProductWithColors(column, product.id, true);
        });
    }

    let comparalosTitleResizeTimer = null;
    $(window).on('resize', function() {
        clearTimeout(comparalosTitleResizeTimer);
        comparalosTitleResizeTimer = setTimeout(syncComparalosTitleHeights, 120);
    });
});
// Filtrar productos por morfologÃ­a
$('.filter-morfologia').on('change', function() {
    const column = $(this).data('column');
    const morfologia = $(this).val();

    updateProductSelect(column, getProductsByMorfologia(morfologia));
});

// Actualizar select de productos
function updateProductSelect(column, products) {
    const $list = $(`.custom-product-select[data-column="${column}"] .product-options-list`);
    const $trigger = $(`.custom-product-select[data-column="${column}"] .selected-product-text`);
    productDataByColumn[column] = {};
    $list.empty();
    $trigger.text('Seleccionar producto').css('color', '#9ca3af');
    if (!products || products.length === 0) {
        $list.append('<div class="px-3 py-2 text-[14px] text-[#999]">Sin productos</div>');
        return;
    }
    products.forEach(function(product) {
        productDataByColumn[column][product.id] = product;
        $list.append(`<div class="product-option px-3 py-2 hover:bg-[#BC6935] hover:text-white cursor-pointer text-[14px]" data-column="${column}" data-id="${product.id}">${product.name || ''}</div>`);
    });
}

$(document).on('click', '.custom-product-trigger', function(e) {
    e.stopPropagation();
    const col = $(this).data('column');
    const $dropdown = $(`.custom-product-select[data-column="${col}"] .product-options`);
    const $arrow = $(`.custom-product-select[data-column="${col}"] .product-arrow`);
    const isOpen = !$dropdown.hasClass('hidden');
    $('.product-options').addClass('hidden');
    $('.product-arrow').removeClass('rotate-180');
    if (!isOpen) {
        $dropdown.removeClass('hidden');
        $arrow.addClass('rotate-180');
        const $search = $dropdown.find('.product-search');
        $search.val('').focus();
        $dropdown.find('.product-option').show();
        $dropdown.find('.no-results').addClass('hidden');
    }
});

$(document).on('input', '.product-search', function() {
    const query = $(this).val().toLowerCase();
    const $container = $(this).closest('.product-options');
    let hasVisible = false;
    $container.find('.product-option').each(function() {
        const match = $(this).text().toLowerCase().includes(query);
        $(this).toggle(match);
        if (match) hasVisible = true;
    });
    $container.find('.no-results').toggleClass('hidden', hasVisible || !query);
});

$(document).on('click', '.product-search', function(e) { e.stopPropagation(); });

$(document).on('click', '.product-option', function(e) {
    e.stopPropagation();
    const col = $(this).data('column');
    const productId = $(this).data('id');
    if (!productId) return;
    $(`.custom-product-select[data-column="${col}"] .selected-product-text`).text($(this).text().trim()).css('color', '#333');
    $(`.custom-product-select[data-column="${col}"] .product-options`).addClass('hidden');
    $(`.custom-product-select[data-column="${col}"] .product-arrow`).removeClass('rotate-180');
    if (isTwoColumnMobile() && Number(col) === 3) return;
    syncProductWithColors(col, productId, true);
});

$(document).on('click', function(e) {
    if (!$(e.target).closest('.custom-product-select').length) {
        $('.product-options').addClass('hidden');
        $('.product-arrow').removeClass('rotate-180');
    }
});

// Cargar variantes de color vÃ­a AJAX
function buildProductFromVariant(variant) {
    const variantData = variant.data || {};
    return {
        id: variant.id,
        name: variantData.name || '',
        code: variantData.code || '',
        pimcore_image_url: variant.image,
        pimcore_data: variantData
    };
}

function renderProductWithRealImage(column, product, afterRender) {
    const prevReq = detailRequestsByColumn[column];
    if (prevReq && prevReq.readyState !== 4) {
        prevReq.abort();
    }

    const $img = $(`.product-display-${column} .product-image`);
    $img.css('opacity', '0.5');

    detailRequestsByColumn[column] = $.ajax({
        url: `/api/producto/${product.id}`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data && data.image) {
                product.pimcore_image_url = data.image;
            }
            if (data && data.name) {
                product.name = data.name;
            }
        },
        error: function(xhr, status) {
            if (status !== 'abort') {
                console.error('Error cargando imagen de producto:', product.id, status);
            }
        },
        complete: function(xhr, status) {
            if (status === 'abort') {
                return;
            }
            selectedProducts[column] = product;
            displayProduct(column, product);
            if (typeof afterRender === 'function') {
                afterRender();
            }
            updateComparisonSection();
            $img.css('opacity', '1');
        }
    });
}

function syncProductWithColors(column, productId, autoSelectFirstColor) {
    const baseProduct = allProducts.find(p => p.id == productId);
    $.ajax({
        url: `/api/comparador/color-variants/${productId}`,
        method: 'GET',
        success: function(response) {
            const variants = response.variants || [];
            colorVariantsByColumn[column] = variants;

            const hasActiveVariant = variants.some(v => Number(v.id) === Number(productId));
            let finalProduct = baseProduct || null;
            let finalProductId = Number(productId);

            if (autoSelectFirstColor && variants.length > 0 && !hasActiveVariant) {
                finalProduct = buildProductFromVariant(variants[0]);
                finalProductId = Number(variants[0].id);
            } else if (hasActiveVariant) {
                const activeVariant = variants.find(v => Number(v.id) === Number(productId));
                if (activeVariant) {
                    finalProduct = buildProductFromVariant(activeVariant);
                    finalProductId = Number(activeVariant.id);
                }
            }

            if (!finalProduct && variants.length > 0) {
                finalProduct = buildProductFromVariant(variants[0]);
                finalProductId = Number(variants[0].id);
            }

            if (!finalProduct) return;

            displayColorDots(column, variants, finalProductId);
            renderProductWithRealImage(column, finalProduct);
        },
        error: function(error) {
            console.error('Error cargando variantes:', error);
        }
    });
}

function displayColorDots(column, variants, currentProductId) {
    const $colorList = $(`.product-display-${column} .product-colors ul`);
    $colorList.empty();
    $(`.color-name-display-${column}`).remove();
    
    if (!variants || variants.length === 0) return;
    
    variants.forEach(variant => {
        const colorName = variant.color || 'N/A';
        const colorHex = getColorHex(colorName);
        const isActive = variant.id == currentProductId;
        
        const dotHtml = `
            <li class="inline-block text-center mx-[12px]">
                <button 
                    onclick="changeProductColor(${column}, ${variant.id})"
                    data-product-id="${variant.id}"
                    data-column="${column}"
                    class="color-selector-comparador color-selector-col-${column} w-[33px] h-[33px] rounded-full border-[2px] transition-all hover:scale-110 mb-2 block mx-auto"
                    style="background-color: ${colorHex}; 
                           border-color: ${isActive ? '#BC6935' : '#fff'}; 
                           box-shadow: ${isActive ? '0 0 0 2px white inset' : '0 0 0 2px transparent inset'};"
                    title="${colorName}">
                </button>
            </li>
        `;
        
        $colorList.append(dotHtml);
    });
    
    const activeVariant = variants.find(v => v.id == currentProductId);
    const activeColorName = activeVariant ? (activeVariant.color || 'N/A') : 'N/A';
    
    $(`.product-display-${column} .product-colors`).append(
        `<div class="color-name-display-${column} text-center mt-3 text-[14px] text-[#222] pb-5  font-medium">${activeColorName}</div>`
    );
}

window.changeProductColor = function(column, variantId) {
    const variants = colorVariantsByColumn[column];
    const variant = variants.find(v => v.id == variantId);

    if (!variant) return;

    $(`.color-name-display-${column}`).text(variant.color || 'N/A');

    $(`.color-selector-col-${column}`).each(function() {
        const $button = $(this);
        if ($button.data('product-id') == variantId) {
            $button.css({ 'border-color': '#BC6935', 'box-shadow': '0 0 0 2px white inset' });
        } else {
            $button.css({ 'border-color': '#fff', 'box-shadow': '0 0 0 2px transparent inset' });
        }
    });

    $(`.product-display-${column} .product-image`).attr('src', variant.color_image || variant.image || '/img/placeholder.png');

    const variantTitle = getComparalosProductTitle({
        name: (variant.data && variant.data.name) || '',
        code: (variant.data && variant.data.code) || '',
        pimcore_data: variant.data || {}
    });

    if (variantTitle) {
        $(`.product-display-${column} .comparison-product-title`).text(variantTitle);
        syncComparalosTitleHeights();
    }
};

// Obtener color hexadecimal
function getColorHex(colorName) {
    const colorMap = @json(\App\Models\ColorConfig::getMap());
    const defaultColorHex = '#CCCCCC';
    return colorMap[colorName] || defaultColorHex;
}

// Mostrar producto en su columna
function displayProduct(column, product) {
    const data = product.pimcore_data || {};
    const $display = $(`.product-display-${column}`);
    const productTitle = getComparalosProductTitle(product);
    
    const imageUrl = product.pimcore_image_url || '/img/placeholder.png';
    $display.find('.product-image').attr('src', imageUrl);
    $display.find('.comparison-product-title').text(productTitle);
    
    $display.find('.product-power').text(data.power ? data.power + 'W' : '-');
    $display.find('.product-flux').text(data.flux || '-');
    $display.find('.product-lmw').text(data.lmW ? (isNaN(parseFloat(data.lmW)) ? data.lmW : Math.round(parseFloat(data.lmW))) : '-');
    $display.find('.product-ugr').text(data.ugrValue || '-');
    $display.find('.product-angle').text(data.angle || '-');
    $display.find('.product-cri').text(data.criValue || '-');
    $display.find('.product-sdcm').text(data.sdcmValue || '-');
    $display.find('.product-ik').text(data.ikValue || '-');
    $display.find('.product-voltage').text(data.voltage || '-');
    $display.find('.product-link').attr('href', '/producto/' + product.id);

    $display.removeClass('hidden');
    syncComparalosTitleHeights();
}

// Actualizar secciÃ³n de comparaciÃ³n detallada (mantener tu cÃ³digo existente)
function updateComparisonSection() {
    const products = Object.values(selectedProducts).filter(p => p !== null);
    
    if (products.length === 0) {
        $('#productos-comparados').html('');
        return;
    }
    
    let html = '';
    products.forEach((product, index) => {
        const data = product.pimcore_data || {};
        const isEven = index % 2 === 0;
        const imageUrl = product.pimcore_image_url || '/img/placeholder.png';
        
        html += `
            <div class="grid grid-cols-1 ${isEven ? 'md:grid-cols-2' : 'md:grid-cols-2'} gap-4 justify-between mb-5">
                <div class="${isEven ? 'md:col-span-2' : 'md:col-start-2'} mb-2">
                    <h3>${product.name || product.code}</h3>
                </div>
                
                ${isEven ? `
                    <div class="mb-3">
                        <div class="card-image relative h-[477px]">
                            <i class="fa-solid fa-heart absolute icon-heart"></i>
                            <img src="${imageUrl}" alt="${String(product.name || product.code || 'Producto').replace(/"/g, '&quot;')}" class="block mx-auto max-h-[400px] object-contain">
                        </div>
                    </div>
                    <div class="mb-3">
                        ${getTechnicalTables(data)}
                        <div class="text-right">
                            <a href="/producto/${product.id}" class="inline-block px-5 py-2 text-[#BC6935] border border-[#BC6935] rounded-[30px]">Ver mÃ¡s</a>
                        </div>
                    </div>
                ` : `
                    <div class="">
                        <div class="overflow-x-auto">
                            ${getTechnicalTables(data)}
                        </div>
                        <div class="">
                            <a href="/producto/${product.id}" class="inline-block px-5 py-2 text-[#BC6935] border border-[#BC6935] rounded-[30px] mb-3">Ver mÃ¡s</a>
                        </div>
                    </div>
                    <div class="">
                        <div class="card-image relative w-full h-[477px]">
                            <i class="fa-solid fa-heart absolute icon-heart"></i>
                            <img src="${imageUrl}" alt="${String(product.name || product.code || 'Producto').replace(/"/g, '&quot;')}" class="block mx-auto max-h-[400px] object-contain">
                        </div>
                    </div>
                `}
            </div>
        `;
    });
    
    $('#productos-comparados').html(html);
}

// Generar tablas tÃ©cnicas (mantener tu cÃ³digo)
function getTechnicalTables(data) {
    return `
        <table class="w-full mb-5 text-[15px] border-collapse">
            <thead class="border-b border-black">
                <tr><th colspan="2" class="text-left py-2">INFORMACION TÉCNICA</th></tr>
            </thead>
            <tbody>
                <tr><td class="py-1 w-[60%] border-b border-[#D9D9D9] font-bold">CRI</td><td class="py-1 w-[40%] border-b border-[#D9D9D9] font-bold">${data.criValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">IP</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.ipValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">IK</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.ikValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">CLASE</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.classValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">TENSIÓN</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.voltage || '-'}${data.voltageUom || ''}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">UGR</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.ugrValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">SDCM</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.sdcmValue || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">R9</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.r9Value || '-'}</td></tr>
                <tr><td class="py-1 border-b border-[#D9D9D9] font-bold">LED</td><td class="py-1 border-b border-[#D9D9D9] font-bold">${data.ledModel || '-'}</td></tr>
            </tbody>
        </table>
        
        <table class="w-full mb-5 text-[15px] border-collapse">
            <thead class="border-b border-black">
                <tr><th colspan="2" class="text-left py-2">INFORMACION GENERAL</th></tr>
            </thead>
            <tbody>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 w-[60%] font-bold">USO</td><td class="py-1 w-[40%] font-bold">${data.use || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">ILUMINACION</td><td class="py-1 font-bold">${data.typeOfLight || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">MEDIDAS</td><td class="py-1 font-bold">${data.dimensions || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">CUT OUT</td><td class="py-1 font-bold">${data.cutOut || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">PESO (KG)</td><td class="py-1 font-bold">${data.weight || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">REGULACION</td><td class="py-1 font-bold">${data.control || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">COLOR</td><td class="py-1 font-bold">${data.color || '-'}</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">POTENCIA</td><td class="py-1 font-bold">${data.power || '-'}W</td></tr>
                <tr class="border-b border-[#D9D9D9]"><td class="py-1 font-bold">TEMPERATURA COLOR</td><td class="py-1 font-bold">${data.colorK || '-'}K</td></tr>
            </tbody>
        </table>
    `;
}
</script>
@endpush
@endif
