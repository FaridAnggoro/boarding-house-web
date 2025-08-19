@extends('layouts.dashboard-finder')

@section('title', 'Home')

@section('content')

<div class="container" style="margin-top: 120px;">
    <div class="card p-3">
        <div class="card-header">
            <h3>Edit Profile Pencari Kos</h3>
        </div>
        <form action="/housing/{{$home->id}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="nama">
                    Nama Kos
                </label>
                <input type="text" name="nama" class="form-control" id="nama" value="{{ $home->nama }}">
            </div>
            <div class="mb-3">
                <label for="kabupaten_kota">
                    Kabupaten/Kota
                </label>
                <input type="text" name="kabupaten_kota" class="form-control" id="kabupaten_kota" value="{{ $home->kabupaten_kota }}">
            </div>
            <div class="mb-3">
                <label for="alamat">
                    Alamat
                </label>
                <input type="text" name="alamat" class="form-control" id="alamat" value="{{ $home->alamat }}">
            </div>
            <div class="mb-3">
                <label for="kategori">
                    Kategori
                </label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="{{ $home->kategori }}">{{ $home->kategori }}</option>
                    @if ($home->kategori == 'Pria')
                    <option value="Wanita">Wanita</option>
                    @else
                    <option value="Pria">Pria</option>
                    @endif
                </select>
            </div>
            <div class="mb-3">
                <label for="jumlah">
                    Jumlah Kamar
                </label>
                <input type="number" name="jumlah" class="form-control" id="jumlah" value="{{ $home->jumlah }}">
            </div>
            <div class="mb-3">
                <label for="tersedia">
                    Kamar Tersedia
                </label>
                <input type="number" name="tersedia" class="form-control" id="tersedia" value="{{ $home->tersedia }}">
            </div>
            <div class="mb-3">
                <label for="terisi">
                    Kamar Terisi
                </label>
                <input type="number" name="terisi" class="form-control" id="terisi" value="{{ $home->terisi }}">
            </div>
            <div class="mb-3">
                <label for="harga">
                    Harga
                </label>
                <input type="number" name="harga" class="form-control" id="harga" value="{{ $home->harga }}">
            </div>
            <div class="mb-3">
                <label for="photo">
                    Foto Kos
                </label>
                <input type="file" name="photo[]" class="form-control" id="photo" accept="photo/*" multiple>
            </div>
            <div class="mb-3">
                <button class="btn btn-info" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection