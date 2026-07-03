<div class="articulos-section prod-anim">
  <h2 class="articulos-titulo">Códigos Familia</h2>
  <button type="button" id="articulos-filtros-toggle" class="articulos-filtros-toggle-btn">Filtros</button>
</div>

<div id="articulos-filter-panel" class="articulos-filter-panel" aria-label="Filtros de articulos">
  <div class="articulos-tags-row">
    <div id="articulos-tags-list" class="articulos-tags-list"></div>
    <button type="button" id="articulos-clear-filters" class="articulos-clear-filters" disabled>X Borrar Filtros</button>
  </div>

  <div class="articulos-filter-row">
    <div class="articulos-filter-field">
      <span>POTENCIA</span>
      <div class="articulos-custom-select" data-articulos-select="power">
        <input type="hidden" id="articulos-filter-power" data-articulos-filter="power" value="">
        <button type="button" class="articulos-select-trigger" disabled>
          <span class="articulos-selected-text">Seleccionar</span>
          <svg class="articulos-arrow-icon" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </button>
        <div class="articulos-select-options hidden"></div>
      </div>
    </div>

    <div class="articulos-filter-field">
      <span>FLUJO LUMÍNICO</span>
      <div class="articulos-custom-select" data-articulos-select="flux">
        <input type="hidden" id="articulos-filter-flux" data-articulos-filter="flux" value="">
        <button type="button" class="articulos-select-trigger" disabled>
          <span class="articulos-selected-text">Seleccionar</span>
          <svg class="articulos-arrow-icon" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </button>
        <div class="articulos-select-options hidden"></div>
      </div>
    </div>

    <div class="articulos-filter-field">
      <span>ÁNGULO</span>
      <div class="articulos-custom-select" data-articulos-select="angle">
        <input type="hidden" id="articulos-filter-angle" data-articulos-filter="angle" value="">
        <button type="button" class="articulos-select-trigger" disabled>
          <span class="articulos-selected-text">Seleccionar</span>
          <svg class="articulos-arrow-icon" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </button>
        <div class="articulos-select-options hidden"></div>
      </div>
    </div>

    <div class="articulos-filter-field">
      <span>TEMP. DE COLOR</span>
      <div class="articulos-custom-select" data-articulos-select="colorK">
        <input type="hidden" id="articulos-filter-colorK" data-articulos-filter="colorK" value="">
        <button type="button" class="articulos-select-trigger" disabled>
          <span class="articulos-selected-text">Seleccionar</span>
          <svg class="articulos-arrow-icon" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </button>
        <div class="articulos-select-options hidden"></div>
      </div>
    </div>

    <div class="articulos-filter-field">
      <span>DIM</span>
      <div class="articulos-custom-select" data-articulos-select="dim_value">
        <input type="hidden" id="articulos-filter-dim_value" data-articulos-filter="dim_value" value="">
        <button type="button" class="articulos-select-trigger" disabled>
          <span class="articulos-selected-text">Seleccionar</span>
          <svg class="articulos-arrow-icon" width="14" height="7" viewBox="0 0 18 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.00016 8.64216L-7.55415e-08 1.72819L1.99969 -6.99396e-07L9 6.04988L16.0003 -8.7409e-08L18 1.72819L9.99984 8.64216C9.73464 8.87128 9.375 9 9 9C8.625 9 8.26536 8.87128 8.00016 8.64216Z" fill="#BC6935"/>
          </svg>
        </button>
        <div class="articulos-select-options hidden"></div>
      </div>
    </div>

    <div class="articulos-filter-field articulos-filter-colors">
      <span>COLOR</span>
      <div id="articulos-filter-color-options" class="articulos-color-options" role="group" aria-label="Color"></div>
    </div>
  </div>
</div>

