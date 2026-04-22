<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/service/cetak-pdf', [ServiceController::class, 'cetakPdf'])->name('service.cetak-pdf');
    Route::get('/pelanggan/cetak-pdf', [PelangganController::class, 'cetakPdf'])->name('pelanggan.cetak-pdf');
    Route::get('/member/cetak-pdf', [MemberController::class, 'cetakPdf'])->name('member.cetak-pdf');
    Route::get('/transaksi/cetak-pdf', [TransaksiController::class, 'cetakPdf'])->name('transaksi.cetak-pdf');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('service',ServiceController::class);
    Route::resource('pelanggan',PelangganController::class);
    Route::resource('member',MemberController::class);
    Route::resource('transaksi', TransaksiController::class);
    
    
    
});

require __DIR__.'/auth.php';
