<?php

use App\http\controllers\ProdukController;

Route::get('/halo', function () {

    $nama = "Kanisa";
    $kelas = "XII PPG C";

    return view('halo', compact('nama', 'kelas'));
});

Route::get('/produk', [ProdukController::class, 'list']);