@extends('layouts.dashboard-admin')

@section('title', 'Data Pengguna')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pengguna</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/admin" class="text-muted">Dashboard Admin</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Data Pengguna</li>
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
                        <h3 class="card-title">Data Pengguna</h3>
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
                        <!-- Awal Tabel -->
                        <table class="table table-dark table-striped table-hover table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Peran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($user as $users)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $users->nama }}</td>
                                    <td>{{ $users->email }}</td>
                                    <td>
                                        @if ($users->role_id == '3')
                                        <label for="" class="badge btn-success">
                                            Pencari Kos
                                        </label>
                                        @elseif ($users->role_id == '2')
                                        <label for="" class="badge btn-primary">
                                            Pemilik Kos
                                        </label>
                                        @else
                                        <label for="" class="badge btn-danger">
                                            Admin
                                        </label>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Data Pencari Kos belum tersedia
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