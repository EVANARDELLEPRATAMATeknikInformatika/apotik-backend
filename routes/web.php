<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\Artisan;

Route::get('/buka-gudang-db', function () {
    Artisan::call('migrate:fresh', ['--seed' => true]);
    return '🎉 Selamat! Database MySQL di Railway Berhasil Dibuat dan Diisi Data Seeder Obat!';
});