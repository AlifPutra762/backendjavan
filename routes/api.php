<?php

use App\Http\Controllers\Api\PenggunaController;
use Illuminate\Support\Facades\Route;


Route::get('/index', [PenggunaController::class, 'index']);
Route::get('/show/{id}', [PenggunaController::class, 'show']);
Route::post('/store', [PenggunaController::class, 'store']);
Route::put('/update/{id}', [PenggunaController::class, 'update']);
Route::delete('/destroy/{id}', [PenggunaController::class, 'destroy']);
