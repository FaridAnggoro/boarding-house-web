@extends('layouts.dashboard-finder')

@section('title', 'Riwayat Pemesanan')

@section('content')

<!-- Start Content -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Riwayat Pesanan {{ auth()->user()->nama }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                        <li class="breadcrumb-item active">Riwayat Pesanan</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    @foreach ($transaction as $item)
                    <div class="invoice p-3 mb-3">
                        <div class="row">
                            <div class="col-12">
                                <h4>
                                    <i class="fas fa-globe"></i> Cozy Home
                                </h4>
                            </div>
                        </div>
                        <div class="row invoice-info">
                            <div class="col-sm-4 invoice-col">
                                Pemilik Kos
                                <address>
                                    <strong>
                                        {{ $item->home->user->nama }}
                                    </strong><br>
                                    Phone: {{ $item->home->user->nomor_telepon }}<br>
                                    Email: {{ $item->home->user->email }}
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                Penyewa Kos
                                <address>
                                    <strong>{{ $item->user->nama }}</strong><br>
                                    Phone: {{ $item->user->nomor_telepon }}<br>
                                    Email: {{ $item->user->email }}
                                </address>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-dark table-striped">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Nama Rumah Kos</th>
                                            <th>Nama Penyewa</th>
                                            <th>Tanggal Mulai Sewa</th>
                                            <th>Tanggal Akhir Sewa</th>
                                            <th>Total Transaksi</th>
                                            <th>Status Transaksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->home->nama_kos }}</td>
                                            <td>
                                                @foreach ($item->details as $detail)
                                                <ul>
                                                    <li class="list-unstyled">{{ $detail->nama }}</li>
                                                </ul>
                                                @endforeach
                                            </td>
                                            <td>{{ $item->tanggal_mulai_sewa }}</td>
                                            <td>{{ $item->tanggal_mulai_sewa }}</td>
                                            <td>Rp {{ $item->total_transaksi }}</td>
                                            <td>{{ $item->status_transaksi }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
</div>


<!-- Begin Page Content -->
<!-- <div class="container" style="margin: 100px;"> -->

<!-- Page Heading -->
<!-- <div class="d-sm-flex align-items-center justify-content-between">
        <h3 class="text-gray-800 mb-3">
            Riwayat Pemesanan {{ auth()->user()->nama }}
        </h3>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-bordered p-3">
                    @forelse ($transaction as $item)
                    <tr>
                        <th>ID</th>
                        <td>{{ $item->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Rumah Kos</th>
                        <td>{{ $item->home->nama_kos }}</td>
                    </tr>
                    <tr>
                        <th>Nama Pengguna</th>
                        <td>{{ $item->user->nama }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai Sewa</th>
                        <td>{{ $item->tanggal_mulai_sewa }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Akhir Sewa</th>
                        <td>{{ $item->tanggal_akhir_sewa }}</td>
                    </tr>
                    <tr>
                        <th>Total Transaksi</th>
                        <td>Rp {{ $item->total_transaksi }}</td>
                    </tr>
                    <tr>
                        <th>Status Transaksi</th>
                        <td>{{ $item->status_transaksi }}</td>
                    </tr>
                    <tr>
                        <th>Data Penyewa</th>
                        <td>
                            <table class="table table-dark table-bordered">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Nomor Telepon</th>
                                </tr>
                                @foreach ($item->details as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->nama }}</td>
                                    <td>{{ $detail->email }}</td>
                                    <td>{{ $detail->nomor_telepon }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>
                    @empty
                    <td colspan="11" class="text-center">Data Pesanan Kosong</td>
                    @endforelse
                </table>
            </div>
        </div>
    </div> -->

<!-- </div> -->
<!-- /.container-fluid -->

@endsection