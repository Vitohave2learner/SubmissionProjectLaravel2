<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);


Route::get('/peminjaman/innerJson', [PeminjamanController::class, 'innerJson']);
Route::get('/peminjaman/leftJson', [PeminjamanController::class, 'leftJson']);
Route::get('/peminjaman/relasiJson', [PeminjamanController::class, 'relasiJson']);
Route::get('/peminjaman/aktifJson', [PeminjamanController::class, 'aktifJson']);
Route::get('/peminjaman/jumlahJson', [PeminjamanController::class, 'jumlahJson']);