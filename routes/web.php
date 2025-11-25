<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KerajinanController;
use App\Http\Controllers\TourGuideController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// ==================================================================
// --- 1. AUTHENTICATION ROUTES ---
// ==================================================================

// Authentication Routes (GUNAKAN INI SAJA)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 

// Root route redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Kategori
    Route::view('/kategori', 'kategori')->name('kategori');
    
    // Daftar Produk - Menu terpisah dari dashboard
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/{kategori}/{slug}', [ProdukController::class, 'show'])->name('produk.show'); // 👈 Tambahkan ini

    // Tambah Produk (Form Statis)
    Route::view('/tambah/tour', 'tambah-tour')->name('tambah.tour');
    Route::view('/tambah/kerajinan', 'tambah-kerajinan')->name('tambah.kerajinan');
    Route::view('/tambah/event', 'tambah-event')->name('tambah.event');
    Route::view('/tambah/kuliner', 'tambah-kuliner')->name('tambah.kuliner');

    // Tour Routes
    Route::prefix('tour')->name('tour.')->group(function () {
        Route::get('/create', [TourController::class, 'create'])->name('create');
        Route::post('/store', [TourController::class, 'store'])->name('store');
        Route::get('/{tour:slug}', [TourController::class, 'show'])->name('show');
        Route::get('/{tour:slug}/edit', [TourController::class, 'edit'])->name('edit');
        Route::put('/{tour}', [TourController::class, 'update'])->name('update');
        Route::delete('/{tour}', [TourController::class, 'destroy'])->name('destroy');
    });

    // Kuliner Routes
    Route::prefix('kuliner')->name('kuliner.')->group(function () {
        Route::get('/create', [KulinerController::class, 'create'])->name('create');
        Route::post('/store', [KulinerController::class, 'store'])->name('store'); // 👈 Route ini yang akan dipanggil
        Route::get('/{kuliner:slug}', [KulinerController::class, 'show'])->name('show');
        Route::get('/{kuliner:slug}/edit', [KulinerController::class, 'edit'])->name('edit');
        Route::put('/{kuliner}', [KulinerController::class, 'update'])->name('update');
        Route::delete('/{kuliner}', [KulinerController::class, 'destroy'])->name('destroy');
    });

    // Event Routes
    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/create', [EventController::class, 'create'])->name('event.create');
        Route::post('/', [EventController::class, 'store'])->name('event.store');
        Route::get('/{slug}', [EventController::class, 'show'])->name('event.show'); // TAMBAHKAN INI
        Route::get('/{slug}/edit', [EventController::class, 'edit'])->name('event.edit');
        
        // PERBAIKI: Gunakan PUT/PATCH dengan slug binding
        Route::put('/{slug}', [EventController::class, 'update'])->name('event.update');
        Route::patch('/{slug}', [EventController::class, 'update'])->name('event.update.patch');
        
        Route::delete('/{slug}', [EventController::class, 'destroy'])->name('event.destroy');
    });

    // Kerajinan Routes
    Route::prefix('kerajinan')->name('kerajinan.')->group(function () {
        Route::get('/create', [KerajinanController::class, 'create'])->name('create');
        Route::post('/store', [KerajinanController::class, 'store'])->name('store');
        Route::get('/{kerajinan:slug}', [KerajinanController::class, 'show'])->name('show');
        Route::get('/{kerajinan:slug}/edit', [KerajinanController::class, 'edit'])->name('edit');
        Route::put('/{kerajinan}', [KerajinanController::class, 'update'])->name('update');
        Route::delete('/{kerajinan}', [KerajinanController::class, 'destroy'])->name('destroy');
    });

    // Tour Guide Routes
    Route::get('/tourguide', [TourGuideController::class, 'index'])->name('tourguide.index');
    Route::get('/tourguide/create', [TourGuideController::class, 'create'])->name('tourguide.create');
    Route::post('/tourguide', [TourGuideController::class, 'store'])->name('tourguide.store');
    Route::get('/tourguide/{tourguide}', [TourGuideController::class, 'show'])->name('tourguide.show');
    Route::get('/tourguide/{tourguide}/edit', [TourGuideController::class, 'edit'])->name('tourguide.edit');
    Route::put('/tourguide/{tourguide}', [TourGuideController::class, 'update'])->name('tourguide.update');
    Route::delete('/tourguide/{tourguide}', [TourGuideController::class, 'destroy'])->name('tourguide.destroy');

});

// Routes untuk Produk (umum)
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{kategori}/{slug}', [ProdukController::class, 'show'])->name('produk.show');

// Routes untuk Event
Route::prefix('event')->group(function () {
    Route::get('/create', [EventController::class, 'create'])->name('event.create');
    Route::post('/', [EventController::class, 'store'])->name('event.store');
    Route::get('/{slug}', [EventController::class, 'show'])->name('event.show'); // TAMBAHKAN INI
    Route::get('/{slug}/edit', [EventController::class, 'edit'])->name('event.edit');
    Route::put('/{slug}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/{slug}', [EventController::class, 'destroy'])->name('event.destroy');
});
