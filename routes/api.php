<?php
// filepath: routes/api.php

use App\Http\Controllers\Api\ProdukApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes untuk Produk
Route::prefix('v1')->group(function () {
    
    // Daftar produk dengan filter kategori
    // GET /api/v1/produk?kategori=tour&limit=10&page=1
    Route::get('/produk', [ProdukApiController::class, 'index']);
    
    // Detail produk berdasarkan kategori dan slug
    // GET /api/v1/produk/tour/wisata-bromo
    Route::get('/produk/{kategori}/{slug}', [ProdukApiController::class, 'show']);
    
    // Daftar kategori yang tersedia
    // GET /api/v1/kategori
    Route::get('/kategori', [ProdukApiController::class, 'categories']);
});