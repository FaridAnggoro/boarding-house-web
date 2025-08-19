@extends('layouts.dashboard-owner')

@section('title', 'Tambah Data Rumah Kos')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Rumah Kos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/housing-data" class="text-muted">Data Rumah Kos</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Tambah Data Rumah Kos</li>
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
                            <h3 class="card-title">Form Data Rumah Kos</h3>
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
                            <form action="{{ url('/housing') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label>Nama Rumah Kos</label>
                                    <input type="text" name="nama_kos" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Nama Slug</label>
                                    <input type="text" name="slug" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="user_id">
                                        Nama Pemilik Kos
                                    </label>
                                    <select name="user_id" id="user_id" class="form-control">
                                        <option value="">Select One</option>
                                        @foreach ($user as $item)
                                        <option value="{{$item->id}}">{{$item->nama}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Kabupaten/Kota</label>
                                    <input type="text" name="kabupaten_kota" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Alamat</label>
                                    <input type="text" name="alamat" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control">
                                        <option value="">Select One</option>
                                        <option value="Laki-Laki">Laki-Laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                        <option value="Campuran">Campuran</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Sampul</label>
                                    <input type="file" name="sampul" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="number" name="harga" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Jumlah Kamar</label>
                                    <input type="number" name="jumlah" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kamar Tersedia</label>
                                    <input type="number" name="tersedia" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Kamar Terisi</label>
                                    <input type="number" name="terisi" class="form-control">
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