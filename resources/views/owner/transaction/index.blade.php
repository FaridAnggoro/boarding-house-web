@extends('layouts.dashboard-owner')

@section('title', 'Data Transaksi')

@section('content')

<!-- Begin Page Content -->
<div class="container" style="margin: 100px;">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between">
        <h3 class="text-gray-800 mb-3">Data Transaksi Penyewa Kos</h3>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-reponsive">
                <table class="table table-dark table-bordered p-3">
                    <thead>
                        <tr>
                            <th>Nama Penyewa</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>KTP</th>
                            <th>Tanggal Mulai Sewa</th>
                            <th>Tanggal Akhir Sewa</th>
                            <th>Total Transaksi</th>
                            <th>Bukti Bayar</th>
                            <th>Status Transaksi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $item)
                        <tr>
                            <td>{{ $item->transaction->user->nama }}</td>
                            <td>{{ $item->transaction->user->email }}</td>
                            <td>{{ $item->transaction->user->nomor_telepon }}</td>
                            <td>
                                <img src="{{ url('storage/photo-user/'.$item->transaction->user->upload_ktp) }}" alt="" width="100px" height="100px">
                            </td>
                            <td>{{ $item->transaction->tanggal_mulai_sewa }}</td>
                            <td>{{ $item->transaction->tanggal_akhir_sewa }}</td>
                            <td>{{ $item->transaction->total_transaksi }}</td>
                            <td>
                                @foreach ($item->transaction->details as $detail)
                                <img src="{{ url('storage/'.$detail->upload_bukti) }}" alt="" width="100px" height="100px">
                                @endforeach
                            </td>
                            <td>{{ $item->transaction->status_transaksi }}</td>
                            <td>
                                <a href="{{ url('transaction-edit', $item->transaction->id) }}" class="btn btn-info">
                                    <i class="fa fa-pencil-alt"></i>
                                </a>
                                <form action="{{ url('transaction-destroy', $item->transaction->id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

@endsection