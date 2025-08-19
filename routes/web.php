<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\FinderController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route Validasi
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-store', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register-create', [AuthController::class, 'create']);
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Route Profile
Route::get('/profile', [AuthController::class, 'profile'])->name('account.profile');
Route::put('/update-profile/{id}', [AuthController::class, 'updateProfile'])->name('account.updateprofile');

// Route Admin
Route::get('/admin', [AdminController::class, 'admin'])->middleware(['auth', 'must-admin']);

Route::get('/news-data', [AdminController::class, 'newsindex'])->middleware(['auth', 'must-admin']);
Route::get('/news-detail/{id}', [AdminController::class, 'newsshow'])->middleware(['auth', 'must-admin']);
Route::get('/news-add', [AdminController::class, 'newscreate'])->middleware(['auth', 'must-admin']);
Route::post('/news', [AdminController::class, 'newsstore'])->middleware(['auth', 'must-admin']);
Route::get('/news-edit/{id}', [AdminController::class, 'newsedit'])->middleware(['auth', 'must-admin']);
Route::put('/news/{id}', [AdminController::class, 'newsupdate'])->middleware(['auth', 'must-admin']);
Route::delete('/news-destroy/{id}', [AdminController::class, 'newsdestroy'])->middleware(['auth', 'must-admin']);

Route::get('/info-data', [AdminController::class, 'infoindex'])->middleware(['auth', 'must-admin']);
Route::get('/info-detail/{id}', [AdminController::class, 'infoshow'])->middleware(['auth', 'must-admin']);
Route::get('/info-add', [AdminController::class, 'infocreate'])->middleware(['auth', 'must-admin']);
Route::post('/info', [AdminController::class, 'infostore'])->middleware(['auth', 'must-admin']);
Route::get('/info-edit/{id}', [AdminController::class, 'infoedit'])->middleware(['auth', 'must-admin']);
Route::put('/info/{id}', [AdminController::class, 'infoupdate'])->middleware(['auth', 'must-admin']);
Route::delete('/info-destroy/{id}', [AdminController::class, 'infodestroy'])->middleware(['auth', 'must-admin']);

Route::get('/user-data', [AdminController::class, 'userdata'])->middleware(['auth', 'must-admin']);

Route::get('/profile-admin-index', [AdminController::class, 'profileadminindex']);
Route::get('/profile-admin-edit', [AdminController::class, 'profileadminedit']);

// Halaman Admin Data Pencari Kos

// Route Pemilik Kos
Route::get('/owner', [OwnerController::class, 'owner']);

Route::get('/category-data', [OwnerController::class, 'categoryindex'])->middleware(['auth', 'must-owner']);
Route::get('/category-add', [OwnerController::class, 'categorycreate'])->middleware(['auth', 'must-owner']);
Route::post('/category', [OwnerController::class, 'categorystore'])->middleware(['auth', 'must-owner']);

Route::get('/housing-data', [OwnerController::class, 'homeindex'])->middleware(['auth', 'must-owner']);
Route::get('/housing-add', [OwnerController::class, 'homecreate'])->middleware(['auth', 'must-owner']);
Route::post('/housing', [OwnerController::class, 'homestore'])->middleware(['auth', 'must-owner']);
Route::get('/housing-edit/{id}', [OwnerController::class, 'homeedit'])->middleware(['auth', 'must-owner']);
Route::put('/housing/{id}', [OwnerController::class, 'homeupdate'])->middleware(['auth', 'must-owner']);
Route::delete('/housing-destroy/{id}', [OwnerController::class, 'homedestroy'])->middleware(['auth', 'must-owner']);

Route::get('/bedroom-data', [OwnerController::class, 'bedroomindex'])->middleware(['auth', 'must-owner']);
Route::get('/bedroom-add', [OwnerController::class, 'bedroomcreate'])->middleware(['auth', 'must-owner']);
Route::post('/bedroom', [OwnerController::class, 'bedroomstore'])->middleware(['auth', 'must-owner']);
Route::get('/bedroom-edit/{id}', [OwnerController::class, 'bedroomedit'])->middleware(['auth', 'must-owner']);
Route::put('/bedroom/{id}', [OwnerController::class, 'bedroomupdate'])->middleware(['auth', 'must-owner']);
Route::delete('/bedroom-destroy/{id}', [OwnerController::class, 'bedroomdestroy'])->middleware(['auth', 'must-owner']);

Route::get('/bathroom-data', [OwnerController::class, 'bathroomindex'])->middleware(['auth', 'must-owner']);
Route::get('/bathroom-add', [OwnerController::class, 'bathroomcreate'])->middleware(['auth', 'must-owner']);
Route::post('/bathroom', [OwnerController::class, 'bathroomstore'])->middleware(['auth', 'must-owner']);
Route::get('/bathroom-edit/{id}', [OwnerController::class, 'bathroomedit'])->middleware(['auth', 'must-owner']);
Route::put('/bathroom/{id}', [OwnerController::class, 'bathroomupdate'])->middleware(['auth', 'must-owner']);
Route::delete('/bathroom-destroy/{id}', [OwnerController::class, 'bathroomdestroy'])->middleware(['auth', 'must-owner']);

Route::get('/regulation-data', [OwnerController::class, 'regulationindex'])->middleware(['auth', 'must-owner']);
Route::get('/regulation-detail/{id}', [OwnerController::class, 'regulationshow'])->middleware(['auth', 'must-owner']);
Route::get('/regulation-add', [OwnerController::class, 'regulationcreate'])->middleware(['auth', 'must-owner']);
Route::post('/regulation', [OwnerController::class, 'regulationstore'])->middleware(['auth', 'must-owner']);
Route::get('/regulation-edit/{id}', [OwnerController::class, 'regulationedit'])->middleware(['auth', 'must-owner']);
Route::put('/regulation/{id}', [OwnerController::class, 'regulationupdate'])->middleware(['auth', 'must-owner']);
Route::delete('/regulation-destroy/{id}', [OwnerController::class, 'regulationdestroy'])->middleware(['auth', 'must-owner']);

