<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>
    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('dashboard') }}" />
            <h2>Tambah Produk Tour Wisata</h2>
        </div>
        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    <div class="form-container">
        <div class="form-header">
            <h1>Daftar Produk</h1>
        </div>

        <!-- Filter Kategori -->
        <div class="filter-kategori mb-3">
            <a href="{{ route('produk.index', ['kategori' => 'all']) }}" 
               class="btn {{ $kategori === 'all' ? 'active' : '' }}">
                Semua
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'tour']) }}" 
               class="btn {{ $kategori === 'tour' ? 'active' : '' }}">
                Tour Wisata
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'kuliner']) }}" 
               class="btn {{ $kategori === 'kuliner' ? 'active' : '' }}">
                Kuliner
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'event']) }}" 
               class="btn {{ $kategori === 'event' ? 'active' : '' }}">
                Event
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'kerajinan']) }}" 
               class="btn {{ $kategori === 'kerajinan' ? 'active' : '' }}">
                Kerajinan
            </a>
        </div>
        <!-- Product List -->
        <div class="product-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" :kategori="$product->kategori" />
            @empty
                <div class="empty-state">
                    <p>Tidak ada produk ditemukan untuk kategori {{ $kategori }}</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>