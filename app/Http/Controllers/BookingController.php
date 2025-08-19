<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    // Middleware Login
    // Jika ingin melakukan CRUD data, memasukan token API terlebih dahulu
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // menampilkan data
        $orders = Booking::get();
        return response()->json($orders);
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
    public function store(Request $request)
    {
        // membuat validasi data baru
        $validator = Validator::make(
            $request->all(),
            [
                'user_id' => 'required'
            ]
        );

        if ($validator->fails()) {
            // menampilkan pesan error => pembuatan data gagal
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $input = $request->all();

        // membuat data baru
        $order = Booking::create($input);

        // membuat data baru
        for ($i = 0; $i < count($input['home_id']); $i++) {
            BookingDetail::create(
                [
                    'booking_id' => $order['id'],
                    'home_id' => $input['home_id'][$i],
                    'tanggal_pemesanan' => $input['tanggal_pemesanan'][$i]
                ]
            );
        }

        return response()->json(
            [
                'data' => $order
            ]
        );
    }

    public function ubah_status(Request $request, Booking $order)
    {
        // ubah status
        $order->update(
            [
                'status' => $request->status
            ]
        );

        return response()->json(
            [
                'message' => 'success',
                'data' => $order
            ]
        );
    }

    // pesanan dikonfirmasi
    public function konfirmasi()
    {
        // pesan konfirmasi
        $orders = Booking::where('status', 'Dikonfirmasi')->get();

        return response()->json($orders);
    }

    // pesanan dikemas
    public function dikemas()
    {
        // pesan konfirmasi
        $orders = Booking::where('status', 'Dikemas')->get();

        return response()->json($orders);
    }

    public function dikirim()
    {
        // pesan konfirmasi
        $orders = Booking::where('status', 'Dikirim')->get();

        return response()->json($orders);
    }

    public function diterima()
    {
        // pesan konfirmasi
        $orders = Booking::where('status', 'Diterima')->get();

        return response()->json($orders);
    }

    public function selesai()
    {
        // pesan konfirmasi
        $orders = Booking::where('status', 'Selesai')->get();

        return response()->json($orders);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $order)
    {
        return response()->json(
            [
                'data' => $order
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $order)
    {
        // membuat validasi data baru
        $validator = Validator::make(
            $request->all(),
            [
                'user_id' => 'required'
            ]
        );

        if ($validator->fails()) {
            // menampilkan pesan error => pembuatan data gagal
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $input = $request->all();

        $order->update($input);

        // delete order
        BookingDetail::where('id_order', $order['id'])->delete();

        // membuat data baru
        for ($i = 0; $i < count($input['home_id']); $i++) {
            BookingDetail::create(
                [
                    'booking_id' => $order['id'],
                    'home_id' => $input['home_id'][$i],
                    'tanggal_pemesanan' => $input['tanggal_pemesanan'][$i]
                ]
            );
        }

        return response()->json(
            [
                'message' => 'Data berhasil di update',
                'data' => $order
            ]
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $order)
    {
        $order->delete();

        return response()->json(
            [
                'message' => 'Data berhasil di hapus'
            ]
        );
    }
}
