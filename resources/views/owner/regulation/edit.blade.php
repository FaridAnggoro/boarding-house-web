@extends('layouts.dashboard-owner')

@section('title', 'Ubah Data Peraturan')

@section('content')

<div class="content-wrapper">
    <!-- Awal Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Data Peraturan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/regulation-data" class="text-muted">Data Peraturan</a>
                        </li>
                        <li class="breadcrumb-item active text-warning">Ubah Data Peraturan</li>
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
                            <h3 class="card-title">Form Ubah Data Peraturan</h3>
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
                            <form action="/regulation/{{$regulation->id}}" method="post">
                                @csrf
                                @method('put')
                                <div class="mb-3">
                                    <label for="class">
                                        Nama Rumah Kos
                                    </label>
                                    <select name="home_id" id="home" class="form-control" required>
                                        <option value="{{$regulation->home->id}}">{{$regulation->home->nama}}</option>
                                        @foreach ($home as $item)
                                        <option value="{{$item->id}}">{{$item->nama_kos}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="peraturan">
                                        Peraturan
                                    </label>
                                    <input type="text" name="peraturan" class="form-control" id="peraturan" value="{{ $regulation->peraturan }}">
                                </div>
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