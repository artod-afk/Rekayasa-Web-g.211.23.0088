<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// KATEGORI
Route::post('/kategori/create', [KategoriController::class, 'create'])->middleware('auth:sanctum');
Route::get('/kategori/read', [KategoriController::class, 'read'])->middleware('auth:sanctum');
Route::get('/kategori/read/{id}', [KategoriController::class, 'readById'])->middleware('auth:sanctum');
Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/kategori/delete/{id}', [KategoriController::class, 'delete'])->middleware('auth:sanctum');

// PELANGGAN
Route::post('/pelanggan/create', [PelangganController::class, 'create'])->middleware('auth:sanctum');
Route::get('/pelanggan/read', [PelangganController::class, 'read'])->middleware('auth:sanctum');
Route::get('/pelanggan/read/{id}', [PelangganController::class, 'readById'])->middleware('auth:sanctum');
Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'delete'])->middleware('auth:sanctum');

// PRODUK
Route::post('/produk/create', [ProdukController::class, 'create'])->middleware('auth:sanctum');
Route::get('/produk/read', [ProdukController::class, 'read'])->middleware('auth:sanctum');
Route::get('/produk/read/{id}', [ProdukController::class, 'readById'])->middleware('auth:sanctum');
Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/produk/delete/{id}', [ProdukController::class, 'delete'])->middleware('auth:sanctum');
