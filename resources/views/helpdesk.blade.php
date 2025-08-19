@extends('layouts.main')

@section('title', 'Pusat Bantuan')

@section('content')

<section id="pusat-bantuan">
    <div class="container">
        <div class="row">
            <div class="col">
                <h1 class="text-white">Halo, butuh bantuan apa saat ini?</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-5">
                <div class="mt-3">
                    <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Apa yang ingin dicari?">
                </div>
            </div>
            <div class="col-5 mt-3">
                <a href="" type="submit" class="btn btn-success">Cari</a>
            </div>
        </div>
    </div>
</section>

<section id="bantuan-kategori">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="text-white">Telusuri pusat bantuan berdasarkan peran akun yang digunakan</p>
            </div>
        </div>
        <div class="row">
            <div class="col-6 bantuan-pencari">
                <a href="">
                    <img src="img/pencari.jpg" alt="pencari-kos" width="500">
                    <h3 class="mt-3 text-white ">Pencari Kos</h3>
                </a>
            </div>
            <div class="col-6 bantuan-pemilik">
                <a href="">
                    <img src="img/pemilik.jpg" alt="pemilik-kos" width="500" height="350">
                    <h3 class="mt-3 text-white ">Pemilik Kos</h3>
                </a>
            </div>
        </div>
        <hr style="color: #fff;">
    </div>
</section>

<section id="bantuan-content">
    <div class="container">
        <div class="row">
            <div class="col text-white mb-3">
                <h3>Kendala Yang Sering Terjadi</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-4 info-bantuan">
                <a href="">Produk dan Fitur untuk Penyewa</a>
                <a href="">
                    <h3 class="text-white">Mengapa Percakapan saya dengan pemilik kos di chat hilang?</h3>
                </a>
                <a href="">Selengkapnya</a>
            </div>
            <div class="col-4 info-bantuan">
                <a href="">Kebijakan Cozy Home</a>
                <a href="">
                    <h3 class="text-white">Kebijakan Privasi Cozy Home</h3>
                </a>
                <a href="">Selengkapnya</a>
            </div>
            <div class="col-4 info-bantuan">
                <a href="">Akun Penyewa</a>
                <a href="">
                    <h3 class="text-white">Saya lupa password akun penyewa, apa yang harus saya lakukan?</h3>
                </a>
                <a href="">Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

@endsection