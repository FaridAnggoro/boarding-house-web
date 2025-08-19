@extends('layouts.dashboard-owner')

@section('title', 'Ubah Data Fasilitas Kamar Tidur')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Data Rumah Kos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/housing-data" class="text-muted">Data Rumah Kos</a>
                        </li>
                        <li class="breadcrumb-item active text-warning"> Ubah Data Rumah Kos</li>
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
                            <h3 class="card-title">Form Ubah Data Rumah Kos</h3>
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
                            <form action="/housing/{{ $item->id }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="mb-3">
                                    <label>Nama Rumah Kos</label>
                                    <input type="text" name="nama_kos" value="{{ $item->nama_kos }}" class="form-control" disabled>
                                </div>
                                <div class="mb-3">
                                    <label>Rumah Slug</label>
                                    <input type="text" name="slug" value="{{ $item->slug }}" class="form-control" disabled>
                                </div>
                                <div class="mb-3">
                                    <label>Kabupaten/Kota</label>
                                    <input type="text" name="kabupaten_kota" value="{{ $item->kabupaten_kota }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Alamat</label>
                                    <input type="text" name="alamat" value="{{ $item->alamat }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control">
                                        <option value="{{ $item->kategori }}">{{ $item->kategori }}</option>
                                        @if ($item->kategori == 'Laki-Laki')
                                        <option value="Perempuan">Perempuan</option>
                                        @elseif ($item->kategori == 'Perempuan')
                                        <option value="Laki-Laki">Laki-Laki</option>
                                        @else
                                        <option value="Campuran">Campuran</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Sampul</label>
                                    <input type="file" name="sampul" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="text" name="harga" value="{{ $item->harga }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Jumlah Kamar</label>
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kamar Tersedia</label>
                                    <input type="number" name="tersedia" value="{{ $item->tersedia }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kamar Terisi</label>
                                    <input type="number" name="terisi" value="{{ $item->terisi }}" class="form-control">
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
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