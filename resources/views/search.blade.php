@extends('layouts.main')

@section('title', 'Search')

@section('content')

<form action="/list" method="get">
    <div class="row justify-content-center">
        <div class="col-6">
            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Cari Nama Kos.." name="search">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </div>
    </div>
</form>

<hr class="bg-light">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#jakartautara" type="button" role="tab" aria-controls="home" aria-selected="true">Jakarta Utara</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#jakartatimur" type="button" role="tab" aria-controls="profile" aria-selected="false">Jakarta Timur</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#jakartaselatan" type="button" role="tab" aria-controls="contact" aria-selected="false">Jakarta Selatan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#jakartabarat" type="button" role="tab" aria-controls="contact" aria-selected="false">Jakarta Barat</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="jakartautara" role="tabpanel" aria-labelledby="home-tab">
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Area</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Kelapa Gading</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Cilincing</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Koja</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Pademangan</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Penjaringan</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Tanjung Priok</a>
                        </div>
                    </div>
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Sekitar Kampus</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Bunda Mulia</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas 17 Agustus 1945 Jakarta</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Politeknik Astra</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Institut Bisnis Dan Informatika Kwik Kian Gie</a>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="jakartatimur" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Area</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Pasar Rebo</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Kramat Jati</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Ciracas</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Cipayung</a>
                        </div>
                    </div>
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Sekitar Kampus</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Muhammadiyah Dr Uhamka</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Akademi Farmasi Mahadhika</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Indraprasta</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Akademi Keperawatan Pasar Rebo</a>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="jakartaselatan" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Area</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Kebayoran Baru</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Kebayoran Lama</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Pasar Minggu</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Tebet</a>
                        </div>
                    </div>
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Sekitar Kampus</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Trilogi</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Sahid</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Al Azhar</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Budi Luhur</a>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="jakartabarat" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Area</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button"> Kebon Jeruk</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Kalideres</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Palmerah</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button"> Cengkareng</a>
                        </div>
                    </div>
                    <div class="text-white mt-3">
                        <h5>Cari Kos Di Sekitar Kampus</h5>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Trisakti</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Esa Unggul</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Mpu Tantular</a>
                            <a class="btn btn-outline-secondary me-3" href="#" role="button">Universitas Mercu Buana</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection