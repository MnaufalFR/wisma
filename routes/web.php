<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController,WismaController,BookingController,ChatController,AuthController,AdminController};
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/wisma/{wisma}',[WismaController::class,'show'])->name('wisma.show');
Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.store');
Route::get('/register',[AuthController::class,'registerForm'])->name('register');
Route::post('/register',[AuthController::class,'register'])->name('register.store');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',function(){return match(auth()->user()->role){'admin'=>redirect()->route('admin.dashboard'),'vendor'=>redirect()->route('vendor.dashboard'),default=>redirect()->route('user.dashboard')};})->name('dashboard');
 Route::get('/akun',fn()=>view('user.dashboard'))->name('user.dashboard');
 Route::post('/wisma/{wisma}/chat',[ChatController::class,'store'])->name('chat.store');
 Route::get('/wisma/{wisma}/pesan',[BookingController::class,'create'])->name('booking.create');
 Route::post('/wisma/{wisma}/pesan',[BookingController::class,'store'])->name('booking.store');
 Route::get('/pesanan',[BookingController::class,'index'])->name('booking.index');
 Route::get('/pesanan/{booking:code}/bayar',[BookingController::class,'payment'])->name('booking.payment');
 Route::post('/pesanan/{booking:code}/bayar',[BookingController::class,'pay'])->name('booking.pay');
 Route::get('/pesanan/{booking:code}/tiket',[BookingController::class,'ticket'])->name('booking.ticket');
});
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
 Route::get('/wisma',[AdminController::class,'wismaIndex'])->name('wisma.index');
 Route::post('/wisma/{wisma}/approve',[AdminController::class,'approve'])->name('wisma.approve');
 Route::post('/wisma/{wisma}/reject',[AdminController::class,'reject'])->name('wisma.reject');
 Route::get('/wisma/{wisma}/dokumen/{jenis}',[AdminController::class,'dokumen'])->whereIn('jenis',['ktp','izin'])->name('wisma.dokumen');
 Route::get('/transaksi',[AdminController::class,'transaksiIndex'])->name('transaksi.index');
});
require __DIR__.'/vendor.php';
