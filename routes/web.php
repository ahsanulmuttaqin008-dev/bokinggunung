<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/scan', [AdminController::class, 'scan'])->name('admin.scan');
    Route::post('/admin/booking/{id}/complete', [AdminController::class, 'complete'])->name('admin.booking.complete');
    Route::delete('/admin/booking/{id}', [AdminController::class, 'destroy'])->name('admin.booking.destroy');
});

Route::middleware(['auth', 'role:pendaki'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::post('/user/book', [UserController::class, 'book'])->name('user.book');
    Route::get('/user/ticket/{id}', [UserController::class, 'ticket'])->name('user.ticket');
    Route::delete('/user/booking/{id}', [UserController::class, 'destroy'])->name('user.booking.destroy');
});
