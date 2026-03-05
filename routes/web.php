<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // หน้าหลัก Dashboard
    Route::get('/dashboard', [MenuController::class, 'index'])->name('dashboard');
    
    // --- ระบบเมนู (ฝั่งซ้ายของ Modal) ---
    Route::post('/menus/store', [MenuController::class, 'store'])->name('menus.store');
    Route::delete('/menus/{id}', [MenuController::class, 'destroy'])->name('menus.destroy');

    // --- ระบบจัดการสต็อก (ฝั่งขวาของ Modal) ---
    Route::post('/stocks/update', [StockController::class, 'update'])->name('stocks.update');
    Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');
    
    // --- ระบบจัดการออเดอร์และการขาย ---
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/sales/summary', [OrderController::class, 'summary'])->name('sales.summary');

    // ระบบโปรไฟล์ (มาตรฐาน Laravel)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';