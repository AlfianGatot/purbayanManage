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
        Route::match(['put','patch'],'/{tour:slug}', [TourController::class, 'update'])->name('update');
        Route::delete('/{tour:slug}', [TourController::class, 'destroy'])->name('destroy');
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

    // Event Routes (perbaiki penamaan & binding)
    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
        Route::get('/{event:slug}/edit', [EventController::class, 'edit'])->name('edit');
        Route::match(['put','patch'],'/{event:slug}', [EventController::class, 'update'])->name('update');
        Route::delete('/{event:slug}', [EventController::class, 'destroy'])->name('destroy');
    });

    // Kerajinan (pakai slug)
    Route::prefix('kerajinan')->name('kerajinan.')->group(function () {
        Route::get('/create', [KerajinanController::class, 'create'])->name('create');
        Route::post('/store', [KerajinanController::class, 'store'])->name('store');
        Route::get('/{slug}', [KerajinanController::class, 'show'])->name('show');
        Route::get('/{slug}/edit', [KerajinanController::class, 'edit'])->name('edit');
        Route::match(['put','patch'],'/{slug}', [KerajinanController::class, 'update'])->name('update');
        Route::delete('/{slug}', [KerajinanController::class, 'destroy'])->name('destroy');
    });

    // Tour Guide Routes (rapikan + tambah route 'all')
    Route::prefix('tourguide')->name('tourguide.')->group(function () {
        Route::get('/', [TourGuideController::class, 'index'])->name('index');
        Route::get('/all', [TourGuideController::class, 'all'])->name('all');
        Route::get('/create', [TourGuideController::class, 'create'])->name('create');
        Route::post('/', [TourGuideController::class, 'store'])->name('store');
        Route::get('/{tourguide}', [TourGuideController::class, 'show'])->name('show');
        Route::get('/{tourguide}/edit', [TourGuideController::class, 'edit'])->name('edit');
        Route::put('/{tourguide}', [TourGuideController::class, 'update'])->name('update');
        Route::delete('/{tourguide}', [TourGuideController::class, 'destroy'])->name('destroy');
    });
});
