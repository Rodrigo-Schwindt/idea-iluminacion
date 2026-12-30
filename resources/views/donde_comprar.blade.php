@extends('layouts.apppage')
@section('title', 'Dónde comprar')
@section('description', 'Encontrá los puntos de venta de Idea Iluminación.')

@section('content')
<div class="zz d-flex align-items-center justify-content-center text-white donde-banner donde-fade-in" style="background-image: url({{ asset($section1->img1) }}); height:505px; background-repeat: no-repeat; background-size: cover; background-position: center;">
  <div>
    @if($section1->title1)<h2 class="text-center mb-4 text-white text-center text-[42px] font-light leading-normal tracking-[36.54px] max-[1199px]:text-[32px] max-[1199px]:tracking-[8px] max-[576px]:text-[24px] max-[576px]:tracking-[4px]">{{ $section1->title1 }}</h2>@endif
    <div class="text-[#ccc] donde-fade-up">{!! $section1->content1 !!}</div>
  </div>
  <style>
  </style>
</div>

<div class="my-5">
  <div class="position-relative donde-feature-wrap" style="background-color: #D9D9D9; height:350px">
    <div class="row px-[26px] mx-auto donde-feature-row">
      <div class="col-sm-12 col-md-7">
        <div class="ff w-75 mt-5 donde-fade-left">
          @if($section2->title1)<h1 class="mb-4">{{ $section2->title1 }}</h1>@endif
          {!! $section2->content1 !!}
          <style>
            .ff h1 {
              color: #000;
              font-size: 48px !important;
              font-style: normal;
              font-weight: 400;
              line-height: normal;
            }
            .ff div {
              color: #757575 !important;
              font-size: 16px !important;
              font-style: normal;
              font-weight: 300;
              line-height: normal;
            }
          </style>
        </div>
      </div>
      <div class="col-sm-12 col-md-5 imagenPegada donde-feature-image-wrap donde-fade-right">
        <img src="{{ asset($section2->img1) }}" alt="{{ ($section2->title1 ?? '') ?: 'Dónde comprar' }}" class="w-100 donde-feature-image">
      </div>
    </div>
  </div>
</div>

