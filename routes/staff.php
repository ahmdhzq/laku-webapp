<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\Staff\DapurController;
use App\Http\Controllers\Staff\KasirController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('role:kasir,owner')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::post('/pesanan/{order}/konfirmasi', [KasirController::class, 'confirm'])->name('confirm');
        Route::post('/pesanan/{order}/batal', [KasirController::class, 'cancel'])->name('cancel');
        Route::post('/pesanan/{order}/selesai', [KasirController::class, 'complete'])->name('complete');
    });

    Route::get('/dapur', [DapurController::class, 'index'])->middleware('role:dapur,owner')->name('dapur.index');
    Route::post('/dapur/pesanan/{order}/siap', [DapurController::class, 'ready'])
        ->middleware('role:dapur,kasir,owner')
        ->name('dapur.ready');

    // Fase 2: pemilik warung.
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::post('/menu/{menu}/toggle', [Owner\MenuController::class, 'toggle'])->name('menu.toggle');
        Route::resource('menu', Owner\MenuController::class)->except('show');

        Route::get('/jam-buka', [Owner\OpeningHoursController::class, 'edit'])->name('hours.edit');
        Route::put('/jam-buka', [Owner\OpeningHoursController::class, 'update'])->name('hours.update');

        Route::get('/pengaturan', [Owner\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [Owner\SettingsController::class, 'update'])->name('settings.update');

        Route::resource('staf', Owner\StaffController::class)
            ->only(['index', 'store', 'destroy'])
            ->names('staff')
            ->parameters(['staf' => 'user']);
    });

    // Fase 3: admin platform.
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('warung', Admin\UmkmController::class)
            ->names('umkm')
            ->parameters(['warung' => 'umkm']);
    });
});
