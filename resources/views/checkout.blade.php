@extends('layouts.main')

@section('title', 'Checkout')

@section('content')
<section id="checkout" style="margin-top: 100px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 pl-lg-0">
                <div class="card text-white card-details" style="background-color: #383c44;">
                    @if (session('message'))
                    <div class="alert alert-dismissible alert-success">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <h4 class="alert-heading">Sukses</h4>
                        <p class="mb-0">Upload Pembayaran Berhasil</p>
                    </div>
                    @endif
                    <h1>Informasi Pemesanan</h1>
                    <strong>{{ $item->home->nama_kos }}</strong>
                    <hr>
                    <div class="attendee table-responsive-sm">
                        <table class="table table-borderless text-white text-center">
                            <thead>
                                <tr>
                                    <td>Foto Profile</td>
                                    <td>Nama</td>
                                    <td>Email</td>
                                    <td>Nomor Telepon</td>
                                    <td>Bukti Pembayaran</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($item->details as $detail)
                                <tr>
                                    <td>
                                        <img src="https://ui-avatars.com/api/?name={{ $detail->nama }}" height="60px" class="rounded-circle">
                                    </td>
                                    <td class="align-middle">
                                        {{ $detail->nama }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $detail->email }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $detail->nomor_telepon }}
                                    </td>
                                    <td class="align-middle">
                                        <img src="{{ url('storage/'.$detail->upload_bukti) }}" alt="">
                                    </td>
                                    <td class=" align-middle">
                                        <a href="{{ route('checkout-remove', $detail->id) }}">
                                            <img src="{{ url('img/ic_remove.png') }}">
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No visitor
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="member mt-3">
                        <h2>Tambah Penyewa</h2>
                        <form class="form-inline" method="post" action="{{ route('checkout-create', $item->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-3">
                                    <label for="nama" class="form-label">
                                        Nama
                                    </label>
                                    <input type="text" name="nama" class="form-control mb-2 me-sm-2" id="nama" placeholder="Nama">
                                </div>
                                <div class="col-3">
                                    <label for="email" class="form-label">
                                        Email
                                    </label>
                                    <input type="text" name="email" class="form-control mb-2 me-sm-2" id="email" placeholder="Email">
                                </div>
                                <div class="col-3">
                                    <label for="nomor_telepon" class="form-label">
                                        Nomor Telepon
                                    </label>
                                    <input type="number" name="nomor_telepon" class="form-control mb-2 me-sm-2" id="nomor_telepon" placeholder="Telepon">
                                </div>
                                <div class="col-3">
                                    <label for="metode_pembayaran" class="form-label">
                                        Metode Pembayaran
                                    </label>
                                    <select name="metode_pembayaran" id="metode_pembayaran" class="custom-select mb-2 me-sm-2 form-control">
                                        <option>--Pilih--</option>
                                        <option value="1">Transfer Bank</option>
                                        <option value="0">Tunai</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="formFile" class="form-label">Upload Pembayaran</label>
                                    <input class="form-control" type="file" name="upload_bukti" id="upload_bukti" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-add-now mb-2 px-4">
                                        Kirim
                                    </button>
                                </div>
                            </div>
                        </form>
                        <br>
                        <h3 class="mt-2 mb-0">
                            Catatan
                        </h3>
                        <p class="disclaimer mb-0">
                            Anda hanya dapat mengundang anggota yang telah terdaftar di Cozy Home.
                        </p>
                        <p class="disclaimer mb-0">
                            Jika anda ingin melakukan pembayaran secara tunai, silahkan langsung menuju lokasi kos.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-details card-right" style="background-color: #383c44;">
                    <h2 class="text-white">Informasi Pembayaran</h2>
                    <table class="trip-information">
                        <tr>
                            <th width="50%">Penyewa</th>
                            <td width="50%" class="text-end">{{ $item->details->count() }} Orang</td>
                        </tr>
                        <tr>
                            <th width="50%">Mulai Sewa</th>
                            <td width="50%" class="text-end">{{ $item->tanggal_mulai_sewa }}</td>
                        </tr>
                        <tr>
                            <th width="50%">Akhir Sewa</th>
                            <td width="50%" class="text-end">{{ $item->tanggal_akhir_sewa }}</td>
                        </tr>
                        <tr>
                            <th width="50%">Harga Sewa</th>
                            <td width="50%" class="text-end">Rp {{ $item->home->harga }} /bulan</td>
                        </tr>
                        <tr>
                            <th width="50%">Sub Total</th>
                            <td width="50%" class="text-end">Rp {{ $item->total_transaksi }} </td>
                        </tr>
                    </table>
                    <hr>
                    <h2 class="text-white">Metode Pembayaran</h2>
                    <p class="payment-instruction">Please complete your payment before to continue the wonderful trip</p>
                    <div class="bank">
                        <div class="bank-item pb-3">
                            <img src="{{ url('img/bca.png') }}" alt="" class="bank-image">
                            <div class="description">
                                <h3 class="text-white">{{ $item->home->nama_kos }}</h3>
                                <p>
                                    0881 8829 8800
                                    <br>
                                    Bank Central Asia
                                </p>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="bank-item pb-3">
                            <img src="{{ url('img/ovo.png') }}" alt="" class="bank-image">
                            <div class="description">
                                <h3 class="text-white">{{ $item->home->nama_kos }}</h3>
                                <p>
                                    081380090207
                                    <br>
                                    OVO
                                </p>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
                <div class="join-container">
                    <a href="{{ route('checkout-success', $item->id) }}" class="btn d-block btn-join-now mt-5 p-2" style="background-color: #ff4081; color: #fff;">
                        Saya telah melakukan pembayaran
                    </a>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ url('detail-properti', $item->home->slug) }}" class="text-danger">
                        Batalkan pemesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection