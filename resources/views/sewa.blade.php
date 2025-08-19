@extends('layouts.main')

@section('title', 'Sewa')

@section('content')

<section class="text-white">
    <div class="container">
        <div class="row">
            <div class="col-6">
                <strong>Informasi Kos</strong>
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Pemesanan</th>
                            <th scope="col">Tanggal Pemesanan</th>
                            <th scope="col">Kos Pesanan</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Rekening Pembayaran</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($booking as $order)
                        <tr>
                            <th>{{$loop->iteration}}</th>
                            <td>No Name</td>
                            <td>{{ $order->tanggal_pemesanan }</td>
                            <td>{{ $order->home->nama }</td>
                            <td>{{ $order->home->harga }</td>
                            <td>{{ $order->tanggal_pemesanan }</td>
                            <td>Mandiri</td>
                            <td>Mandiri</td>
                            <td>
                                <a class="btn btn-info" href="housing-detail/{{$item->slug}}">Detail</a>
                                <a class="btn btn-warning" href="housing-edit/{{$item->id}}">Edit</a>
                                <a class="btn btn-danger delete" data-id="{{$item->id}}" data-nama="{{$item->nama}}" href="#">Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Data belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection