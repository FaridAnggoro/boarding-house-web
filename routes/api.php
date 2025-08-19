<?php

use App\Http\Controllers\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group(
    [
        'middleware' => 'api',
    ],
    function () {
        Route::resources(
            [
                'bookings' => BookingController::class,
            ]
        );
        // Route status pesanan
        Route::get('booking/dikonfirmasi', [BookingController::class, 'dikonfirmasi']);
        Route::get('booking/dikemas', [BookingController::class, 'dikemas']);
        Route::get('booking/dikirim', [BookingController::class, 'dikirim']);
        Route::get('booking/diterima', [BookingController::class, 'diterima']);
        Route::get('booking/selesai', [BookingController::class, 'selesai']);
        Route::post('booking/status/{booking}', [BookingController::class, 'status']);
    }
);
