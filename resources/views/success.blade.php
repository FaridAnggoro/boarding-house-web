@extends('layouts.main')

@section('title', 'Success')

@section('content')

<div class="container">
    <div class="row mt-5">
        <img src="../../img/success.png" class="img-fluid" style="width: 500px; display: block;
    margin-left: auto; margin-right: auto;" alt="">
    </div>
    <div class="row">
        <div class="col">
            <h5 class="text-white fw-bold text-center">Transaksi Berhasil!</h5>
            <p class="text-center text-muted">Pembayaran anda telah berhasil dan kosan anda berstatus aktif. <br> Untuk selanjutnya dapat menghubungi pemilik kos atau langsung datang ke tempat lokasi kos</p>
            <div>
                <a href="/beranda" class="btn d-block mx-auto w-50 py-2" style="background-color: #ff4081; color: #fff;">Beranda</a>
            </div>
        </div>
    </div>
</div>


@endsection