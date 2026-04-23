<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\barangController;

Route::get('/', function () {
    return view('welcome');
})->name('Awal');


Route::get('/tes', function () {
    echo "Hello World";
})->name('Hello');


Route::get('/show/{id}', function ($id) {
    echo "Nilai Parameter adalah";
})->name('Show');

Route::get('/balik', function () {
    echo "<a href='".route('Awal')."'>Balik</a>";
})->name('Balik');


Route::get('/barang', [barangController::class, 'index']
)->name('barang');