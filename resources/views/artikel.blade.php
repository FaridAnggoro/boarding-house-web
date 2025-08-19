@extends('layouts.main')

@section('title', 'Artikel')

@section('content')
<section>
    <div class="container" style="margin-top: 120px;">
        <div class="row">
            <div class="col text-white shadow-lg">
                <h3>{{ $newspaper->judul }}</h3>
                <span class="text-muted"><i class="bi bi-alarm"></i> Diperbaharui : {{ $newspaper->tanggal }}</span>
                <img src="{{ Storage::url($newspaper->gambar) }}" class="img-fluid" alt="">
                <p class="fw-light">{{ $newspaper->deskripsi }}</p>
            </div>
        </div>
    </div>
</section>

@endsection