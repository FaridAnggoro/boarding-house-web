@extends('layouts.dashboard-owner')

@section('title', 'Data Penyewa Kos')

@section('content')

<!-- Begin Page Content -->
<div class="container" style="margin: 100px;">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between">
        <h3 class="text-gray-800 mb-3">Data Penyewa Kos</h3>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-reponsive">
                <table class="table table-dark table-bordered p-3">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Peran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($user as $item)
                        <tr>
                            @if ($item->role_id == 3)
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->nomor_telepon }}</td>
                            <td>
                                @foreach ($role as $item)
                                @if ($item->id == 3)
                                {{ $item->peran }}
                                @endif
                                @endforeach
                            </td>
                            @endif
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
                <a href="{{ url('transaction-data') }}" class="btn btn-danger">Kembali</a>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

@endsection