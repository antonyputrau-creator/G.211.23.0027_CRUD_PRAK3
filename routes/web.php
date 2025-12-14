<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController; // Akan digunakan nanti

/* Halaman Statis */
Route::get('/', [HomeController::class, 'home']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/contact', [HomeController::class, 'contact']);

/* CRUD Mahasiswa (Bagian 2) */
Route::resource('mahasiswa', MahasiswaController::class);   