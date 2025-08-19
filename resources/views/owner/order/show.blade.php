@extends('layouts.dashboard-finder')

@section('title', 'Home')

@section('content')

<div class="container mx-auto" style="margin-top: 100px;">
    <div class="card p-3" style="width: 100%;">
        <div class="card-header">
            <h3>Transaksi Pemesanan</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-5">
                <table class="table table-striped table-hover table-bordered table-dark text-nowrap text-center">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Nama Kos</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Tanggal Mulai Sewa</th>
                            <th scope="col">Tanggal Akhir Sewa</th>
                            <th scope="col">Status Pembayaran</th>
                            <th scope="col">Status Pemesanan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order as $order)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $order->nama }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->nama_kos }}</td>
                            <td>{{ $order->harga }}</td>
                            <td>{{ $order->tanggal_mulai_sewa }}</td>
                            <td>{{ $order->tanggal_akhir_sewa }}</td>
                            <td>
                                <div class="bg-success">
                                    {{ $order->status_pembayaran}}
                                </div>
                            </td>
                            <td>
                                <div class="bg-warning text-white rounded-pill">
                                    {{ $order->status_pemesanan}}
                                </div>
                            </td>
                            <td>
                                @if ($order->status_pemesanan == 'Proses')
                                <a href="{{ url('status', $order->id) }}" onclick="return confirm('Apakah pemesanan rumah kos ini telah selesai di proses?')" class="btn btn-primary">Selesai</a>

                                @else
                                <p class="text-success">Selesai</p>

                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <form action="/transaction/{{$order->id}}" method="post">
                @csrf
                @method('PUT')
                <label for="">Ubah Status Data Pemesanan</label>
                <div class="input-group">
                    <select name="status_pemesanan" class="form-select">
                        <option value="">Pilih Status</option>
                        <option value="">Proses</option>
                        <option value="">Selesai</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Ubah Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection