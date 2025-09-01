<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BangunRuangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [BangunRuangController::class, 'index'])->name('home');
Route::post('/hitung', [BangunRuangController::class, 'hitung'])->name('hitung');
