@extends('layouts.dashboard-owner')

@section('title', 'Tambah Data Fasilitas Kamar Mandi')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Fasilitas Kamar Mandi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/bathroom-data" class="text-muted">Data Fasilitas Kamar Mandi</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Tambah Data Fasilitas Kamar Mandi</li>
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
                            <h3 class="card-title">Form Tambah Data Fasilitas Kamar Mandi</h3>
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
                            <form action="{{ url('bathroom') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="home_id">
                                        Rumah Kos
                                    </label>
                                    <select name="home_id" id="home_id" class="form-control">
                                        <option value="">Select One</option>
                                        @foreach ($home as $item)
                                        <option value="{{$item->id}}">{{$item->nama_kos}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="fasilitas_kamarmandi">
                                        Fasilitas Kamar Mandi
                                    </label>
                                    <input type="text" name="fasilitas_kamarmandi" class="form-control" id="fasilitas_kamarmandi">
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="user_id">
                                        Nama Pemilik Kos
                                    </label>
                                    <select name="user_id" id="user_id" class="form-control">
                                        <option value="">Select One</option>
                                        @foreach ($user as $item)
                                        <option value="{{$item->id}}">{{$item->nama}}</option>
                                        @endforeach
                                    </select>
                                </div> -->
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