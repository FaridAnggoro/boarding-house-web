@extends('layouts.dashboard-owner')

@section('title', 'Data Lokasi')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Lokasi</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/owner" class="text-muted">Dashboard Pemilik Kos</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Data Lokasi</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- Akhir Content Header -->

    <!-- Awal Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                <!-- Awal Card -->
                <div class="card">
                    <!-- Awal Card Header -->
                    <div class="card-header">
                        <h3 class="card-title">Tabel Data Lokasi</h3>
                        <div class="card-tools">
                            <div class="input-group input-group-sm" style="width: 150px;">
                                <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Card Header -->
                    <!-- Awal Card Body -->
                    <div class="card-body">
                        <div class="mb-3">
                            <a href="/location-add" role="button" class="btn btn-info">Tambah Data</a>
                        </div>
                        <!-- Awal Flash Message -->
                        @if (session('message'))
                        <div class="alert alert-success" role="alert">
                            {{ session('message') }}
                        </div>
                        @endif
                        <!-- Akhir Flash Message -->
                        <!-- Awal Tabel -->
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Nama Rumah Kos</th>
                                        <th>latitude</th>
                                        <th>longitude</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($location as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td class="d-flex border-0">
                                            <a href="/location-edit/{{$item->id}}" class="btn btn-warning text-white pt-2 me-2" style="width: 110px; height: 44px;">
                                                Ubah Data
                                            </a>
                                            <form action="/location-destroy/{{$item->id}}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger" style="width: 110px; height: 44px;">
                                                    Hapus Data
                                                </button>
                                            </form>
                                        </td>
                                        <td>{{$item->home->nama_kos}}</td>
                                        <td>{{$item->latitude}}</td>
                                        <td>{{$item->longitude}}</td>
                                    </tr>
                                    @empty
                                    <td colspan="5" class="text-center">Data belum tersedia</td>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Akhir Tabel -->
                    </div>
                    <!-- Akhir Card Body -->
                </div>
                <!-- Akhir Card -->
            </div>
        </div>
    </section>
    <!-- Akhir Main Content -->
</div>

@endsection