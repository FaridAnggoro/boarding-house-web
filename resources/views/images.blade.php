@extends('layouts.main')
@section('content')
<h2>Foto Bukti Pembayaran</h2>
<div>
    <img src="{{ Storage::url($images->upload_bukti) }}" alt="" width="150px" class="img-thumbnail" />
</div>
@endsection