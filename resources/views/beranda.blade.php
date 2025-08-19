@extends('layouts.main')

@section('title', 'Beranda')

@section('content')

<!-- Awal Hero -->
<section id="hero" style="margin-top: 80px;">
    <div class="container mb-5">
        <div class="row">
            <div class="col-6 my-auto">
                <h1 class="text-white text-center">Temukan Kos yang Sesuai dengan Keinginanmu</h1>
            </div>
            <div class="col-6">
                <img src="../img/pattern1.png" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</section>
<!-- Akhir Hero -->

<!-- Awal Cari Kos -->
<section id="cari-kos">
    <div class="container mb-5">
        <div class="row">
            <div class="text-white text-center mb-3">
                <h1>Silahkan Cari Kos Pilihan Anda</h1>
            </div>
            @foreach ($homes as $beranda)
            <div class="col-4 mb-3">
                <a href="/detail-properti/{{$beranda->slug}}" class="text-decoration-none">
                    <div class="card" style="width: 18rem; background-color: #383c44;">
                        <img src="{{ Storage::url($beranda->sampul) }}" class="img-fluid h-25">
                        <div class="card-body">
                            <h5 class="card-title d-inline text-white">{{ $beranda->nama_kos }}</h5>
                            <a href=""><i class="bi bi-heart-fill text-white float-end"></i></a>
                            <span class="d-block text-muted mt-2 mb-2">{{ $beranda->kabupaten_kota }}</span>
                            <p class="fw-light text-white"><span class="fw-bold" style="color: #ff4081;">{{ $beranda->harga }}</span> / Bulan</p>
                            <span class="text-white d-block text-center p-2 w-50 h-50" style="background-color: #ff4081;">{{ $beranda->kategori }}</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
            <div>
                <a href="{{ url('list-kos') }}" class="btn col-6 py-3 px-2 d-block mx-auto text-white" type="button" style="background-color: #ff4081;">Lihat Semua Kos</a>
            </div>
        </div>
    </div>
</section>
<!-- Akhir Cari Kos -->

<!-- Awal Informasi -->
<section id="informasi">
    <div class="container mb-5">
        <div class="text-center text-muted">
            <span><i class="bi bi-info-circle-fill"></i> Informasi</span>
        </div>
        <div class="text-white text-center mb-3">
            <h1>Cara Pemesanan Kos</h1>
        </div>
        <div class="row">
            @foreach ($informations as $informasi)
            <div class="col-3">
                <div class="card shadow-sm border-0 p-2" style="width: 16rem; background-color: #383c44;">
                    <center>
                        <img src="{{ Storage::url($informasi->gambar) }}" alt="" class="img-fluid" width="100px" height="100px">
                    </center>
                    <div class="card-body text-center text-white">
                        <h5 class="card-title fw-bold">{{ $informasi->title }}</h5>
                        <p class="card-text text-muted">{{ $informasi->keterangan }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Akhir Informasi -->

<!-- Awal Kontak -->
<!-- <section id="kontak">
    <div class="container mb-5">
        <div class="text-center text-muted">
            <span>Kontak Kami</span>
        </div>
        <div class="text-white text-center mb-3">
            <h1>Cozy Home</h1>
        </div>
        <form action="" method="post">
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="nama" class="form-label text-white">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama">
                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <label for="email" class="form-label text-white">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="subjek" class="form-label text-white">Subjek</label>
                <input type="text" class="form-control" id="subjek" name="subjek">
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label text-white">Isi Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="3"></textarea>
            </div>
            <button type="submit" class="btn p-3 d-grid gap-2 col-6 mx-auto text-white" style="background-color: #ff4081;">Kirim Pesan</button>
        </form>
    </div>
</section> -->
<!-- Akhir Kontak -->

<!-- Awal Berita -->
<section id="berita">
    <div class="container mb-5">
        <div class="row">
            <div class="text-white text-center mb-3">
                <h1>Artikel Terbaru</h1>
            </div>
            <div class="col-12 d-flex">
                @foreach ($newspapers as $artikel)
                <a href="/berita-detail/{{ $artikel->slug }}" class="text-decoration-none text-white">
                    <div class="card-berita me-3" style="width: 18rem;">
                        <img src="{{ Storage::url($artikel->gambar) }}" class="card-img-top">
                        <div class="card-body">
                            <span class="fw-light">{{ $artikel->tanggal }}</span>
                            <h5 class="card-title">{{ $artikel->judul }}</h5>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- Akhir Berita -->

@endsection