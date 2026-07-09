<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Untuk sekarang baru halaman beranda (frontend statis dengan data dummy).
| Nanti tinggal tambahkan route detail event, checkout, login, dst.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
