<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeocacheController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/geocaches/{geocache}/check', [GeocacheController::class, 'check'])->name('geocaches.check');
Route::post('/geocaches/{geocache}/check', [GeocacheController::class, 'checkAttempt'])->name('geocaches.check.attempt');
Route::get('/geocaches/{geocache}/image', [GeocacheController::class, 'image'])->name('geocache.image');

Route::middleware('auth')->group(function () {
    Route::resource('geocaches', GeocacheController::class)
    -> parameters(['geocaches' => 'geocache']);
});
