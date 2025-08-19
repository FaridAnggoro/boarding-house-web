@extends('layouts.dashboard-finder')

@section('title', 'Home')

@section('content')
<div class="container">
    <div class="row">
        <form action="{{ url('/profile-finder-update/'.$user->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="col-12 col-xl-6">
                <div class="mb-3">
                    <label for="nama" class="form-label text-white">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $user->nama }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label text-white">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}">
                </div>
            </div>
        </form>
    </div>
</div>
@endsection