<div class="my-5 donde-fade-up">
  <div class="px-[26px] row mx-auto">
    <div class="col-sm-12 col-md-4 mb-3 donde-stagger-item">
      <select id="selectCodigoPostal" class="form-control select-custom border-0">
        <option value="">CÓDIGO POSTAL</option>
        @foreach ($codigosPostales as $c)
          <option value="{{ $c }}">{{ $c }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-sm-12 col-md-4 mb-3 donde-stagger-item">
      <select id="selectProvincia" class="form-control select-custom border-0">
        <option value="">PROVINCIA</option>
        @foreach ($provincias as $p)
          <option value="{{ $p->id }}" data-lat="{{ $p->latitud }}" data-lng="{{ $p->longitud }}">
            {{ $p->nombre }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-sm-12 col-md-4 mb-3 donde-stagger-item">
      <select id="selectOrden" class="form-control select-custom border-0">
        <option value="">ORDENAR</option>
        <option value="alfa">Orden alfabético</option>
        <option value="cerca">Cercanía</option>
      </select>
    </div>
    <div class="col-sm-12 mt-5 donde-fade-up">
      <div class="donde-map-layout">
        <aside class="donde-list" id="localesList"></aside>
        <div class="donde-map-wrap">
          <div id="map"></div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .mapa-claro { filter: grayscale(1) brightness(1.06) contrast(0.92); }
  @keyframes donde-fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes donde-fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes donde-fadeLeft {
    from { opacity: 0; transform: translateX(-18px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes donde-fadeRight {
    from { opacity: 0; transform: translateX(18px); }
    to { opacity: 1; transform: translateX(0); }
  }

  .donde-fade-in { animation: donde-fadeIn 0.55s ease both; }
  .donde-fade-up { animation: donde-fadeUp 0.5s ease both; }
  .donde-fade-left { animation: donde-fadeLeft 0.55s ease both; }
  .donde-fade-right { animation: donde-fadeRight 0.55s ease both 0.08s; }
  .donde-stagger-item { animation: donde-fadeUp 0.45s ease both; }
  .donde-stagger-item:nth-child(1) { animation-delay: 0.04s; }
  .donde-stagger-item:nth-child(2) { animation-delay: 0.08s; }
  .donde-stagger-item:nth-child(3) { animation-delay: 0.12s; }

  #map {
    height: 500px;
    width: 100%;
    margin-bottom: 20px;
    border-radius: 8px;
  }

  .select2-container--default .select2-selection--single {
    background-color: #F7F7F7 !important;
    border: 1px solid #757575 !important;
    border-radius: 4px !important;
    height: 45px !important;
    display: flex;
    align-items: center;
  }

  .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #757575 !important;
    padding-left: 15px !important;
    font-weight: 300;
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 45px !important;
  }

  .select2-dropdown {
    border: 1px solid #757575 !important;
  }

  .select2-results__option--highlighted[aria-selected] {
    background-color: #BC6935 !important;
  }

  .leaflet-popup-content {
    min-width: 200px;
  }

  .custom-marker {
    transition: transform 0.3s;
  }

  @media (max-width: 1199px) {
    .donde-banner {
      height: 320px !important;
      padding-left: 16px;
      padding-right: 16px;
    }

    .donde-banner > div {
      width: 100%;
      max-width: 760px;
      margin: 0 auto;
      text-align: center;
    }

    .donde-feature-wrap {
      height: auto !important;
      padding-top: 32px;
    }

    .donde-feature-row {
      margin-left: 0 !important;
      margin-right: 0 !important;
      padding-left: 16px;
      padding-right: 16px;
    }

    .ff {
      width: 100% !important;
      margin-top: 0 !important;
      margin-bottom: 24px;
    }

    .ff h1 {
      font-size: 36px !important;
    }

    .donde-feature-image-wrap {
      position: static !important;
      width: 100% !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
    }

    .donde-feature-image {
      height: 320px;
      object-fit: cover;
      border-radius: 4px;
    }

    .container.row.mx-auto {
      padding-left: 16px;
      padding-right: 16px;
    }

    #map {
      height: 420px;
    }
  }

  @media (max-width: 576px) {
    .donde-banner {
      height: 240px !important;
    }

    .ff h1 {
      font-size: 28px !important;
    }

    .donde-feature-image {
      height: 240px;
    }

    #map {
      height: 320px;
      border-radius: 6px;
    }
  }

  .donde-map-layout {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 20px;
    align-items: flex-start;
  }

  .donde-list {
    max-height: 500px;
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding-right: 8px;
    box-sizing: border-box;
  }

  .donde-list::-webkit-scrollbar {
    width: 5px;
  }

  .donde-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 99px;
  }

  .donde-list::-webkit-scrollbar-thumb {
    background: #BC6935;
    border-radius: 99px;
  }

  .donde-list::-webkit-scrollbar-thumb:hover {
    background: #a35729;
  }

  .donde-map-wrap #map {
    height: 500px;
  }

  .donde-local-card {
    padding: 14px 16px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #fff;
    cursor: pointer;
    transition: border-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
    width: 100%;
    flex-shrink: 0;
  }

  .donde-local-card:hover {
    border-color: #BC6935;
    box-shadow: 0 2px 8px rgba(188, 105, 53, 0.12);
  }

  .donde-local-card.active {
    border-color: #BC6935;
    background: #fef7f2;
  }

  .donde-local-card__name {
    font-size: 15px;
    font-weight: 600;
    color: #1a1a1a;
    margin: 0 0 4px 0;
  }

  .donde-local-card__address {
    font-size: 13px;
    color: #6b6b6b;
    margin: 0 0 2px 0;
  }

  .donde-local-card__meta {
    font-size: 12px;
    color: #9ca3af;
    margin: 0 0 4px 0;
  }

  .donde-local-card__phone {
    font-size: 12px;
    color: #6b6b6b;
    margin: 0 0 2px 0;
  }

  .donde-local-card__links {
    display: flex;
    gap: 10px;
    margin-top: 6px;
  }

  .donde-local-card__link {
    font-size: 12px;
    color: #BC6935;
    text-decoration: underline;
    text-decoration-color: #BC6935;
  }

  .donde-list-empty {
    font-size: 13px;
    color: #9ca3af;
  }

  @media (max-width: 900px) {
    .donde-map-layout {
      grid-template-columns: 1fr;
    }

    .donde-list {
      flex-direction: row;
      flex-wrap: nowrap;
      max-height: none;
      overflow-x: auto;
      overflow-y: hidden;
      padding-right: 0;
      padding-bottom: 8px;
      gap: 12px;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .donde-list::-webkit-scrollbar {
      height: 5px;
      width: auto;
    }

    .donde-local-card {
      width: 100%;
      min-width: 0;
      max-width: none;
      flex-shrink: 0;
      scroll-snap-align: start;
      scroll-snap-stop: always;
    }

    .donde-map-wrap #map {
      height: 380px;
    }
  }

  @media (max-width: 576px) {
    .donde-map-wrap #map {
      height: 300px;
    }
  }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const ALL_LOCALES = @json($locales);

    let map;
    let markers = [];
    let localMarkerMap = new Map();
    let userLat = null;
    let userLng = null;
    let userMarker = null;

    function normalizeText(value) {
        return (value || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\bprovincia de\b|\bprovincia del\b/g, '')
            .trim();
    }

    function getSelectedProvinciaName() {
        return $('#selectProvincia').find('option:selected').text().trim();
    }

    function getLocalesByProvincia() {
        const provinciaSeleccionada = normalizeText(getSelectedProvinciaName());

        if (!provinciaSeleccionada) {
            return [...ALL_LOCALES];
        }

        return ALL_LOCALES.filter(local => normalizeText(local.provincia) === provinciaSeleccionada);
    }

    function applyCurrentFilters() {
        let locales = getLocalesByProvincia();
        const orden = $('#selectOrden').val();

        if (orden === 'alfa') {
            locales = [...locales].sort((a, b) =>
                (a.nombre || '').localeCompare(b.nombre || '', 'es')
            );
        } else if (orden === 'cerca' && userLat && userLng) {
            locales = [...locales]
                .filter(l => l.latitud && l.longitud)
                .sort((a, b) =>
                    calcDistance(userLat, userLng, a.latitud, a.longitud) -
                    calcDistance(userLat, userLng, b.latitud, b.longitud)
                );
        }

        addMarkers(locales);
        return locales;
    }

    $(document).ready(function() {
        initMap();

        $('.select-custom').select2({
            width: '100%',
            language: {
                noResults: function() { return "No se encontraron resultados"; }
            }
        });

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                userLat = pos.coords.latitude;
                userLng = pos.coords.longitude;

                const userIcon = L.divIcon({
                    html: `<div style="background-color:#3b82f6; width:14px; height:14px; border-radius:50%; border:2px solid white; box-shadow:0 0 6px rgba(59,130,246,0.6);"></div>`,
                    className: '',
                    iconSize: [14, 14],
                    iconAnchor: [7, 7]
                });

                userMarker = L.marker([userLat, userLng], { icon: userIcon })
                    .addTo(map)
                    .bindPopup('Tu ubicación');

                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${userLat}&lon=${userLng}&format=json&addressdetails=1`, {
                    headers: { 'Accept-Language': 'es' }
                })
                .then(r => r.json())
                .then(data => {
                    const provincia = data.address && (data.address.state || data.address.province);
                    if (!provincia) return;

                    const provNorm = normalizeText(provincia);
                    let bestOption = null;
                    let bestScore = 0;

                    $('#selectProvincia option').each(function() {
                        const optText = normalizeText($(this).text());
                        if (!optText) return;
                        let score = 0;
                        if (optText === provNorm) score = 3;
                        else if (provNorm.includes(optText) || optText.includes(provNorm)) score = 2;
                        else {
                            provNorm.split(' ').forEach(w => { if (w.length > 3 && optText.includes(w)) score++; });
                        }
                        if (score > bestScore) { bestScore = score; bestOption = $(this); }
                    });

                    if (bestOption && bestScore > 0) {
                        $('#selectProvincia').val(bestOption.val()).trigger('change');
                    } else {
                        map.setView([userLat, userLng], 12);
                    }
                })
                .catch(() => map.setView([userLat, userLng], 12));
            }, function() {});
        }

        $('#selectProvincia').on('change', function() {
            const locales = applyCurrentFilters();
            const selectedOption = $(this).find('option:selected');

            if (!locales.length) {
                const lat = parseFloat(selectedOption.data('lat'));
                const lng = parseFloat(selectedOption.data('lng'));

                if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                    map.setView([lat, lng], 7);
                }
            }
        });

        $('#selectCodigoPostal').on('change', function() {
            const cp = $(this).val();
            if (!cp) return;

            const urls = [
                `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(cp)}+Argentina&format=json&limit=1&addressdetails=1`,
                `https://nominatim.openstreetmap.org/search?postalcode=${encodeURIComponent(cp)}&countrycodes=ar&format=json&limit=1`
            ];

            function tryFetch(index) {
                if (index >= urls.length) return;
                fetch(urls[index], { headers: { 'Accept-Language': 'es' } })
                    .then(r => r.json())
                    .then(data => {
                        if (data.length > 0) {
                            map.setView([parseFloat(data[0].lat), parseFloat(data[0].lon)], 13);
                        } else {
                            tryFetch(index + 1);
                        }
                    })
                    .catch(() => tryFetch(index + 1));
            }

            tryFetch(0);
        });

        $('#selectOrden').on('change', function() {
            const orden = $(this).val();
            const filteredLocales = getLocalesByProvincia();

            if (orden === 'alfa') {
                const sorted = [...filteredLocales].sort((a, b) =>
                    (a.nombre || '').localeCompare(b.nombre || '', 'es')
                );
                addMarkers(sorted);
                return;
            }

            if (orden === 'cerca') {
                if (!userLat || !userLng) {
                    if (!navigator.geolocation) return;
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        userLat = pos.coords.latitude;
                        userLng = pos.coords.longitude;
                        sortByDistance();
                    });
                } else {
                    sortByDistance();
                }
                return;
            }

            applyCurrentFilters();
        });
    });

    function calcDistance(lat1, lng1, lat2, lng2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLng/2) * Math.sin(dLng/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function sortByDistance() {
        const sorted = getLocalesByProvincia()
            .filter(l => l.latitud && l.longitud)
            .sort((a, b) =>
            calcDistance(userLat, userLng, a.latitud, a.longitud) -
            calcDistance(userLat, userLng, b.latitud, b.longitud)
        );

        addMarkers(sorted);
        map.setView([userLat, userLng], 12);

        if (sorted.length > 0) {
            const nearest = localMarkerMap.get(sorted[0].id);
            if (nearest) nearest.openPopup();
        }
    }

    function initMap() {
        const center = [-34.603722, -58.381592];
        map = L.map('map').setView(center, 12);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
            className: 'mapa-claro',
            maxZoom: 19
        }).addTo(map);

        addMarkers(ALL_LOCALES);
        L.control.scale().addTo(map);
    }

    function addMarkers(locales) {
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        localMarkerMap = new Map();

        const createIcon = () => L.divIcon({
            html: `<div style="background-color:#BC6935; width:18px; height:18px; border-radius:50%; border:2px solid white; box-shadow:0 0 5px rgba(0,0,0,0.3);"></div>`,
            className: 'custom-marker',
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });

        locales.forEach(local => {
            if (!local.latitud || !local.longitud) return;

            const marker = L.marker([local.latitud, local.longitud], { icon: createIcon() })
                .addTo(map)
                .bindPopup(`
                    <div style="padding:5px; min-width:200px;">
                        <h6 style="margin-bottom:5px; color:#BC6935;"><strong>${local.nombre}</strong></h6>
                        <p style="margin:0 0 8px 0; font-size:13px; color:#555;">${local.direccion || ''}</p>
                        <div style="border-top:1px solid #eee; padding-top:8px;">
                            ${local.telefono ? `<p style="margin:0 0 4px 0; font-size:13px; color:#333;">${local.telefono}</p>` : ''}
                            ${local.insta ? `<a href="https://www.instagram.com/${local.insta.replace('@','')}" target="_blank" style="display:block; margin-bottom:4px; font-size:13px; color:#333; text-decoration:underline; text-decoration-color:#BC6935;">Instagram</a>` : ''}
                            ${local.web ? `<a href="${local.web}" target="_blank" style="display:block; font-size:13px; color:#333; text-decoration:underline; text-decoration-color:#BC6935;">Sitio Web</a>` : ''}
                        </div>
                    </div>
                `);

            markers.push(marker);
            localMarkerMap.set(local.id, marker);
        });

        if (markers.length > 0) {
            map.fitBounds(new L.featureGroup(markers).getBounds().pad(0.1));
        }

        renderList(locales);
    }

    function renderList(locales) {
        const container = document.getElementById('localesList');
        if (!container) return;

        container.innerHTML = '';

        if (!locales.length) {
            container.innerHTML = '<p class="donde-list-empty">Sin resultados.</p>';
            return;
        }

        locales.forEach(local => {
            const card = document.createElement('div');
            card.className = 'donde-local-card';
            card.dataset.id = local.id;

            const meta = [local.ciudad, local.codigo_postal ? `(${local.codigo_postal})` : null, local.provincia]
                .filter(Boolean).join(' ');

            const links = [
                local.insta ? `<a class="donde-local-card__link" href="https://www.instagram.com/${local.insta.replace('@','')}" target="_blank" onclick="event.stopPropagation()">Instagram</a>` : '',
                local.web   ? `<a class="donde-local-card__link" href="${local.web}" target="_blank" onclick="event.stopPropagation()">Web</a>` : ''
            ].filter(Boolean).join('');

            card.innerHTML = `
                <p class="donde-local-card__name">${local.nombre || ''}</p>
                ${local.direccion ? `<p class="donde-local-card__address">${local.direccion}</p>` : ''}
                ${meta ? `<p class="donde-local-card__meta">${meta}</p>` : ''}
                ${local.telefono ? `<p class="donde-local-card__phone">Tel: ${local.telefono}</p>` : ''}
                ${links ? `<div class="donde-local-card__links">${links}</div>` : ''}
            `;

            card.addEventListener('click', () => {
                document.querySelectorAll('.donde-local-card').forEach(c => c.classList.remove('active'));
                card.classList.add('active');

                const marker = localMarkerMap.get(local.id);
                if (marker) {
                    map.setView(marker.getLatLng(), 14);
                    marker.openPopup();
                }
            });

            container.appendChild(card);
        });
    }
</script>
@endpush
