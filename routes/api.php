<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjadwalanController;

Route::get('/check', function () {
    return response()->json(['message' => 'API Connected']);
});

// Jadwal Otomatis (Algoritma Genetika)
Route::match(['get', 'post'], '/generate-jadwal', [PenjadwalanController::class, 'generate']);

// Jadwal Manual (Input oleh Kaprodi)
Route::match(['get', 'post'], '/manual-jadwal', [PenjadwalanController::class, 'manual']);

// Konfirmasi Jadwal
Route::match(['get', 'post'], '/konfirmasi-jadwal', [PenjadwalanController::class, 'konfirmasi']);