<div id="ver-codigos" class="overflow-x-auto mt-[20px] max-[1199px]:mt-[10px] pb-5 prod-anim">
  <table class="w-full text-xs border-collapse" style="table-layout: auto;">
    <thead class="border-b border-black">
      <tr>
        <th class="py-2 px-2 text-left font-semibold">Código</th>
        <th class="py-2 px-2 text-left font-semibold">LED</th>
        <th class="py-2 px-2 text-left font-semibold">Driver</th>
        <th class="py-2 px-2 text-left font-semibold">DIM</th>
        <th class="py-2 px-2 text-left font-semibold">Temp.</th>
        <th class="py-2 px-2 text-left font-semibold">Ángulo</th>
        <th class="py-2 px-2 text-left font-semibold">Flujo lum.</th>
        <th class="py-2 px-2 text-left font-semibold">CRI</th>
        <th class="py-2 px-2 text-left font-semibold">Potencia</th>
        <th class="py-2 px-2 text-left font-semibold">Eficiencia</th>
        <th class="py-2 px-2 text-left font-semibold">Dimensiones</th>
        <th class="py-2 px-2 text-left font-semibold">Estanqueidad</th>
        <th class="py-2 px-2 text-left font-semibold">Color</th>
        <th class="py-2 px-2 text-center font-semibold">Descargas</th>
      </tr>
    </thead>
    <tbody id="tabla-articulos-body">
      @forelse($familySiblings->take(5) as $prod)
        @php
          $data = $prod->pimcore_data ?? [];
          $pimBase = 'https://pim.ideailuminacion.com.ar';
          $dlFicha = route('producto.descargar', [$prod->id, 'ficha-tecnica']);
          $dlCad = isset($data['cadBlocks'][0]['element']['fullpath']) ? $pimBase . $data['cadBlocks'][0]['element']['fullpath'] : null;
          $dlIes = isset($data['photometricCurves']['fullpath']) ? $pimBase . $data['photometricCurves']['fullpath'] : null;
          $dlTwoD = isset($data['twoDImage']['fullpath']) ? $pimBase . $data['twoDImage']['fullpath'] : null;
          $dlInst = isset($data['InstallationsInstructions']['fullpath']) ? $pimBase . $data['InstallationsInstructions']['fullpath'] : null;
          $dlSticker = isset($data['sticker']['fullpath']) ? $pimBase . $data['sticker']['fullpath'] : null;
        @endphp
        <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
          <td class="py-3 px-2">{{ $prod->code ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ $data['Tech'] ?? $data['typeOfLight'] ?? 'LED' }}</td>
          <td class="py-3 px-2">{{ $prod->driver_format ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ $prod->dim_value ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ isset($data['colorK']) ? $data['colorK'] . 'K' : 'N/A' }}</td>
          <td class="py-3 px-2">{{ $data['angle'] ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ isset($data['flux']) ? number_format($data['flux']) . ' lm' : 'N/A' }}</td>
          <td class="py-3 px-2">{{ $data['criValue'] ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ isset($data['power']) ? $data['power'] . ' W' : 'N/A' }}</td>
          <td class="py-3 px-2">{{ isset($data['lmW']) ? $data['lmW'] . ' lm/W' : 'N/A' }}</td>
          <td class="py-3 px-2">{{ $data['dimensions'] ?? 'N/A' }}</td>
          <td class="py-3 px-2">{{ isset($data['ipValue']) ? 'IP' . $data['ipValue'] : 'N/A' }}</td>
          <td class="py-3 px-2">{{ $data['color'] ?? 'N/A' }}</td>
          <td class="py-3 px-2 text-center">
            <div class="art-dl-wrap">
              <button type="button" class="art-dl-trigger" title="Descargas">
                <svg width="14" height="17" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 6H10V0H4V6H0L7 13L14 6ZM0 15V17H14V15H0Z" fill="black"/></svg>
              </button>
              <div class="art-dl-dropdown">
                <div class="art-dl-title">Descargas</div>
                <a href="{{ $dlFicha }}" target="_blank" class="art-dl-item">Ficha Técnica</a>
                @if($dlCad)<a href="{{ $dlCad }}" target="_blank" class="art-dl-item">Bloque Cad</a>@endif
                @if($dlIes)<a href="{{ $dlIes }}" target="_blank" class="art-dl-item">IES</a>@endif
                @if($dlTwoD)<a href="{{ $dlTwoD }}" target="_blank" class="art-dl-item">CAD 2D/3D</a>@endif
                @if($dlInst)<a href="{{ $dlInst }}" target="_blank" class="art-dl-item">Instrucciones</a>@endif
                @if($dlSticker)<a href="{{ $dlSticker }}" target="_blank" class="art-dl-item">Catálogo</a>@endif
              </div>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="14" class="py-8 text-center text-gray-500">
            No hay productos disponibles en esta categoria
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div id="articulos-ver-mas-wrap" class="flex justify-center mt-2 mb-2{{ $familySiblings->count() <= 5 ? ' hidden' : '' }}">
  <button type="button" id="articulos-ver-mas" class="articulos-ver-mas-btn">Ver más</button>
