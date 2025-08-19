@extends('layouts.main')

@section('title', 'Properti')

@section('content')

<div class="container" style="margin-top: 100px;">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/beranda" class="text-decoration-none text-white">Beranda</a></li>
            <li class="breadcrumb-item active" style="color: #ff4081;" aria-current="page">Properti {{ $home->nama_kos }}</li>
        </ol>
    </nav>
</div>

<section id="properti-photo">
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                @if ($home->galleries->count())
                <div class="gallery">
                    <div class="xzoom-container">
                        <img src="{{ Storage::url($home->galleries->first()->gambar) }}" class="xzoom img-fluid" style="width: 1100px; height: 550px;" id="xzoom-default" xoriginal="{{ Storage::url($home->galleries->first()->gambar) }}">
                    </div>
                    <div class="xzoom-thumbs">
                        @foreach ($home->galleries as $gallery)
                        <a href="{{ Storage::url($gallery->gambar) }}">
                            <img src="{{ Storage::url($gallery->gambar) }}" class="xzoom-gallery" width="180px" height="180px" xpreview="{{ Storage::url($gallery->gambar) }}">
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section id="properti-header">
    <div class="container mb-5">
        <div class="row">
            <div class="text-white mb-3">
                <h1>
                    {{ $home->nama_kos }}
                </h1>
            </div>
        </div>
        <div class="row d-flex align-items-center">
            <div class="col-1">
                <strong><small class="badge bg-danger text-white">{{ $home->kategori }}</small></strong>
            </div>
            <div class="col-4 d-flex justify-content-center">
                <div class="row">
                    <div class="col">
                        <small class="text-white">Jumlah Kamar: <span class="badge bg-success">{{ $home->jumlah }}</span></small>
                    </div>
                    <div class="col">
                        <small class="text-white">Jumlah Tersedia:
                            <span class="badge bg-warning">
                                {{ $home->tersedia }}
                            </span>
                        </small>
                    </div>
                    <div class="col">
                        <small class="text-white">Jumlah Terisi:
                            <span class="badge bg-danger">
                                {{ $home->terisi }}
                            </span>
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-5 fw-lighter text-white">
                <small>{{ $home->alamat }}</small>
            </div>
            <div class="col-2">
                <strong style="color: #ff4081; font-weight: bold;">Rp{{ $home->harga }}<small class="text-white">/bulan</small></strong>
            </div>
        </div>
        <hr style="color: #fff;">
        <div class="row d-flex align-items-center">
            <div class="col-10 text-white">
                <h3>Kos disewakan oleh {{ $home->user->nama }}</h3>
            </div>
            <div class="col-2">
                <img src="https://ui-avatars.com/api/?name={{ $home->user->nama }}" height="60px" class="rounded-circle">
            </div>
        </div>
        <hr style="color: #fff;">
    </div>
</section>

<section id="properti-kamar-tidur">
    <div class="container mb-3">
        <div class="row">
            <div class="mb-3 text-white">
                <h3>Fasilitas Kamar Tidur</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-2 col-md-8">
                @foreach ($home->bedrooms as $item)
                <ul class="list-unstyled list-inline text-secondary">
                    <li class="list-inline-item fs-6">{{ $item->fasilitas_kamartidur }}</li>
                    <!-- <li class="list-inline-item fs-6 pb-3">{{ $item->fasilitas_kamartidur_2 }}</li>
                    <li class="list-inline-item fs-6 pb-3">{{ $item->fasilitas_kamartidur_3 }}</li>
                    <li class="list-inline-item fs-6 pb-3">{{ $item->fasilitas_kamartidur_4 }}</li>
                    <li class="list-inline-item fs-6 pb-3">{{ $item->fasilitas_kamartidur_5 }}</li> -->
                </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="properti-kamar-mandi">
    <div class="container mb-3">
        <div class="row">
            <div class="mb-3 text-white">
                <h3>Fasilitas Kamar Mandi</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-5 col-md-8">
                @foreach ($home->bathrooms as $item)
                <ul class="list-unstyled list-inline text-secondary">
                    <li class="list-inline-item fs-6 pb-3">{{ $item->fasilitas_kamarmandi }}</li>
                </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- <section id="properti-umum">
    <div class="container mb-3">
        <div class="row">
            <div class="mb-3 text-white">
                <h3>Fasilitas Umum</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-5 col-md-8">
                <ul class="list-unstyled list-inline text-secondary">
                    <li class="list-inline-item mb-3">
                        Tes
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section> -->

