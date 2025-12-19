<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kampung Wisata Purbayan</title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header-dashboard/> 

    <div class="hero-section">
        <div class="hero-overlay"></div>
        <img src="{{ asset('images/backgroundhero.png') }}" alt="Background Image" class="hero-background-image">
        <div class="hero-content">
            <h1>Selamat Datang, {{ Auth::user()->name }}</h1>
            <p>Kelola Produk Dengan Mudah dan Cepat</p>
        </div>
    </div>

    <div class="card-container">
        <a href="{{ route('kategori') }}" class="card">
            <div class="card-text">Tambah Produk</div>
            <div class="card-icon">
                <svg width="48" height="48" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                </svg>
            </div>
        </a>
        <a href="{{ route('produk.index') }}" class="card">
            <div class="card-text">Daftar Produk</div>
            <div class="card-icon">
                <svg width="48" height="48" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/>
                </svg>
            </div>
        </a>
        <a href="{{ route('tourguide.index') }}" class="card">
            <div class="card-text">Tour Guide</div>
            <div class="card-icon">
                <svg width="48" height="48" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
        </a>
    </div>

    <div class="quick-stats-container">
        <div class="stats-item">
            <span class="stats-label">Total Produk:</span>
            <span class="stats-value stats-primary">{{ $totalProduk ?? 0 }}</span>
        </div>
        <div class="stats-separator">|</div>
        <div class="stats-item">
            <span class="stats-label">Tour Guide Tersedia:</span>
            <span class="stats-value stats-success">{{ $tourGuideTersedia ?? 0 }}</span>
        </div>
    </div>
    </body>
</html>