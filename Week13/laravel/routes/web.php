<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1><b>Hello, World!</b></h1>';
});

// Tutorial 1: route dengan closure, lalu route ke controller
Route::get('/halo', function () {
    return 'Halo, bro';
});
Route::get('/halo-juga', [SiteController::class, 'haloJuga']);

// Tutorial 2: form registrasi
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
