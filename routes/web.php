<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ObatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('obat.index');
});

Route::resource('kategori', KategoriController::class)->parameters([
    'kategori' => 'id_kategori',
]);

Route::resource('obat', ObatController::class)->parameters([
    'obat' => 'id_obat',
]);