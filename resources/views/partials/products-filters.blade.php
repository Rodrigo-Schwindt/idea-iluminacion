@php
  $powerLabels = [
    'inferior_4w' => 'Inferior a 4w',
    '5_10w' => 'Entre 5 y 10w',
    '11_18w' => 'Entre 11 y 18w',
    'superior_19w' => 'Superior a 19w',
  ];
@endphp

<form id="filter-form">
  <input type="hidden" name="buscar" id="buscar-input" value="{{ request('buscar') }}">
  <div class="filters-reset-slot" aria-live="polite">
    <div id="active-filters-row" class="active-filters-row{{ ($hasFilters || filled(request('buscar'))) ? ' is-visible' : '' }}">
      <button type="button" id="clear-filters-btn" class="clear-filters-link">Borrar filtros</button>
      <div id="active-filter-tags" class="active-filter-tags-wrap"></div>
    </div>
  </div>

  <div class="filter-section nones mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('uso')">
      Uso
      <i class="fas fa-chevron-up" id="uso-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options nones check collapsed" id="uso-options" style="list-style: none">
      @foreach($filters['uso'] as $uso)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="uso[]" value="{{ $uso }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $uso }}"
                 {{ in_array($uso, request('uso', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $uso }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('familias')">
      Familias
      <i class="fas fa-chevron-up" id="familias-icon" style="color: #BC6935;"></i>
    </div>
    <div id="familias-search-wrapper" class="families-search-wrapper collapsed">
      <div class="families-search-inner">
        <i class="fas fa-search families-search-icon"></i>
        <input type="text" id="familias-search-input" class="families-search-input" placeholder="Buscar..." autocomplete="off">
      </div>
    </div>
    <ul class="p-0 mt-0 filter-options check families-scroll collapsed" id="familias-options" style="list-style: none;">
      @foreach(($filters['familias'] ?? []) as $familia)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="familias[]" value="{{ $familia }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $familia }}"
                 {{ in_array($familia, request('familias', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $familia }}</span>
        </label>
      </li>
      @endforeach
      <li id="familias-no-results" style="display: none; color: #bbb; font-size: 12px; padding: 6px 0; font-style: italic;">Sin resultados</li>
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('aplicaciones')">
      Aplicaciones
      <i class="fas fa-chevron-up" id="aplicaciones-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="aplicaciones-options" style="list-style: none;">
      @foreach($filters['aplicaciones'] as $aplicacion)
      @php
        $aplicacionLabel = preg_replace('/^[A-Za-z0-9]{2}\s+/', '', $aplicacion);
      @endphp
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="aplicaciones[]" value="{{ $aplicacion }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $aplicacionLabel }}"
                 {{ in_array($aplicacion, request('aplicaciones', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $aplicacionLabel }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('temperatura')">
      Temperaturas de color
      <i class="fas fa-chevron-up" id="temperatura-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="temperatura-options" style="list-style: none">
      @foreach($filters['temperaturas'] as $temp)
      @php $temp = trim((string) $temp); @endphp
      @if($temp === '')
        @continue
      @endif
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="temperatura_color[]" value="{{ $temp }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $temp }}"
                 {{ in_array($temp, request('temperatura_color', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $temp }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('potencias')">
      Potencias
      <i class="fas fa-chevron-up" id="potencias-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="potencias-options" style="list-style: none">
      @foreach(($filters['potencias'] ?? []) as $potenciaKey)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="potencias[]" value="{{ $potenciaKey }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $powerLabels[$potenciaKey] ?? $potenciaKey }}"
                 {{ in_array($potenciaKey, request('potencias', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $powerLabels[$potenciaKey] ?? $potenciaKey }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('ip')">
      IP
      <i class="fas fa-chevron-up" id="ip-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="ip-options" style="list-style: none">
      @foreach($filters['ip'] as $ip)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="ip[]" value="{{ $ip }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="IP{{ $ip }}"
                 {{ in_array($ip, request('ip', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">IP{{ $ip }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('voltaje')">
      Voltaje
      <i class="fas fa-chevron-up" id="voltaje-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="voltaje-options" style="list-style: none">
      @foreach(($filters['voltaje'] ?? []) as $voltaje)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="voltaje[]" value="{{ $voltaje }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="{{ $voltaje }}V"
                 {{ in_array($voltaje, request('voltaje', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">{{ $voltaje }}V</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>

  <div class="filter-section mb-6">
    <div class="subtitles filter-title flex justify-between items-center" style="font-weight: bold; cursor: pointer; border: none;" onclick="toggleFilter('ik')">
      IK
      <i class="fas fa-chevron-up" id="ik-icon" style="color: #BC6935;"></i>
    </div>
    <ul class="p-0 mt-2 filter-options check collapsed" id="ik-options" style="list-style: none">
      @foreach(($filters['ik'] ?? []) as $ik)
      <li class="check li">
        <label class="filter-choice">
          <input type="checkbox" name="ik[]" value="{{ $ik }}"
                 class="custom-checkbox filter-checkbox"
                 data-label="IK{{ str_pad($ik, 2, '0', STR_PAD_LEFT) }}"
                 {{ in_array($ik, request('ik', [])) ? 'checked' : '' }}>
          <span class="filter-choice-text">IK{{ str_pad($ik, 2, '0', STR_PAD_LEFT) }}</span>
        </label>
      </li>
      @endforeach
    </ul>
  </div>
</form>
