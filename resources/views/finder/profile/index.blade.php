@extends('layouts.dashboard-finder')

@section('title', 'Home')

@section('content')

<div class="container" style="margin-top: 120px;">
    <div class="card p-3">
        <div class="card-header">
            <h3>Profile Pencari Kos</h3>
        </div>
        <div class="card-body">
            <table align="center" cellpadding="10">
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td>{{ Auth::user()->nama }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>:</td>
                    <td>{{ Auth::user()->email }}</td>
                </tr>
            </table>
        </div>
        <div class="text-center">
            <a href="{{ url('/profile-finder-edit/'.$user->id.'/edit') }}" class="btn btn-info">Edit Profile</a>
        </div>
    </div>
</div>

@endsection