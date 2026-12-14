<?php

use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\LandingController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ScanController;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\Customer\TicketController;
use App\Http\Controllers\Customer\UmkmController;
use Illuminate\Support\Facades\Route;

// Pelanggan tamu (tanpa login). Lihat docs/ARCHITECTURE.md bagian 3.
Route::middleware('guest.token')->group(function () {
    Route::get('/welcome', LandingController::class)->name('landing');
    Route::get('/', HomeController::class)->name('home');
    Route::get('/scan', ScanController::class)->name('scan');
    Route::get('/cari', SearchController::class)->name('search');

    Route::get('/w/{umkm:slug}', [UmkmController::class, 'show'])->name('umkm.show');
    Route::post('/w/{umkm:slug}/pesan', [OrderController::class, 'store'])
        ->middleware('throttle:order-store')
        ->name('order.store');

    Route::get('/pesanan/{order:ulid}', [OrderController::class, 'show'])->name('order.show');
    Route::get('/pesanan/{order:ulid}/status', [OrderController::class, 'status'])->name('order.status');
    Route::post('/pesanan/{order:ulid}/batal', [OrderController::class, 'cancel'])->name('order.cancel');

    Route::get('/tiket', [TicketController::class, 'index'])->name('tickets.index');
});
