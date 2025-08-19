@extends('layouts.dashboard-finder')

@section('title', 'Dashboard | Pencari Kos')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 display-1">Selamat Datang, {{ Auth::user()->nama }}</h1>
                    <span>Anda berperan sebagai {{ Auth::user()->role->peran }}</span>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
</div>

@endsection