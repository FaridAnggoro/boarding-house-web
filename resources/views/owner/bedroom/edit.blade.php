@extends('layouts.dashboard-owner')

@section('title', 'Ubah Data Fasilitas Kamar Tidur')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Data Fasilitas Kamar Tidur</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/housing-data" class="text-muted">Data Fasilitas Kamar Tidur</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Ubah Data Fasilitas Kamar Tidur</li>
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
                            <h3 class="card-title">Form Ubah Data Fasilitas Kamar Tidur</h3>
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
                            <form action="/bedroom/{{$bedroom->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="mb-3">
                                    <label for="class">
                                        Nama Rumah Kos
                                    </label>
                                    <select name="home_id" id="home_id" class="form-control" required>
                                        <option value="{{$bedroom->home->id}}">{{$bedroom->home->nama_kos}}</option>
                                        @foreach ($home as $item)
                                        <option value="{{$item->id}}">{{$item->nama_kos}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="fasilitas_kamartidur">
                                        Fasilitas Kamar Tidur
                                    </label>
                                    <input type="text" name="fasilitas_kamartidur" class="form-control" id="fasilitas_kamartidur" value="{{ $bedroom->fasilitas_kamartidur }}">
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="fasilitas_kamartidur_2">
                                        Fasilitas Kamar Tidur 2
                                    </label>
                                    <input type="text" name="fasilitas_kamartidur_2" class="form-control" id="fasilitas_kamartidur_2" value="{{ $bedroom->fasilitas_kamartidur_2 }}">
                                </div>
                                <div class="mb-3">
                                    <label for="fasilitas_kamartidur_3">
                                        Fasilitas Kamar Tidur 3
                                    </label>
                                    <input type="text" name="fasilitas_kamartidur_3" class="form-control" id="fasilitas_kamartidur_3" value="{{ $bedroom->fasilitas_kamartidur_3 }}">
                                </div>
                                <div class="mb-3">
                                    <label for="fasilitas_kamartidur_4">
                                        Fasilitas Kamar Tidur 4
                                    </label>
                                    <input type="text" name="fasilitas_kamartidur_4" class="form-control" id="fasilitas_kamartidur_4" value="{{ $bedroom->fasilitas_kamartidur_4 }}">
                                </div>
                                <div class="mb-3">
                                    <label for="fasilitas_kamartidur_5">
                                        Fasilitas Kamar Tidur 5
                                    </label>
                                    <input type="text" name="fasilitas_kamartidur_5" class="form-control" id="fasilitas_kamartidur_5" value="{{ $bedroom->fasilitas_kamartidur_5 }}">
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