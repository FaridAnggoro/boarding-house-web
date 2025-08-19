@extends('layouts.main')

@section('title', 'Home')

@section('content')

<form action="" method="get" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-6">
            <div class="input-group mb-5">
                <input type="text" class="form-control" placeholder="Cari Nama Kos.." name="search">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </div>
    </div>
</form>

<div class="container">
    <div class="row">
        @foreach ($homes as $homes)
        <div class="col-6">
            <a href="#" class="text-decoration-none text-white text-center">
                <div class="card mb-3 bg-dark border-0 shadow" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ Storage::url($homes->sampul) }}" class="img-fluid rounded-start" alt="...">
                        </div>`
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $homes->nama }}</h5>
                                <p class="card-text lead fs-6">{{ $homes->kabupaten_kota }}</p>
                                <small style="color: #ff4081;">Rp{{ $homes->harga }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection