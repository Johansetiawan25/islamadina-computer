<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengirimanController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// Katalog Publik
Route::get('/', [KatalogController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('produk.show');

// Login Pelanggan (keluarkan dari guest:web)
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login']);

// Autentikasi Tamu Pelanggan (terpisah dari sesi admin)
Route::middleware('guest:web')->group(function () {
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);

    Route::get('/auth/google', [CustomerAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [CustomerAuthController::class, 'handleGoogleCallback']);
});

// Autentikasi Tamu Admin (terpisah dari sesi pelanggan)
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/masuk', [AdminAuthController::class, 'showLogin'])->name('admin.masuk');
    Route::post('/admin/masuk', [AdminAuthController::class, 'login'])->name('admin.masuk.post');
});

// Verifikasi Email & Logout Pelanggan
Route::middleware('auth:web')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    Route::get('/email/verify', [CustomerAuthController::class, 'verifyNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [CustomerAuthController::class, 'verifyEmail'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/email/verification-notification', [CustomerAuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Fitur Pelanggan Terverifikasi (Keranjang, Checkout, Pesanan & Bayar)
Route::middleware(['auth:web', 'verified'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/cek-ongkir', [CheckoutController::class, 'cekOngkir'])
        ->name('checkout.cek-ongkir');
    Route::get('/checkout/cari-area', [CheckoutController::class, 'cariArea'])
        ->name('checkout.cari-area');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/bayar', [PaymentController::class, 'pay'])->name('payment.pay');
});

// Portal Admin
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::post('/keluar', [AdminAuthController::class, 'logout'])->name('keluar');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['show', 'create', 'edit']);
    Route::resource('produk', ProdukController::class)->except(['show']);

    // Pesanan Admin
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.status');

    // Pengiriman Admin
    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');
    Route::post('/pengiriman/{pesanan}/biteship', [PengirimanController::class, 'prosesBiteship'])->name('pengiriman.biteship');
    Route::post('/pengiriman/{pesanan}/sync', [PengirimanController::class, 'sinkronResi'])->name('pengiriman.sync');
    Route::patch('/pengiriman/{pesanan}/resi', [PengirimanController::class, 'updateResi'])->name('pengiriman.resi');
    Route::patch('/pengiriman/{pesanan}/selesai', [PengirimanController::class, 'tandaiSelesai'])->name('pengiriman.selesai');
    Route::get('/pengiriman/{pesanan}/label', [PengirimanController::class, 'cetakLabel'])->name('pengiriman.label');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export');
});

// Webhook Midtrans (di luar auth & verified)
Route::post('/midtrans/webhook', [PaymentController::class, 'callback'])->name('payment.callback');