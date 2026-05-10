<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;

Route::get('/', [QrCodeController::class, 'index']);
Route::post('/simpan', [QrCodeController::class, 'simpan']);
Route::get('/riwayat', [QrCodeController::class, 'riwayat']);
Route::get('/hapus/{id}', [QrCodeController::class, 'hapus']);