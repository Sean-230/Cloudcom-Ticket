<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\SupabaseAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'create'])->name('home');
Route::get('/tickets', [TicketController::class, 'create'])->name('tickets.create');

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::get('/register', [AuthController::class, 'show'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(SupabaseAuth::class)->group(function () {
    Route::post('/tickets/register', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/my-orders', [OrderController::class, 'mine'])->name('orders.mine');
});

Route::middleware(SupabaseAuth::class . ':admin')->group(function () {
    Route::get('/admin', [OrderController::class, 'admin'])->name('orders.admin');
    // Quick route to test SMTP mail sending from browser
    Route::get('/test-email', [TicketController::class, 'sendTestEmail'])->name('email.test');
});
