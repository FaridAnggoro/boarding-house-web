<?php

namespace App\Http\Controllers;

use App\Models\Home;
use App\Models\Info;
use App\Models\News;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Upload;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinderController extends Controller
{

    // Halaman Utama Finder
    public function berandakos()
    {
        $users = User::get();
        $homes = Home::get();
        $newspapers = News::get();
        $informations = Info::get();
        return view('beranda', compact('users', 'homes', 'newspapers', 'informations'));
    }

    public function properti($slug)
    {
        $home = Home::get()->where('slug', $slug)->first();

        return view('properti', compact('home'));
    }

    public function lokasi_1()
    {
        return view('rute_kos_1');
    }
    public function lokasi_2()
    {
        return view('rute_kos_2');
    }
    public function lokasi_3()
    {
        return view('rute_kos_3');
    }

    public function lokasi_4()
    {
        return view('rute_kos_4');
    }

    public function lokasi_5()
    {
        return view('rute_kos_5');
    }

    public function rute()
    {
        return view('rute');
    }

    public function listkos(Request $request)
    {
        $search = $request->search;
        $homes = Home::where('nama_kos', 'LIKE', '%' . $search . '%')
            ->get();
        return view('listkos', compact('homes'));
    }

    public function artikelshow($slug)
    {
        $newspaper = News::get()->where('slug', $slug)->first();
        return view('artikel', compact('newspaper'));
    }

    // Halaman Finder Ajukan Pemesanan & Transaksi
    // public function add_booking(Request $request, $id)
    // {
    //     if (Auth::id()) {

    // cek apakah user sudah login
    //         $user = Auth::user();

    // ambil data rumah
    //         $home = Home::find($id);

    // isi data booking
    //         $booking = new Booking();

    // proses pengambilan data user yang melakukan pemesanan
    //         $booking->nama = $user->nama;
    //         $booking->email = $user->email;
    //         $booking->user_id = $user->id;

    // proses pengambilan data rumah kos yang dipesan oleh user
    //         $booking->nama_kos = $home->nama;
    //         $booking->harga = $home->harga;
    //         $booking->home_id = $home->id;

    // proses pengambilan data dari form pemesanan
    //         $booking->tanggal_mulai_sewa = $request->tanggal_mulai_sewa;
    //         $booking->tanggal_akhir_sewa = $request->tanggal_akhir_sewa;

    //         $booking->save();

    //         return redirect()->back();
    //     } else {
    //         return redirect('login');
    //     }
    // }

    // public function show_booking()
    // {
    //     $id = Auth::user()->id;

    //     $order = Booking::where('user_id', '=', $id)->get();

    //     return view('booking', compact('order'));
    // }

    // public function remove_booking($id) // dapatkan $id
    // {

    //     // Temukan pesanan
    //     $booking = Booking::find($id);

    //     // Hapus pesanan
    //     $booking->delete();

    //     // kembali ke halaman yang sama
    //     return redirect()->back();
    // }

    // public function cash_order()
    // {
    //     // mendapatkan data pengguna yang login
    //     $user = Auth::user();

    //     // mendapatkan id pengguna
    //     $userid = $user->id;

    //     // cek id pengguna ada atau tidak
    //     $data = Booking::where('user_id', '=', $userid)->get();

    //     // jika id pengguna ada => mendapatkan semua data
    //     foreach ($data as  $data) {

    //         // Memasukan semua data pesanan baru
    //         $transaction = new Transaction();

    //         $transaction->nama = $data->nama;
    //         $transaction->email = $data->email;
    //         $transaction->user_id = $data->user_id;

    //         $transaction->nama_kos = $data->nama_kos;
    //         $transaction->harga = $data->harga;
    //         $transaction->tanggal_mulai_sewa = $data->tanggal_mulai_sewa;
    //         $transaction->tanggal_akhir_sewa = $data->tanggal_akhir_sewa;
    //         $transaction->home_id = $data->home_id;

    //         $transaction->status_pembayaran = 'Sudah Melakukan Pembayaran';
    //         $transaction->status_pemesanan = 'Proses';
    //         $transaction->save();

    //         // Menghapus data cart

    //         // mendapatkan id cart
    //         $booking_id = $data->id;

    //         // menemukan id cart
    //         $booking = Booking::find($booking_id);

    //         // menghapus data cart
    //         $booking->delete();
    //     }

    //     return redirect()->back()->with('Kami telah menerima pesanan anda. Kami akan segera terubung dengan anda.');
    // }


    // Proses Checkout

    public function checkoutindex(Request $request, $id)
    {
        $item = Transaction::with(['details', 'home', 'user'])->findOrFail($id);

        return view('checkout', [
            'item' => $item
        ]);
    }


    public function process(Request $request, $id)
    {

        $home = Home::findOrFail($id);

        $transaction = new Transaction();
        $transaction->home_id = $home->id;
        $transaction->user_id = Auth::user()->id;
        $transaction->lama_waktu_sewa = $request->lama_waktu_sewa;

        $transaction->tanggal_mulai_sewa = Carbon::createFromFormat('Y-m-d', $request->input('tanggal_mulai_sewa'));

        if ($transaction->lama_waktu_sewa == 1) {
            $transaction->tanggal_akhir_sewa = $transaction->tanggal_mulai_sewa->copy()->addMonths(1);
        } elseif ($transaction->lama_waktu_sewa == 2) {
            $transaction->tanggal_akhir_sewa = $transaction->tanggal_mulai_sewa->copy()->addMonths(3);
        } elseif ($transaction->lama_waktu_sewa == 3) {
            $transaction->tanggal_akhir_sewa = $transaction->tanggal_mulai_sewa->copy()->addMonths(6);
        }

        $transaction->total_transaksi = $home->harga;
        $transaction->status_transaksi = 'IN_CART';
        $transaction->save();

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'home_id' => $home->id,
            'nama' => Auth::user()->nama,
            'email' => Auth::user()->email,
            'nomor_telepon' => Auth::user()->nomor_telepon,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // if ($request->has('images')) {
        //     foreach ($request->file('images') as $image) {
        //         $imageName = $transactionDetail['nama'] . '-image-' . time() . rand(1, 1000) . '.' . $image->extension();
        //         $image->move(public_path('uploads'), $imageName);
        //         Image::create([
        //             'transaction_detail' => $transactionDetail->id,
        //             'image' => $imageName
        //         ]);
        //     }
        // } else {
        //     return null;
        // }

        return redirect()->route('checkout', $transaction->id);

        // $transaction = Transaction::create([
        //     'home_id' => $id,
        //     'user_id' => Auth::user()->id,
        //     'lama_waktu_sewa' => $request->lama_waktu_sewa,
        //     'tanggal_mulai_sewa' => $request->tanggal_mulai_sewa,
        //     'tanggal_akhir_sewa' => $transaction->tanggal_akhir_sewa < Carbon::now(),
        //     'total_transaksi' => $home->harga,
        //     'status_transaksi' => 'IN_CART'
        // ]);



        // $detail = new TransactionDetail();
        // $detail->home_id = $home->id;
        // $detail->nama = Auth::user()->nama;
        // $detail->email = Auth::user()->email;
        // $detail->nomor_telepon = Auth::user()->nomor_telepon;
        // $detail->metode_pembayaran = $request->metode_pembayaran;

        // $detail->save();


    }

    public function remove(Request $request, $detail_id)
    {
        $item = TransactionDetail::findOrFail($detail_id);

        $transaction = Transaction::with(['details', 'home'])
            ->findOrFail($item->transaction_id);

        // update total visa
        //     if ($item->is_visa) {
        //         $transaction->transaction_total -= 190;
        //         $transaction->additional_visa -= 190;
        //     }

        $transaction->total_transaksi -= $transaction->home->harga;

        $transaction->save();

        $item->delete();

        return redirect()->route('checkout', $item->transaction_id);
    }

    public function create(TransactionDetail $transactionDetail, Request $request, $id)
    {
        // validasi create
        $request->validate([
            'nama' => 'nullable|string|exists:users,nama',
            'email' => 'nullable|string|exists:users,email',
            'nomor_telepon' => 'nullable|string|exists:users,nomor_telepon',
            'metode_pembayaran' => 'nullable',
        ]);

        // mengatur data transaction
        $data = $request->all();

        $data['transaction_id'] = $id;
        $data['home_id'] = $id;

        $photo = null;

        if ($request->hasFile('upload_bukti')) {
            $photo = $request->file('upload_bukti')->store(
                'assets/gallery',
                'public'
            );
        }

        $data['upload_bukti'] = $photo;

        TransactionDetail::create($data);

        $transaction = Transaction::with(['home'])->find($id);

        // update total visa
        //     if ($request->is_visa) {
        //         $transaction->transaction_total += 190;
        //         $transaction->additional_visa += 190;
        //     }

        $transaction->total_transaksi += $transaction->home->harga;

        $transaction->save();

        return redirect()->route('checkout', $id);
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'upload_payment' => 'nullable|mimes:png,jpg,jpeg,webp',
        ]);

        $filename = NULL;
        $path = NULL;

        if ($request->has('upload_payment')) {

            $file = $request->file('upload_payment');
            $extension = $file->getClientOriginalExtension();

            $filename = time() . '.' . $extension;

            $path = 'uploads/category/';
            $file->move($path, $filename);
        }

        Upload::create([
            'upload_payment' => $path . $filename
        ]);


        return redirect()->route('checkout', $id);
    }

    // public function store(Request $request, $id)
    // {
    //     // validasi create
    //     $request->validate([
    //         'upload_bukti' => 'required|image',
    //     ]);

    //     // mengatur data transaction
    //     $data = $request->all();

    //     $data['transaction_id'] = $id;
    //     $data['home_id'] = $id;

    //     // upload gambar
    //     $data['upload_bukti'] = $request->file('upload_bukti')->store(
    //         'assets/gallery',
    //         'public'
    //     );

    //     TransactionDetail::create($data);

    //     return redirect()->back();
    // }

    // public function store(Request $request, $id)
    // {
    // $request->validate([
    //     'upload_bukti' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
    // ]);

    // $data = $request->all();

    // upload gambar
    // $data['upload_bukti'] = $request->file('upload_bukti')->store(
    //     'assets/gallery',
    //     'public'
    // );

    // $detail = TransactionDetail::findOrFail();

    // if ($request->hasFile('upload_bukti')) {
    //     $fileName = time() . '.' . $request->upload_bukti->extension();
    //     $request->upload_bukti->move(public_path('uploads', 'public'), $fileName);
    //     $detail->upload_bukti = $fileName;
    // }

    // $detail->save();

    // TransactionDetail::create($data);

    // return back()->with('message', 'Upload bukti pembayaran berhasil');
    // }

    // public function images($id)
    // {
    //     $upload = TransactionDetail::find($id);
    //     if ($upload) abort(404);
    //     $images = $upload->upload_bukti;
    //     return view('images', compact('images', 'upload'));
    // }

    public function success(Request $request, $id)
    {

        $transaction = Transaction::with(['details', 'home', 'user'])->findOrFail($id);

        $transaction->status_transaksi = 'PENDING';

        $transaction->save();

        return view('success');
    }

    // Halaman Finder Lainnya
    public function aboutkos()
    {
        return view('about');
    }

    // Halaman Dashboard Finder
    public function finder()
    {
        $users = User::get();
        $roles = Role::with('users')->get();
        $transactions = Auth::user()->transactions;
        return view('finder.index', compact('transactions', 'roles', 'users'));
    }

    public function detailorder()
    {
        $user = Auth::user();

        // transaksi terbaru
        $transaction = Transaction::with('details', 'home', 'user')->where('user_id', $user->id)->orderBy('id', 'desc')->get();


        return view('finder.transaction.show', compact('transaction', 'user'));
    }

    public function profilefinderindex()
    {
        $id = Auth::user()->id;
        $finderindex = User::find($id);
        return view('finder.profile.index', compact('finderindex'));
    }

    public function profilefinderedit(Request $request, $id)
    {
        $user = User::findOrFail($id);
        return view('finder.profile.edit', compact('user'));
    }

    public function profilefinderupdate(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => ['string'],
            'email' => ['string', 'email', 'unique:users'],
            'nim' => ['string'],
            'upload_ktp' => ['mimes:png,jpg']
        ]);

        $file = $request->file('upload_ktp');
        $name = 'FT' . date('YmdHis') . '.' . $file->getClientOriginalExtension();

        $resize_foto = User::make($file->getRealPath());
        $resize_foto->resize(300, 300, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('img/' . $name));

        User::findOrFail($id)->create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nik' => $request->nik,
            'upload_ktp' => $name
        ]);

        return redirect('/profile-finder-index')->with('message', 'Data user berhasil di ubah');
    }
}
