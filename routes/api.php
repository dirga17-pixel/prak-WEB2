<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;

// Route untuk membuat Kategori Baru
Route::post('/categories', [CategoryController::class, 'store']);

// Route untuk mengambil semua Item beserta Kategorinya
Route::get('/items', [ItemController::class, 'index']);

// Route untuk membuat Item baru
Route::post('/items', [ItemController::class, 'store']);