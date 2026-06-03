<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::resource('dosen', DosenController::class);
Route::resource('ruangan', RuanganController::class);
