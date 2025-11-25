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
            <h2>Detail Produk Event</h2>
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
            <span class="detail-label">Nama Produk Event</span>
            <span class="detail-value">{{ $product->title }}</span>

            <span class="detail-label">Alamat</span>
            <span class="detail-value">{{ $product->address }}</span>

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

            @if($product->venue)
            <span class="detail-label">Tempat Event</span>
            <span class="detail-value">{{ $product->venue }}</span>
            @endif

            @if($product->organizer)
            <span class="detail-label">Penyelenggara</span>
            <span class="detail-value">{{ $product->organizer }}</span>
            @endif

            @if($product->ticket_price)
            <span class="detail-label">Harga Tiket</span>
            <span class="detail-value">Rp {{ number_format($product->ticket_price, 0, ',', '.') }}</span>
            @endif
            
            @if($product->terms)
            <span class="detail-label">Ketentuan</span>
            <span class="detail-value">{!! nl2br(e($product->terms)) !!}</span>
            @endif

            @if($product->facilities)
            <span class="detail-label">Fasilitas</span>
            <span class="detail-value">{!! nl2br(e($product->facilities)) !!}</span>
            @endif
        </div>
        
        <h3 class="detail-rute-header">Durasi Event</h3>
        <div class="detail-data-grid grid-event-duration">
            <span class="detail-label">Tanggal Mulai</span>
            <span class="detail-value">{{ $product->start_date->format('d M Y') }}</span>
            
            <span class="detail-label">Tanggal Selesai</span>
            <span class="detail-value">{{ $product->end_date->format('d M Y') }}</span>

            <span class="detail-label">Waktu Mulai</span>
            <span class="detail-value">{{ $product->start_time->format('H:i') }} WIB</span>
        </div>
        
        <h3 class="detail-rute-header">Deskripsi Event</h3>
        <p class="detail-description">{!! nl2br(e($product->description)) !!}</p>
    </div>
</body>
</html>

