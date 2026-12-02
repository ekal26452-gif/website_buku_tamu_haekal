<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'check-in.create')->name('home');
Route::view('/check-in', 'check-in.create')->name('check-in.create');
Route::post('/check-in', [GuestController::class, 'checkIn'])->name('check-in.store');

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/check-out', [GuestController::class, 'checkOutIndex'])->name('guests.check-out.index');
    Route::post('/guests/{guest}/check-out', [GuestController::class, 'checkOut'])->name('guests.check-out');

    Route::get('/guests/export', [GuestController::class, 'export'])->name('guests.export');
    Route::get('/guests/report', [GuestController::class, 'report'])->name('guests.report');

    Route::resource('/guests', GuestController::class);
});

require __DIR__.'/settings.php';
