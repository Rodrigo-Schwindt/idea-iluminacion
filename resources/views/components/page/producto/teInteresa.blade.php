<div class="te-interesa-wrap text-center prod-anim" style="font-size: 36px">
  <div class="">¿Te interesa este producto?</div>
  <div class="fw-bold">ENCONTRÁ TU COMERCIALIZADOR <br> MÁS CERCANO</div>
  <div class="my-3">
      <div class="map-producto-shell">
          <div id="mapProducto" style="height: 400px; width: 100%;"></div>
          <button type="button" id="mapProductoOverlay" class="map-producto-overlay" aria-label="Activar mapa"></button>
      </div>
  </div>
</div>

@push('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  #mapProducto {
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }

  .map-producto-shell {
      position: relative;
  }

  .map-producto-overlay {
      position: absolute;
      inset: 0;
      border: none;
      border-radius: 8px;
      background: transparent;
      padding: 0;
      z-index: 500;
  }

  .map-producto-overlay.is-hidden {
      display: none;
  }

  .leaflet-popup-content {
      min-width: 180px;
  }

  @media (max-width: 1199px) {
      .te-interesa-wrap {
          font-size: 22px !important;
      }
      #mapProducto {
          height: 300px !important;
      }
  }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const fallbackCenter = [-34.603722, -58.381592];
  const mapElement = document.getElementById('mapProducto');
  const mapOverlay = document.getElementById('mapProductoOverlay');

  const mapProducto = L.map('mapProducto', {
      scrollWheelZoom: false,
      dragging: false,
      touchZoom: false,
      doubleClickZoom: false,
      boxZoom: false,
      keyboard: false
  }).setView(fallbackCenter, 12);

  L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
      maxZoom: 20,
      subdomains: ['mt0','mt1','mt2','mt3'],
      attribution: '&copy; Google Maps'
  }).addTo(mapProducto);

  const createIcon = () => L.divIcon({
      html: `<div style="background-color: #BC6935; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.5);"></div>`,
      className: 'custom-marker',
      iconSize: [20, 20],
      iconAnchor: [10, 10]
  });

  const userIcon = L.divIcon({
      html: `<div style="background-color: #3B82F6; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 8px rgba(59,130,246,0.7);"></div>`,
      className: 'user-marker',
      iconSize: [16, 16],
      iconAnchor: [8, 8]
  });

  const locales = @json($locales ?? []);
  const markers = [];

  const deactivateMapInteractions = () => {
      mapProducto.scrollWheelZoom.disable();
      mapProducto.dragging.disable();
      mapProducto.touchZoom.disable();
      mapProducto.doubleClickZoom.disable();
      mapProducto.boxZoom.disable();
      mapProducto.keyboard.disable();
      if (mapOverlay) {
          mapOverlay.classList.remove('is-hidden');
      }
  };

  const activateMapInteractions = () => {
      mapProducto.scrollWheelZoom.enable();
      mapProducto.dragging.enable();
      mapProducto.touchZoom.enable();
      mapProducto.doubleClickZoom.enable();
      mapProducto.boxZoom.enable();
      mapProducto.keyboard.enable();
      if (mapOverlay) {
          mapOverlay.classList.add('is-hidden');
      }
  };

  locales.forEach(local => {
      if (local.latitud && local.longitud) {
          const marker = L.marker([local.latitud, local.longitud], { icon: createIcon() })
              .addTo(mapProducto)
              .bindPopup(`
                  <div style="min-width: 180px;">
                      <h6><strong>${local.nombre}</strong></h6>
                      <p class="m-0 small">${local.direccion}</p>
                      ${local.telefono ? `<p class="m-0 small mt-1"><i class="fas fa-phone"></i> ${local.telefono}</p>` : ''}
                  </div>
              `);
          markers.push(marker);
      }
  });

  const centerOnUser = (lat, lng) => {
      L.marker([lat, lng], { icon: userIcon })
          .addTo(mapProducto)
          .bindPopup('<div style="min-width:120px;"><strong>Tu ubicación</strong></div>');
      mapProducto.setView([lat, lng], 13);
  };

  if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
          (pos) => centerOnUser(pos.coords.latitude, pos.coords.longitude),
          () => {
              if (markers.length > 0) {
                  mapProducto.fitBounds(new L.featureGroup(markers).getBounds().pad(0.1));
              }
          },
          { timeout: 6000 }
      );
  } else if (markers.length > 0) {
      mapProducto.fitBounds(new L.featureGroup(markers).getBounds().pad(0.1));
  }

  if (mapOverlay) {
      mapOverlay.addEventListener('click', function() {
          activateMapInteractions();
      });
  }

  if (mapElement) {
      mapElement.addEventListener('mouseleave', function() {
          deactivateMapInteractions();
      });
  }

  document.addEventListener('click', function(event) {
      const clickedInsideMap = event.target.closest('.map-producto-shell');
      if (!clickedInsideMap) {
          deactivateMapInteractions();
      }
  });

  deactivateMapInteractions();
});
</script>
@endpush
