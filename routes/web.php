<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatMedisController;

// Redirect halaman awal ke index alat medis
Route::get('/', function () {
    return redirect()->route('alat-medis.index');
});

// Route resource lengkap otomatis (index, create, store, show, edit, update, destroy)
Route::resource('alat-medis', AlatMedisController::class);
