<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('pegawai', PegawaiController::class)->only(['index', 'show']);

Route::get('absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
Route::resource('absensi', AbsensiController::class)->only(['index']);