</div>

@if(isset($categoryProducts) && method_exists($categoryProducts, 'links'))
<div class="mt-6">
  {{ $categoryProducts->links() }}
</div>
@endif

@push('css')
@once
<style>
  .articulos-section {
    margin-bottom: 0;
  }

  .articulos-titulo {
    font-size: 2rem;
    font-weight: 400;
    color: #111;
    margin-bottom: 14px;
    line-height: 1.2;
  }

  .articulos-filtros-toggle-btn {
    display: inline-flex;
    align-items: center;
    background: #111;
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 10px 52px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    margin-bottom: 0;
    transition: background 0.2s ease;
  
  }

  .articulos-filtros-toggle-btn:hover {
    background: #333;
  }

  .articulos-filter-panel {
    display: none;
    position: relative;
    z-index: 30;
    overflow: visible;
    background: #f7f7f7;
    margin-top: 12px;
    border-radius: 8px 8px 0 0;
    padding: 28px 24px 30px;
    width: 100%;
  }

  .articulos-tags-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 28px;
    margin-bottom: 18px;
    flex-wrap: wrap;
    gap: 8px;
  }

  .articulos-tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 16px;
    align-items: center;
  }

  .articulos-active-tag {
    border: none;
    background: transparent;
    font-size: 14px;
    color: #BC6935;
    cursor: pointer;
    padding: 2px 0;
    white-space: nowrap;
    transition: opacity 0.15s ease;
  }

  .articulos-active-tag:hover {
    opacity: 0.7;
  }

  .articulos-filter-row {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
  }

  .articulos-filter-field {
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 0;
    flex: 1;
    min-width: 120px;
  }

  .articulos-filter-field > span {
    color: #111;
    font-size: 13px;
    font-weight: 400;
    letter-spacing: 0;
    line-height: 1.2;
    white-space: nowrap;
  }

  .articulos-filter-colors {
    flex: 0 0 auto;
    min-width: 0;
  }

  .articulos-custom-select {
    position: relative;
  }

  .articulos-custom-select.is-open {
    z-index: 60;
  }

  .articulos-select-trigger {
    width: 100%;
    height: 38px;
    border: 1px solid #4f4f4f;
    border-radius: 4px;
    background: transparent;
    color: #222;
    font-size: 13px;
    padding: 0 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    text-align: left;
  }

  .articulos-selected-text {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    letter-spacing: 0;
  }

  .articulos-arrow-icon {
    flex-shrink: 0;
    transition: transform 0.3s ease;
  }

  .articulos-custom-select.is-open .articulos-arrow-icon {
    transform: rotate(180deg);
  }

  .articulos-select-trigger:disabled {
    color: #9b9b9b;
    border-color: #bdbdbd;
    cursor: not-allowed;
  }

  .articulos-select-options {
    position: absolute;
    z-index: 50;
    top: calc(100% + 4px);
    left: 0;
    width: 100%;
    max-height: 220px;
    overflow-y: auto;
    border: none;
    border-radius: 5px;
    background: #F7F7F7;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
  }

  #ver-codigos {
    position: relative;
    z-index: 1;
  }

  .articulos-select-options.hidden {
    display: none;
  }

  .articulos-select-options::-webkit-scrollbar {
    width: 5px;
  }

  .articulos-select-options::-webkit-scrollbar-thumb {
    background: #BC6935;
    border-radius: 5px;
  }

  .articulos-select-option {
    padding: 9px 12px;
    color: #333;
    font-size: 13px;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
  }

  .articulos-select-option:hover,
  .articulos-select-option.active {
    background: #BC6935;
    color: #fff;
  }

  .articulos-color-options {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 38px;
    flex-wrap: wrap;
  }

  .articulos-color-dot {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: 1px solid #d3d3d3;
    cursor: pointer;
    padding: 0;
    flex-shrink: 0;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
  }

  .articulos-color-dot:hover,
  .articulos-color-dot.active {
    border-color: #BC6935;
    box-shadow: 0 0 0 2px #BC6935;
  }

  .articulos-color-dot:hover {
    transform: scale(1.06);
  }

  .articulos-clear-filters {
    border: none;
    background: transparent;
    color: #BC6935;
    font-size: 14px;
    padding: 2px 0;
    cursor: pointer;
    white-space: nowrap;
    transition: opacity 0.15s ease;
    flex-shrink: 0;
  }

  .articulos-clear-filters:hover {
    opacity: 0.7;
  }

  .articulos-clear-filters:disabled {
    opacity: 0.35;
    cursor: not-allowed;
  }

  .articulos-filter-empty {
    color: #757575;
    font-size: 13px;
  }

  .art-dl-wrap {
    position: relative;
    display: inline-block;
  }

  .art-dl-trigger {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px 6px;
    display: inline-flex;
    align-items: center;
    border-radius: 4px;
    transition: opacity 0.15s ease;
  }

  .art-dl-trigger:hover {
    opacity: 0.6;
  }

  .art-dl-dropdown {
    display: none;
  }

  .art-dl-portal {
    position: fixed;
    z-index: 9999;
    background: #f7f7f7;
    border-radius: 6px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.14);
    min-width: 180px;
    overflow: hidden;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.18s ease;
  }

  .art-dl-portal.is-visible {
    opacity: 1;
    pointer-events: auto;
  }

  .art-dl-title {
    padding: 12px 16px 8px;
    font-weight: 600;
    font-size: 13px;
    color: #111;
  }

  .art-dl-item {
    display: block;
    padding: 9px 16px;
    font-size: 13px;
    color: #333;
    text-decoration: none;
    border-top: 1px solid #e5e5e5;
    transition: background 0.15s ease, color 0.15s ease;
    white-space: nowrap;
  }

  .art-dl-item:hover {
    background: #ececec;
    color: #BC6935;
  }

  .articulos-ver-mas-btn {
    border: 1px solid #BC6935;
    color: #BC6935;
    background: transparent;
    border-radius: 50px;
    padding: 10px 48px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s ease, color 0.2s ease;
  }

  .articulos-ver-mas-btn:hover {
    background: #BC6935;
    color: #fff;
  }

  @media (max-width: 991px) {
    .articulos-filter-row {
      gap: 12px;
    }

    .articulos-filter-field {
      flex: 1 1 calc(33% - 12px);
      min-width: 130px;
    }

    .articulos-filter-colors {
      flex: 0 0 auto;
    }
  }

  @media (max-width: 640px) {
    .articulos-filter-panel {
      padding: 16px;
    }

    .articulos-titulo {
      font-size: 1.6rem;
    }

    .articulos-filter-field {
      flex: 1 1 calc(50% - 8px);
      min-width: 0;
    }

    .articulos-filter-row {
      gap: 10px;
    }

    .articulos-tags-row {
      flex-direction: column;
      align-items: flex-start;
    }
  }

  @media (max-width: 420px) {
    .articulos-filter-field {
      flex: 1 1 100%;
    }
  }
</style>
@endonce
@endpush
