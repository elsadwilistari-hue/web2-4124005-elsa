<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route baru – wajib ditambahkan!

Route::get('/perkenalan', function () {

    return '<h1>Halo! Nama saya Web 2 Elsa</h1>

            <p>NIM: 4124005 | Prodi: Sistem Informasi</p>

            <p>Saya siap belajar Laravel! 🚀</p>';

});
