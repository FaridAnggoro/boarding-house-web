@extends('layouts.dashboard-admin')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Artikel</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/news-data" class="text-muted">Data Artikel</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Edit Data Artikel</li>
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
                            <h3 class="card-title">Edit Artikel</h3>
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
                            <form action="/news/{{$newspaper->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="mb-3">
                                    <label for="tanggal">
                                        Tanggal
                                    </label>
                                    <input type="date" name="tanggal" class="form-control" id="tanggal" value="{{ $newspaper->tanggal }}">
                                </div>
                                <div class="mb-3">
                                    <label for="judul">
                                        Judul
                                    </label>
                                    <input type="text" name="judul" class="form-control" id="judul" value="{{ $newspaper->judul }}">
                                </div>
                                <div class="mb-3">
                                    <label for="deskripsi">
                                        Deskripsi
                                    </label>
                                    <input type="text" name="deskripsi" class="form-control" id="deskripsi" value="{{ $newspaper->deskripsi }}">
                                </div>
                                <div class="mb-3">
                                    <label for="gambar">
                                        Gambar
                                    </label>
                                    <input type="file" name="gambar" class="form-control" id="gambar">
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