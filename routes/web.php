<?php

use Illuminate\Support\Facades\Route;
use Laravel\WorkOS\Http\Middleware\ValidateSessionWithWorkOS;
use App\Http\Controllers\MahasiswaController;

Route::view('/', 'welcome')->name('home');

Route::middleware([
    'auth',
    ValidateSessionWithWorkOS::class,
])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('/mahasiswa', function () {
        return "Halaman Mahasiswa";
    });

    Route::get('/form-mahasiswa', [MahasiswaController::class, 'create']);
    Route::post('/form-mahasiswa', [MahasiswaController::class, 'store']);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
