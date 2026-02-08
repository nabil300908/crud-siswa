<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController; // ← penting, tambahkan ini!

Route::get('/form', function () {
    return view('form');
});

Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
// ← tambahkan route ini!