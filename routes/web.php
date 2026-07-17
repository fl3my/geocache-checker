<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeocacheController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/geocaches/{geocache}/check', [GeocacheController::class, 'check'])->name('geocaches.check');
Route::post('/geocaches/{geocache}/check', [GeocacheController::class, 'checkAttempt'])->name('geocaches.check.attempt');
Route::get('/geocaches/{geocache}/image', [GeocacheController::class, 'image'])->name('geocache.image');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    }) -> name('home');

    Route::resource('geocaches', GeocacheController::class)
    -> parameters(['geocaches' => 'geocache']);
});
