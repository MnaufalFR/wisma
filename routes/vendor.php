<?php
// Tambahkan di routes/web.php:  require __DIR__.'/vendor.php';

use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    // Pendaftaran multi-step
    Route::get('daftar/{step?}', [VendorController::class, 'register'])->whereNumber('step')->name('register');
    Route::post('daftar/1', [VendorController::class, 'step1'])->name('register.step1');
    Route::post('daftar/2', [VendorController::class, 'step2'])->name('register.step2');
    Route::post('daftar/3', [VendorController::class, 'step3'])->name('register.step3');

    // Dashboard (aktif setelah approved)
    Route::get('/', [VendorController::class, 'dashboard'])->name('dashboard');

    // CRUD tipe kamar
    Route::get('kamar', [VendorController::class, 'rooms'])->name('rooms.index');
    Route::post('kamar', [VendorController::class, 'storeRoom'])->name('rooms.store');
    Route::put('kamar/{room}', [VendorController::class, 'updateRoom'])->name('rooms.update');
    Route::delete('kamar/{room}', [VendorController::class, 'destroyRoom'])->name('rooms.destroy');

    // Pesanan masuk
    Route::get('pesanan', [VendorController::class, 'bookings'])->name('bookings.index');
    Route::patch('pesanan/{booking}/pembayaran', [VendorController::class, 'updatePayment'])->name('bookings.payment');

    // Live chat
    Route::get('chat/{customer?}', [VendorController::class, 'chat'])->whereNumber('customer')->name('chat');
    Route::get('chat/{customer}/pesan', [VendorController::class, 'chatMessages'])->whereNumber('customer')->name('chat.messages');
    Route::post('chat/{customer}', [VendorController::class, 'chatReply'])->whereNumber('customer')->name('chat.reply');
});
