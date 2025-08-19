@extends('layouts.dashboard-finder')

@section('title', 'Pengajuan Pemesanan')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pengajuan Pemesanan</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/finder" class="text-muted">Dashboard Pencari Kos</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Data Pengajuan Pemesanan</li>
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
                        <h3 class="card-title">Tabel Data Pengajuan Pemesanan</h3>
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
                                        <th>Nama Penyewa</th>
                                        <th>Email</th>
                                        <th>Nama Kos</th>
                                        <th>Tanggal Mulai Sewa</th>
                                        <th>Tanggal Akhir Sewa</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- Diketahui totalharga = 0 -->
                                    <?php $totalharga = 0; ?>

                                    @foreach ($order as $booking)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $booking->nama }}</td>
                                        <td>{{ $booking->email }}</td>
                                        <td>{{ $booking->nama_kos }}</td>
                                        <td>{{ $booking->tanggal_mulai_sewa }}</td>
                                        <td>{{ $booking->tanggal_akhir_sewa }}</td>
                                        <td class="d-flex border-0">
                                            <a href="{{ url('cash_order') }}" class="btn btn-warning text-white me-2" style="width: 120px; height: 40px;"><i class="bi bi-cash me-1"></i>Tunai</a>
                                            <a href="#" class="btn btn-info" style="width: 120px; height: 40px;"><i class="bi bi-credit-card-fill me-1"></i>Transfer</a>
                                        </td>
                                        <td>{{ $booking->harga }}</td>
                                    </tr>

                                    <!-- menampilkan total harga -->
                                    <?php $totalharga = $totalharga + $booking->harga ?>

                                    @endforeach
                                    <tr>
                                        <td colspan="7" class="fw-bold">Total Harga:</td>
                                        <td colspan="1" class="fw-bold">Rp{{ $totalharga }}</td>
                                    </tr>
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