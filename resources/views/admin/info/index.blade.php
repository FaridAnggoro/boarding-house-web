@extends('layouts.dashboard-admin')

@section('title', 'Data Informasi')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Informasi</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/admin" class="text-muted">Dashboard Admin</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Data Informasi</li>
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
                        <h3 class="card-title">Data Informasi</h3>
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
                            <a href="/info-add" role="button" class="btn btn-info">Tambah Data</a>
                        </div>

                        <!-- Menampilkan Flash Message -->
                        @if (Session::has('status'))
                        <div class="alert alert-success" role="alert">
                            {{ Session::get('message') }}
                        </div>
                        @endif
                        <!-- Awal Tabel -->
                        <table class="table table-dark table-striped table-hover table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>Title</th>
                                    <th>Keterangan</th>
                                    <th>Gambar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($informations as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="d-flex border-0">
                                        <a href="/info-edit/{{$item->id}}" class="btn btn-warning text-white pt-2 me-2" style="width: 110px; height: 44px;">
                                            Ubah Data
                                        </a>
                                        <form action="/info-destroy/{{$item->id}}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger" style="width: 110px; height: 44px;">
                                                Hapus Data
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        <img src="{{ Storage::url($item->gambar) }}" alt="" width="50px" height="50px" class="img-thumbnail" />
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Data belum tersedia
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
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