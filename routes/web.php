<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesertaController;

Route::get('/', [PesertaController::class, 'index']);

Route::post('/store', [PesertaController::class, 'store'])->name('store');

Route::get('/hapus/{id}', [PesertaController::class, 'hapus']);

Route::get('/reset', [PesertaController::class, 'reset']);

Route::get('/kabko/{id}', [PesertaController::class, 'kabko']);

Route::get('/edit/{id}', [PesertaController::class, 'edit']);

Route::post('/update/{id}', [PesertaController::class, 'update'])->name('update');