Route::get('/gallery-data', [OwnerController::class, 'galleryindex'])->middleware(['auth', 'must-owner']);
Route::get('/gallery-add', [OwnerController::class, 'gallerycreate'])->middleware(['auth', 'must-owner']);
Route::post('/gallery', [OwnerController::class, 'gallerystore'])->middleware(['auth', 'must-owner']);
Route::get('/gallery-edit/{id}', [OwnerController::class, 'galleryedit'])->middleware(['auth', 'must-owner']);
Route::put('/gallery/{id}', [OwnerController::class, 'galleryupdate'])->middleware(['auth', 'must-owner']);
Route::delete('/gallery-destroy/{id}', [OwnerController::class, 'gallerydestroy'])->middleware(['auth', 'must-owner']);

// route transaction
Route::get('/transaction-data', [OwnerController::class, 'transactionindex']);
Route::get('/transaction-show/{id}', [OwnerController::class, 'transactionshow']);
Route::get('/transaction-edit/{id}', [OwnerController::class, 'transactionedit']);
Route::put('/transaction-update/{id}', [OwnerController::class, 'transactionupdate']);

// Halaman Pesanan Kos Owner
// Route::get('/order', [OwnerController::class, 'order']);
// Route::get('/status_order/{id}', [OwnerController::class, 'status']);
// Route::put('/transaction/{id}', [OwnerController::class, 'transaction']); // update status di transaksi => pencari kos

Route::get('/location-data', [OwnerController::class, 'locationindex']);
Route::get('/location-add', [OwnerController::class, 'locationcreate']);
Route::post('/location', [OwnerController::class, 'locationstore']);
Route::get('/location-edit/{id}', [OwnerController::class, 'locationedit']);
Route::put('/location/{id}', [OwnerController::class, 'locationupdate']);
Route::delete('/location-destroy/{id}', [OwnerController::class, 'locationdestroy']);

Route::post('/pemesanan/{id}', [BookingController::class, 'pemesananupdate']);
// Create Data
// Route::post('/info-pemesanan', [BookingController::class, 'orderstore']);
// Create Data
Route::get('/post', [BookingController::class, 'bookingstore']);

/* Route Pencari Kos */

// Dashboard Finder
Route::get('/finder', [FinderController::class, 'finder']);
Route::get('/profile-finder-index', [FinderController::class, 'profilefinderindex']);
Route::get('/profile-finder-edit/{id}/edit', [FinderController::class, 'profilefinderedit']);
Route::put('/profile-finder-update/{id}', [FinderController::class, 'profilefinderupdate']);

// Halaman Utama Finder
Route::get('/beranda', [FinderController::class, 'berandakos']);
Route::get('/detail-properti/{nama}', [FinderController::class, 'properti']);
Route::get('/list-kos', [FinderController::class, 'listkos']);
Route::get('/berita-detail/{judul}', [FinderController::class, 'artikelshow']);

// Rute Kos Panorama
Route::get('/map-1', [FinderController::class, 'lokasi_1']);
Route::get('/map-2', [FinderController::class, 'lokasi_2']);
Route::get('/map-3', [FinderController::class, 'lokasi_3']);
Route::get('/map-4', [FinderController::class, 'lokasi_4']);
Route::get('/map-5', [FinderController::class, 'lokasi_5']);

Route::get('/rute', [FinderController::class, 'rute']);

// Halaman Pemesanan Finder
// Route::post('/add_booking/{id}', [FinderController::class, 'add_booking'])->middleware(['auth', 'must-finder']);
// Route::get('/show_booking', [FinderController::class, 'show_booking'])->middleware(['auth', 'must-finder']);
// Route::get('/remove_booking/{id}', [FinderController::class, 'remove_booking'])->middleware(['auth', 'must-finder']);
// Route::get('/cash_order', [FinderController::class, 'cash_order'])->middleware(['auth', 'must-finder']);
// Route::get('/transaction', [FinderController::class, 'transaction'])->middleware(['auth', 'must-finder']);

Route::get('/detail-order', [FinderController::class, 'detailorder']);

// Awal Checkout
Route::post('/checkout/{id}', [FinderController::class, 'process'])->name('checkout_process');

Route::get('/checkout/{id}', [FinderController::class, 'checkoutindex'])
    ->name('checkout');

Route::post('/checkout/create/{detail_id}', [FinderController::class, 'create'])
    ->name('checkout-create');

// Route::post('/checkout/create/{detail_id}', [FinderController::class, 'store'])->name('checkout-create');

// Route::post('/upload/create/{detail_id}', [FinderController::class, 'store'])
//     ->name('upload-create');

// Route::get('/upload-image/{id}', [FinderController::class, 'images'])->name('upload.image');

Route::get('/checkout/remove/{detail_id}', [FinderController::class, 'remove'])
    ->name('checkout-remove');

// mengganti status
Route::get('/checkout/confirm/{detail_id}', [FinderController::class, 'success'])
    ->name('checkout-success');

// Akhir Checkout

// Halaman Finder Lainnya
Route::get('/about', [FinderController::class, 'aboutkos']);
Route::get('/support-center', [FinderController::class, 'helpkos']);

Route::get('/search', function () {
    return view('search');
});
