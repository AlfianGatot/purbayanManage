<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $product->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page">
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Detail Produk</h2>
        </div>
        
        <h3>Detail Produk</h3>
        <div class="detail-gallery">
            @if($product->main_image)
            <div class="gallery-image-wrapper">
                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->title }}" class="gallery-image">
            </div>
            @endif
            
            {{-- Gambar tambahan dari relasi images --}}
            @if($product->images && $product->images->count() > 0)
                @foreach($product->images as $image)
                    @if(!$image->is_primary)
                    <div class="gallery-image-wrapper">
                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt }}" class="gallery-image">
                    </div>
                    @endif
                @endforeach
            @endif
        </div>

        <div class="detail-data-grid">
            <span class="detail-label">Nama Produk Wisata</span>
            <span class="detail-value">{{ $product->title }}</span>

            <span class="detail-label">Alamat</span>
            <span class="detail-value">{{ $product->address ?? '-' }}</span>

            @if($product->maps_link)
            <span class="detail-label">Link Google Maps</span>
            <span class="detail-value link-value">
                <a href="{{ $product->maps_link }}" target="_blank">{{ $product->maps_link }}</a>
            </span>
            @endif

            @if($product->phone)
            <span class="detail-label">Nomor Telepon</span>
            <span class="detail-value">{{ $product->phone }}</span>
            @endif

            @if($product->price)
            <span class="detail-label">Harga</span>
            <span class="detail-value">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            @endif
            
            @if($product->duration || $product->capacity)
            <span class="detail-label">Ketentuan</span>
            <span class="detail-value">
                @if($product->capacity)
                    Maksimal {{ $product->capacity }} orang per group<br>
                @endif
                @if($product->duration)
                    Durasi: {{ $product->duration }}
                @endif
            </span>
            @endif
            
            @if($product->facilities)
            <span class="detail-label">Fasilitas</span>
            <span class="detail-value">{!! nl2br(e($product->facilities)) !!}</span>
            @endif
        </div>
        
        {{-- 👇 PERBAIKAN: Rute Perjalanan --}}
        @if($product->routes && $product->routes->count() > 0)
        <h3 class="detail-rute-header">Rute Perjalanan</h3>
        <div id="rute-container" class="detail-rute-view">
            @foreach($product->routes as $index => $route)
                {{-- 👇 PERBAIKAN: Langsung gunakan data route --}}
                <x-tour-route-display 
                    :status="$route->status"
                    :orderIndex="$route->order_index"
                    :place="$route->place"
                    :description="$route->description"
                    :duration="$route->duration"
                />
            @endforeach
        </div>
        @else
        <div class="no-routes-message">
            <p>Rute perjalanan belum tersedia untuk produk ini.</p>
        </div>
        @endif
        
        <span class="detail-label">Deskripsi Produk</span>
        <p class="detail-description">{{ $product->description }}</p>
    </div>

    {{-- CSS untuk styling --}}
    <style>
        .detail-rute-view {
            margin: 1.5rem 0;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        }

        .detail-rute-header {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #1f2937;
            border-bottom: 3px solid #e5e7eb;
            padding-bottom: 0.5rem;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .no-routes-message {
            padding: 3rem;
            text-align: center;
            color: #6b7280;
            font-style: italic;
            background: #f9fafb;
            border-radius: 8px;
            border: 2px dashed #d1d5db;
        }
    </style>
</body>
</html>