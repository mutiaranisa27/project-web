<?php

use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('index');
});

Route::get('/profil', [ProfilController::class, 'index']);

Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index']);

Route::get('/galeri', [GaleriController::class, 'index']);

Route::get('/kontak', [KontakController::class, 'index']);

Route::post('/pesan', [KontakController::class,'store']);