<section id="properti-lokasi">
    <div class="container mb-3">
        <div class="row">
            <div class="text-white mb-3">
                <h3>Lokasi</h3>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-12">
                <!-- <div id="map"></div> -->
                <iframe src="https://www.google.com/maps/d/embed?mid=1QPwXCrOs4HfXUf9lf1x--tHmjjbWljg&hl=id&ehbc=2E312F" width="1040" height="480"></iframe>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-10 col-md-7 text-white mb-3">
                <h5>Deskripsi {{ $home->nama_kos }}</h5>
                <p class="text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius temporibus obcaecati optio illum impedit beatae eligendi vitae cum provident nemo, aperiam a quidem qui architecto nihil commodi quo expedita, quia eaque voluptates? Laboriosam, totam? Ut, illo aperiam tempore, magni assumenda reprehenderit dolores rerum vero ex deserunt iure, fugit eligendi dicta sapiente harum qui est officiis atque? Autem sequi nihil facere harum sint, quasi libero fugiat architecto aperiam numquam alias beatae id iusto minus, perferendis blanditiis, vel laudantium! Laudantium, fuga obcaecati.</p>
            </div> -->
            <div class="col-10 col-md-5 text-white">
                <h5>Kampus Terdekat</h5>
                <ul class="list-unstyled list-inline">
                    <li class="list-inline text-secondary">Fakultas Teknologi Industri Dan Informatika UHAMKA</li>
                </ul>
                <a href="https://www.google.com/maps/d/u/0/edit?mid=1QPwXCrOs4HfXUf9lf1x--tHmjjbWljg&usp=sharing" class="btn btn-info text-white">Lihat Lokasi</a>
                <!-- @if ($home->user_id == 2)
                <a href="/map-1" class="btn btn-info text-white">Lihat Lokasi</a>
                @elseif ($home->user_id == 3)
                <a href="/map-2" class="btn btn-info text-white">Lihat Lokasi</a>
                @elseif ($home->user_id == 4)
                <a href="/map-3" class="btn btn-info text-white">Lihat Lokasi</a>
                @elseif ($home->user_id == 5)
                <a href="/map-4" class="btn btn-info text-white">Lihat Lokasi</a>
                @else
                <a href="/map-5" class="btn btn-info text-white">Lihat Lokasi</a>
                @endif -->
            </div>
        </div>
    </div>
</section>

<section id="properti-peraturan">
    <div class="container mb-3">
        <div class="row">
            <div class="mb-3 text-white">
                <h3>Peraturan Kamar </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-5 col-md-8">
                @foreach ($home->regulations as $item)
                <ul class="text-secondary">
                    <li class="fs-6 pb-3">{{ $item->peraturan }}</li>
                </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="properti-button">
    <div class="container">
        <div class="row">
            @if (Auth::guest())
            <a class="btn text-white" style="background-color: #ff4081" ; href="{{ route('login') }}" role="button">Daftar atau Masuk sebagai pencari kos</a>
            @elseif (Auth::user()->role_id == 3) {
            <!-- Button trigger modal -->
            <button type="button" class="btn d-block w-100 text-white mt-3 py-2" style="background-color: #ff4081;" data-bs-toggle="modal" data-bs-target="#exampleModal">Ajukan Pemesanan</button>
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Form Pemesanan {{ $home->nama_kos }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('checkout_process', $home->id) }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="lama_waktu_sewa">
                                        Lama Waktu Sewa
                                    </label>
                                    <select class="form-select" name="lama_waktu_sewa">
                                        <option value="1" selected>Per Bulan</option>
                                        <option value="2">3 Bulan</option>
                                        <option value="3">6 bUlan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_mulai_sewa">
                                        Tanggal Mulai sewa
                                    </label>
                                    <input type="date" name="tanggal_mulai_sewa" class="form-control" id="tanggal_mulai_sewa">
                                </div>
                                <div class="mb-3">
                                    <label for="metode_pembayaran">
                                        Metode Pembayaran
                                    </label>
                                    <select class="form-select" name="metode_pembayaran">
                                        <option value="1">Transfer Bank</option>
                                        <option value="2">Tunai</option>
                                    </select>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success">Tambahkan Pesanan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            }
            @endif
        </div>
</section>

@endsection