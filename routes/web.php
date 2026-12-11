<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

// halaman utama: daftar karyawan
Route::get('/', [PegawaiController::class, 'index'])->name('home');

// halaman form tambah pegawai
Route::get('/pegawai/tambah', [PegawaiController::class, 'createView'])->name('pegawai.createView');

// proses simpan pegawai baru
Route::post('/pegawai', [PegawaiController::class, 'create'])->name('pegawai.create');
