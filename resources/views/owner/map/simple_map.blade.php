@extends('layouts.dashboard-owner')

@section('title', 'MAP')

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    #map {
        height: 400px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="margin-top: 100px;">
                <div class="card-header text-center">
                    Peta Lokasi
                </div>
                <div class="card-body">
                    <div id="map"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card" style="margin-top: 100px;">
                <div class="card-header text-center">
                    Titik Koordinat
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">Koordinat</label>
                        <input type="text" class="form-control" name="coordinate" id="coordinate">
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @push('javascript')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // const map = L.map('map').setView([-6.224695694245684, 106.90524949294104], 13);

        var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        });

        var Stadia_Dark = L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.{ext}', {
            minZoom: 0,
            maxZoom: 20,
            attribution: '&copy; <a href="https://www.stadiamaps.com/" target="_blank">Stadia Maps</a> &copy; <a href="https://openmaptiles.org/" target="_blank">OpenMapTiles</a> &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            ext: 'png'
        });

        var Esri_WorldStreetMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
        });

        const kos = L.layerGroup();
        const kampus = L.layerGroup();

        var map = L.map('map', {
            center: [-6.224695694245684, 106.90524949294104],
            zoom: 12,
            layers: [osm, kos, kampus]
        })

        // var iconMarker = L.icon({
        //     iconUrl: '{{ asset("img/marker1.png") }}',
        //     iconSize: [50, 50],
        // });

        var marker1 = L.marker([-6.3038451217660505, 106.86914298842579])
            .bindPopup('Kos Panorama')
            .addTo(kos);
        var marker2 = L.marker([-6.306356708226752, 106.87097118311674])
            .bindPopup('Kos H Eko')
            .addTo(kos);
        var marker3 = L.marker([-6.305549163258035, 106.86822285323547])
            .bindPopup('Kos Ibu Anis')
            .addTo(kos);
        var marker4 = L.marker([-6.307517778888904, 106.87026975553253])
            .bindPopup('Kos Kaka')
            .addTo(kos);
        var marker5 = L.marker([-6.306836403888026, 106.8736416783998])
            .bindPopup('Fakultas Teknologi Industri Dan Informatika UHAMKA JAKARTA TIMUR')
            .addTo(kampus);

        var baseMaps = {
            'Open Streat Map': osm,
            'Esri World': Esri_WorldStreetMap,
            'Stadia Dark': Stadia_Dark,
        }

        var overlayers = {
            'Kos': kos,
            'Kampus': kampus
        }

        var cities = L.layerGroup([marker1, marker2, marker3, marker4, marker5]);

        L.control.layers(baseMaps, overlayers).addTo(map)

        function onMapClick(e) {
            var coords = document.querySelector("[name=coordinate]")
            var lat = e.latlng.lat
            var lng = e.latlng.lng

            if (!marker) {
                marker = L.marker(e.latlng).addTo(map)
            } else {
                marker.setLatLng(e.latlng)
            }
            coords.value = lat + "," + lng
        }
        map.on('click', onMapClick)
    </script>

    @endpush