<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', [ProdukController::class, 'index'])->name('index.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('index.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('index.store');
Route::get('/produk/edit{id}', [ProdukController::class, 'edit'])->name('index.edit');
Route::put('/produk/update{id}', [ProdukController::class, 'update'])->name('index.update');
Route::get('/produk/show/{id}', [ProdukController::class, 'show'])->name('index.show');

// Pastikan baris di bawah ini ada dan tidak typo:
Route::delete('/produk/delete{id}', [ProdukController::class, 'destroy'])->name('index.destroy');