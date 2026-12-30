@extends('layouts.apppage')
@section('title', 'Dónde comprar')
@section('description', 'Encontrá los puntos de venta de Idea Iluminación.')
@section('content')
<div class="row">
    <!-- Mapa -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-map"></i> Mapa Interactivo</h5>
            </div>

        </div>
    </div>
</div>
@endsection
@push('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    #map {
        height: 500px;
        width: 100%;
        margin-bottom: 20px;
    }

    .leaflet-popup-content {
        min-width: 200px;
    }

    .local-card {
        transition: transform 0.2s;
        cursor: pointer;
    }

    .local-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .marker-tienda {
        color: #3498db;
    }

    .marker-restaurante {
        color: #e74c3c;
    }

    .marker-oficina {
        color: #2ecc71;
    }

    .marker-almacen {
        color: #f39c12;
    }
</style>
@endpush

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Geocoder Plugin -->
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<!-- SweetAlert2 para mensajes bonitos -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Variables globales
    let map;
    let markers = [];
    const iconColors = {
        tienda: 'blue',
        restaurante: 'red',
        oficina: 'green',
        almacen: 'orange'
    };

    // Inicializar mapa cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        initMap();
    });

    function initMap() {
        // Coordenadas iniciales (BA, Argentina)
        const center = [-34.603722, -58.381592];
        
        // Crear mapa
        map = L.map('map').setView(center, 12);
        
        // Agregar capa de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Agregar control de búsqueda
        L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: 'Buscar dirección...',
            errorMessage: 'Dirección no encontrada',
            showResultIcons: true
        })
        .on('markgeocode', function(e) {
            map.fitBounds(e.geocode.bbox);
            // Colocar marcador temporal
            L.marker(e.geocode.center)
                .addTo(map)
                .bindPopup(`<b>${e.geocode.name}</b>`)
                .openPopup();
        })
        .addTo(map);
        
        // Agregar marcadores de locales
        const locales = @json($locales);
        addMarkers(locales);
        
        // Agregar control de escala
        L.control.scale().addTo(map);
    }

    function addMarkers(locales) {
        // Limpiar marcadores anteriores
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        
        // Crear iconos personalizados
        const createIcon = (tipo) => {
            const color = iconColors[tipo] || 'blue';
            return L.divIcon({
                html: `<div style="background-color: ${color}; 
                                 width: 20px; 
                                 height: 20px; 
                                 border-radius: 50%; 
                                 border: 2px solid white;
                                 box-shadow: 0 0 5px rgba(0,0,0,0.5);"></div>`,
                className: 'custom-marker',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            });
        };
        
        // Agregar cada local como marcador
        locales.forEach(local => {
            if (local.latitud && local.longitud) {
                const marker = L.marker([local.latitud, local.longitud], {
                    icon: createIcon(local.tipo),
                    title: local.nombre
                })
                .addTo(map)
                .bindPopup(`
                    <div style="min-width: 200px;">
                        <h5><strong>${local.nombre}</strong></h5>
                        <p><i class="fas fa-map-marker-alt"></i> ${local.direccion}</p>
                        ${local.telefono ? `<p><i class="fas fa-phone"></i> ${local.telefono}</p>` : ''}
                        <span class="badge bg-${getBadgeColor(local.tipo)}">${local.tipo}</span>
                        <hr>
                        <button class="btn btn-sm btn-primary w-100" 
                                onclick="centrarEnLocal(${local.latitud}, ${local.longitud})">
                            <i class="fas fa-crosshairs"></i> Centrar aquí
                        </button>
                    </div>
                `);
                
                markers.push(marker);
            }
        });
        
        // Ajustar vista para ver todos los marcadores
        if (markers.length > 0) {
            const group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
    }

    function centrarEnLocal(lat, lng) {
        map.setView([lat, lng], 16);
        
        // Abrir popup del marcador más cercano
        markers.forEach(marker => {
            if (marker.getLatLng().lat === lat && marker.getLatLng().lng === lng) {
                marker.openPopup();
            }
        });
    }

    function geocodeDireccion() {
        const direccion = $('#direccion').val();
        
        if (!direccion) {
            Swal.fire('Error', 'Por favor ingresa una dirección', 'error');
            return;
        }
        
        Swal.fire({
            title: 'Buscando dirección...',
            text: 'Por favor espera',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: '{{ route("locales.geocode") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                direccion: direccion
            },
            success: function(response) {
                Swal.close();
                
                $('#latitud').val(response.lat);
                $('#longitud').val(response.lng);
                
                // Centrar mapa en la nueva ubicación
                const latLng = [parseFloat(response.lat), parseFloat(response.lng)];
                map.setView(latLng, 16);
                
                // Agregar marcador temporal
                L.marker(latLng)
                    .addTo(map)
                    .bindPopup(`<b>Ubicación encontrada</b><br>${response.direccion_completa}`)
                    .openPopup();
                
                Swal.fire('¡Éxito!', 'Dirección encontrada en el mapa', 'success');
            },
            error: function(xhr) {
                Swal.close();
                Swal.fire('Error', xhr.responseJSON?.error || 'Error al buscar la dirección', 'error');
            }
        });
    }

    function getBadgeColor(tipo) {
        switch(tipo) {
            case 'tienda': return 'primary';
            case 'restaurante': return 'danger';
            case 'oficina': return 'success';
            case 'almacen': return 'warning';
            default: return 'secondary';
        }
    }

    // Permitir hacer clic en el mapa para obtener coordenadas
    map.on('click', function(e) {
        $('#latitud').val(e.latlng.lat);
        $('#longitud').val(e.latlng.lng);
        
        L.marker(e.latlng)
            .addTo(map)
            .bindPopup(`<b>Coordenadas:</b><br>Lat: ${e.latlng.lat.toFixed(6)}<br>Lng: ${e.latlng.lng.toFixed(6)}`)
            .openPopup();
    });
</script>
@endpush