<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return ('halo laravel');
});

Route::get('/about', function () {
    return ('halo saya about dari laravel');
});

Route::get('/halo',[HaloController::class,'index']);

Route::get('/buku',[BukuController::class,'index'])->name('buku.index');
Route::post('/buku',[BukuController::class,'store'])->name('buku.store');