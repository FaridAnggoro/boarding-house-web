<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\TransactionRequest;
use App\Models\Bathroom;
use App\Models\Bedroom;
use App\Models\Centre_Point;
use App\Models\Gallery;
use App\Models\Home;
use App\Models\Location;
use App\Models\Regulation;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    public function owner()
    {
        $users = User::get();
        return view('owner.index', compact('users'));
    }

    // Data Profile Rumah Kos

    public function homeindex()
    {
        $user = auth()->id();
        $items = Home::where('user_id', $user)->get();
        return view('owner.home.index', compact('items'));
    }

    public function homecreate()
    {
        $user = User::get();
        return view('owner.home.create', compact('user'));
    }

    public function homestore(Request $request)
    {
        $validated = $request->validate([
            'nama_kos' => 'required|string',
            'kabupaten_kota' => 'required|string',
            'alamat' => 'required|string',
            'kategori' => 'required|string',
            'harga' => 'required|numeric',
            'jumlah' => 'required|numeric',
            'tersedia' => 'required|numeric',
            'terisi' => 'required|numeric'
        ]);

        $item = $request->all();

        $item['slug'] = Str::slug($request->nama_kos, '-');

        // upload gambar
        $item['sampul'] = $request->file('sampul')->store(
            'assets/gallery',
            'public'
        );

        Home::create($item);

        // session flash message
        if ($item) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data rumah berhasil ditambahkan!');
        }

        return redirect('/housing-data');
    }

    public function homeedit(Request $request, $id)
    {
        $item = Home::findOrFail($id);
        return view('owner.home.edit', compact('item'));
    }

    public function homeupdate(Request $request, $id)
    {
        $data = $request->all();

        // upload gambar
        $data['sampul'] = $request->file('sampul')->store(
            'assets/gallery',
            'public'
        );

        $item = Home::findOrFail($id);

        $item->update($data);

        return redirect('/housing-data');
    }

    public function homedestroy($id)
    {
        $item = Home::findOrFail($id);

        $item->delete();

        return redirect('/housing-data')->with('success', 'Data rumah berhasil dihapus!');
    }

    public function galleryindex()
    {
        $user = auth()->id();
        $items = Gallery::where('user_id', $user)->with('home')->get();
        return view('owner.gallery.index', [
            'items' => $items
        ]);
    }

    public function gallerycreate()
    {
        $user = User::get();
        $homes = Home::get();
        return view('owner.gallery.create', compact('homes', 'user'));
    }

    public function gallerystore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required',
            'home_id' => 'required|integer',
        ]);

        $data = $request->all();

        // upload gambar
        $data['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        Gallery::create($data);
        return redirect('/gallery-data');
    }

    public function galleryedit(string $id)
    {
        $gallery = Gallery::findOrFail($id);
        $home = Home::all();
        return view('owner.gallery.edit', [
            'gallery' => $gallery,
            'home' => $home
        ]);
    }

    public function galleryupdate(Request $request, string $id)
    {
        $data = $request->all();

        // upload gambar
        $data['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        $item = Gallery::findOrFail($id);

        $item->update($data);

        return redirect('/gallery-data');
    }

    public function gallerydestroy(string $id)
    {
        $item = Gallery::findOrFail($id);

        $item->delete();

        return redirect('/gallery-data');
    }

    // Data Fasilitas Kamar Tidur Rumah Kos

    public function bedroomindex()
    {
        $user = auth()->id();
        $bedrooms = Bedroom::where('user_id', $user)->with('home')->get();
        return view('owner.bedroom.index', compact('bedrooms'));
    }

    public function bedroomcreate()
    {
        $user = User::get();
        $home = Home::get();
        $bedroom = Bedroom::get();
        return view('owner.bedroom.create', compact('home', 'user', 'bedroom'));
    }

    public function bedroomstore(Request $request)
    {
        $validated = $request->validate([
            'home_id' => 'required',
            'user_id' => 'required',
            'fasilitas_kamartidur_1' => 'nullable|string',
            'fasilitas_kamartidur_2' => 'nullable|string',
            'fasilitas_kamartidur_3' => 'nullable|string',
            'fasilitas_kamartidur_4' => 'nullable|string',
            'fasilitas_kamartidur_5' => 'nullable|string'
        ]);

        $bedroom = Bedroom::create($request->all());

        // session flash message
        if ($bedroom) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data fasilitas kamar tidur berhasil ditambahkan!');
        }

        return redirect('/bedroom-data');
    }

    public function bedroomedit(Request $request, $id)
    {
        $bedroom = Bedroom::findOrFail($id);
        $home = Home::get(['id', 'nama_kos']);
        return view('owner.bedroom.edit', compact('bedroom', 'home'));
    }

    public function bedroomupdate(Request $request, $id)
    {
        $bedroom = Bedroom::findOrFail($id);

        $bedroom->update($request->all());
        return redirect('/bedroom-data');
    }

    public function bedroomdestroy($id)
    {
        $deletedBedroom = Bedroom::findOrFail($id);
        $deletedBedroom->delete();

        return redirect('/bedroom-data')->with('success', 'Data fasilitas kamar tidur berhasil dihapus!');
    }

    // Data Fasilitas Kamar Mandi Rumah Kos

    public function bathroomindex()
    {
        $user = auth()->id();
        $bathrooms = Bathroom::where('user_id', $user)->with('home')->get();
        return view('owner.bathroom.index', compact('bathrooms'));
    }

    public function bathroomcreate()
    {
        $user = User::get();
        $home = Home::get();
        return view('owner.bathroom.create', compact('home', 'user'));
    }

    public function bathroomstore(Request $request)
    {
        $data = $request->validate([
            'home_id' => 'required',
            'user_id' => 'required',
            'fasilitas_kamarmandi_1' => 'nullable|string',
            'fasilitas_kamarmandi_2' => 'nullable|string',
            'fasilitas_kamarmandi_3' => 'nullable|string',
            'fasilitas_kamarmandi_4' => 'nullable|string',
            'fasilitas_kamarmandi_5' => 'nullable|string'
        ]);

        $bathroom = Bathroom::create($request->all());

        // session flash message
        if ($bathroom) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data fasilitas kamar mandi berhasil ditambahkan!');
        }

        return redirect('/bathroom-data');
    }

    public function bathroomedit(Request $request, $id)
    {
        $bathroom = Bathroom::findOrFail($id);
        $home = Home::get(['id', 'nama_kos']);
        return view('owner.bathroom.edit', compact('bathroom', 'home'));
    }

    public function bathroomupdate(Request $request, $id)
    {
        $bathroom = Bathroom::findOrFail($id);

        $bathroom->update($request->all());
        return redirect('/bathroom-data');
    }

    public function bathroomdestroy($id)
    {
        $deletedBathroom = Bathroom::findOrFail($id);
        $deletedBathroom->delete();

        return redirect('/bathroom-data')->with('success', 'Data fasilitas kamar mandi berhasil dihapus!');
    }

    // Data Peraturan Rumah Kos

    public function regulationindex()
    {
        $user = auth()->id();
        $regulations = Regulation::where('user_id', $user)->with('home')->get();
        return view('owner.regulation.index', compact('regulations'));
    }

    public function regulationcreate()
    {
        $user = User::get();
        $home = Home::select('id', 'nama_kos')->get();
        return view('owner.regulation.create', compact('home', 'user'));
    }

    public function regulationstore(Request $request)
    {
        $validated = $request->validate([
            'home_id' => 'required|string',
            'user_id' => 'required',
            'peraturan_1' => 'nullable|string',
            'peraturan_2' => 'nullable|string',
            'peraturan_3' => 'nullable|string',
            'peraturan_4' => 'nullable|string',
            'peraturan_5' => 'nullable|string',
        ]);

        $regulation = Regulation::create($request->all());

        // session flash message
        if ($regulation) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data peraturan berhasil ditambahkan!');
        }

        return redirect('/regulation-data');
    }

    public function regulationedit(Request $request, $id)
    {
        $regulation = Regulation::findOrFail($id);
        $home = Home::get(['id', 'nama_kos']);
        return view('owner.regulation.edit', compact('regulation', 'home'));
    }

    public function regulationupdate(Request $request, $id)
    {
        $regulation = Regulation::findOrFail($id);

        $regulation->update($request->all());
        return redirect('/regulation-data');
    }

    public function regulationdestroy($id)
    {
        $deletedRegulation = Regulation::findOrFail($id);
        $deletedRegulation->delete();

        return redirect('/regulation-data')->with('success', 'Data peraturan berhasil dihapus!');
    }

    // Pemesanan Owner

    // public function order()
    // {
    //     $user = auth()->id();
    //     $order = Transaction::where('user_id', $user)->get();
    //     return view('owner.order.show', compact('order'));
    // }

    // public function status_order($id)
    // {
    //     $order = Transaction::findOrFail($id);

    //     $order->status_pemesanan = "Selesai";
    //     $order->status_pembayaran = "Sudah Melakukan Pembayaran";

    //     $order->save();

    //     return redirect()->back();
    // }

    // public function transaction(Request $request, $id)
    // {
    //     $transaction = Transaction::where('id', $id)->first();
    //     if ($transaction) {
    //         $transaction->update(
    //             [
    //                 'status_pemesanan' => $request->status_pemesanan
    //             ]
    //         );
    //         return redirect('/order');
    //     }
    // }


    // Data Riwayat Transaksi Pencari Kos

    public function transactionindex()
    {
        // $user = auth()->user();
        // $home = $user->homes;
        // $transactions = $home->flatMap->transactions;
        // $detail = $transactions->details;
        // $detail = Transaction::with('details', 'home')->get(); 
        // $detail = TransactionDetail::get();
        $transactions = TransactionDetail::with('transaction')->get();
        return view('owner.transaction.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransactionRequest $request)
    {
        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        Transaction::create($data);
        return redirect('/transaction-data');
    }

    /**
     * Display the specified resource.
     */
    public function transactionshow(string $id)
    {
        $user = User::get();
        $role = Role::get();
        return view('owner.transaction.show', compact('user', 'role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function transactionedit(string $id)
    {
        $item = Transaction::findOrFail($id);
        return view('owner.transaction.edit', [
            'item' => $item
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function transactionupdate(TransactionRequest $request, string $id)
    {
        $data = $request->all();

        $transaction = Transaction::findOrFail($id);

        if ($transaction->status_transaksi == 'SUCCESS') {
            foreach ($transaction->home as $item) {
                $item->home->update([
                    'tersedia' => $item->home->tersedia - 1
                ]);
            }
        }

        $transaction->update($data);

        return redirect('/transaction-data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Transaction::findOrFail($id);

        $item->delete();

        return redirect('/transaction-data');
    }



    public function locationindex()
    {
        $user = auth()->id();
        $location = Location::where('user_id', $user)->with('home')->get();
        return view('owner.map.index', compact('location'));
    }

    public function locationcreate()
    {
        $user = User::get();
        $home = Home::get();
        return view('owner.map.create', compact('home', 'user'));
    }

    public function locationstore(Request $request)
    {
        $validated = $request->validate([
            'home_id' => 'required|integer',
        ]);

        Location::create([
            'home_id' => $request->home_id,
            'user_id' => $request->user_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        return redirect('/location-data');
    }

    public function locationedit(Request $request, $id)
    {
        $location = Location::findOrFail($id);
        $home = Home::all();
        return view('owner.map.edit', compact(['location', 'home']));
    }

    public function locationupdate(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $location->update([
            'home_id' => $request->home_id,
            'user_id' => $request->user_id,
            'latitude' => $request->lat,
            'longitude' => $request->lng
        ]);

        return redirect('/location-data');
    }

    public function locationdestroy(string $id)
    {
        $location = Location::findOrFail($id);

        $location->delete();

        return redirect('/location-data');
    }
}
