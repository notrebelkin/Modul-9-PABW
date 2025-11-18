<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LokasiController;

Route::get('/posts',        [PostController::class, 'index']);
Route::post('/posts',       [PostController::class, 'store']);
Route::get('/posts/{id}',   [PostController::class, 'show']);
Route::put('/posts/{id}',   [PostController::class, 'update']);
Route::delete('/posts/{id}',[PostController::class, 'destroy']);

Route::get('/lokasi',        [LokasiController::class, 'index']);
Route::post('/lokasi',       [LokasiController::class, 'store']);
Route::get('/lokasi/{id}',   [LokasiController::class, 'show']);
Route::put('/lokasi/{id}',   [LokasiController::class, 'update']);
Route::delete('/lokasi/{id}',[LokasiController::class, 'destroy']);
