<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/contact', [PageController::class, 'kontak'])->name('kontak');
Route::get('/layanan/{slug}', [PageController::class, 'layanan'])->name('layanan');
