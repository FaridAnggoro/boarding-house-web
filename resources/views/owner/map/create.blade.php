@extends('layouts.dashboard-owner')

@section('title', 'Tambah Data Lokasi')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Lokasi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/housing-data" class="text-muted">Data Lokasi</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Tambah Data Lokasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Akhir Content Header -->
    <!-- Awal Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Awal Card -->
                    <div class="card">
                        <!-- Awal Card Header -->
                        <div class="card-header">
                            <h3 class="card-title">Form Data Lokasi</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Akhir Card Header -->
                        <!-- Awal Card Body -->
                        <div class="card-body">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{$error}}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <form action="{{ url('location') }}" method="post">
                                @csrf
                                <div class="mapform">
                                    <div class="row">
                                        <div class="col-3">
                                            <select name="home_id" id="home_id" class="form-control">
                                                <option value="" class="text-muted">Nama Rumah Kos</option>
                                                @foreach ($home as $item)
                                                <option value="{{$item->id}}">{{$item->nama_kos}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <select name="user_id" id="user_id" class="form-control">
                                                <option value="" class="text-muted">Nama Pemilik Kos</option>
                                                @foreach ($user as $item)
                                                <option value="{{$item->id}}">{{$item->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="text" class="form-control" placeholder="lat" name="latitude" id="lat">
                                        </div>
                                        <div class="col-3">
                                            <input type="text" class="form-control" placeholder="lng" name="longitude" id="lng">
                                        </div>
                                    </div>

                                    <div id="map" style="height:400px; width: 800px;" class="my-3"></div>

                                    <script>
                                        let map;

                                        function initMap() {
                                            map = new google.maps.Map(document.getElementById("map"), {
                                                center: {
                                                    lat: -6.22284136254613,
                                                    lng: 106.90969146338963
                                                },
                                                zoom: 8,
                                                scrollwheel: true,
                                            });

                                            const jakarta = {
                                                lat: -6.22284136254613,
                                                lng: 106.90969146338963
                                            };
                                            let marker = new google.maps.Marker({
                                                position: jakarta,
                                                map: map,
                                                draggable: true
                                            });

                                            google.maps.event.addListener(marker, 'position_changed',
                                                function() {
                                                    let lat = marker.position.lat()
                                                    let lng = marker.position.lng()
                                                    $('#lat').val(lat)
                                                    $('#lng').val(lng)
                                                })

                                            google.maps.event.addListener(map, 'click',
                                                function(event) {
                                                    pos = event.latLng
                                                    marker.setPosition(pos)
                                                })
                                        }
                                    </script>
                                    <script async defer src="https://maps.googleapis.com/maps/api/js?key=&callback=initMap" type="text/javascript"></script>
                                </div>
                                <input type="submit" class="btn btn-primary">
                            </form>
                        </div>
                        <!-- Akhir Card Body -->
                    </div>
                    <!-- Akhir Card -->
                </div>
            </div>
        </div>
    </section>
    <!-- Akhir Main Content -->
</div>

@endsection