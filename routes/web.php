<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CapsuleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/vault', [CapsuleController::class, 'index'])->name('vault');
    Route::get('/capsules/create', [CapsuleController::class, 'create'])->name('capsules.create');
    Route::post('/capsules', [CapsuleController::class, 'store'])->name('capsules.store');
});

Route::get('/capsule/{shareCode}', [CapsuleController::class, 'showShared'])->name('capsules.shared');
