<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\OrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/clusters', [PackageController::class, 'showClusters'])->name('packages.clusters');
Route::get('/cluster/{cluster}', [PackageController::class, 'showPackages'])->name('packages.show');
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

// Order
Route::middleware('auth')->group(function () {
    Route::get('/order/{package_id}', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
});
use App\Http\Controllers\DashboardController;

// Tambahkan ini di bawah route lain
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])
     ->middleware(['auth', 'verified'])
     ->name('dashboard');
     // 1. Tampilkan halaman pembelian
Route::get('/order/{package_id}', [OrderController::class, 'create'])
    ->name('order.create')
    ->middleware('auth');

// 2. Proses pembelian
Route::post('/order', [OrderController::class, 'store'])
    ->name('order.store')
    ->middleware('auth');
//Auth (otomatis dari Breeze)
require __DIR__.'/auth.php';