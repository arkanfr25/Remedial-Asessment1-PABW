<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('lowongan', LowonganController::class);
});

Route::middleware(['auth', 'role:pelamar'])->group(function () {
    Route::resource('lamaran', LamaranController::class);
});
Route::resource('lamaran', LamaranController::class);
