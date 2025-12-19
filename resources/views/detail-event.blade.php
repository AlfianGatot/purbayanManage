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
        <x-detail-header :url="route('produk.index')" title="Detail Produk Event" />
        
        <h3>Detail Produk</h3>
        <x-detail-gallery 
            :main="$product->main_image ? asset('storage/' . $product->main_image) : null"
            :alt="$product->title"
            :images="$product->images?->map(fn($i)=>['src'=>asset('storage/'.$i->path),'alt'=>$i->alt,'is_primary'=>$i->is_primary])"
        />

        <div class="detail-data-grid">
            <x-detail-row label="Nama Produk Event">{{ $product->title }}</x-detail-row>

            <x-detail-row label="Alamat">{{ $product->address }}</x-detail-row>

            @if($product->maps_link)
            <x-detail-row label="Link Google Maps">
                <a href="{{ $product->maps_link }}" target="_blank">{{ $product->maps_link }}</a>
            </x-detail-row>
            @endif

            @if($product->phone)
            <x-detail-row label="Nomor Telepon">{{ $product->phone }}</x-detail-row>
            @endif

            @if($product->venue)
            <x-detail-row label="Tempat Event">{{ $product->venue }}</x-detail-row>
            @endif

            @if($product->organizer)
            <x-detail-row label="Penyelenggara">{{ $product->organizer }}</x-detail-row>
            @endif

            @if($product->ticket_price)
            <x-detail-row label="Harga Tiket">Rp {{ number_format($product->ticket_price, 0, ',', '.') }}</x-detail-row>
            @endif
            
            @if($product->terms)
            <x-detail-row label="Ketentuan">{!! nl2br(e($product->terms)) !!}</x-detail-row>
            @endif

            @if($product->facilities)
            <x-detail-row label="Fasilitas">{!! nl2br(e($product->facilities)) !!}</x-detail-row>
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
        <x-detail-description :content="nl2br(e($product->description))" />
    </div>
</body>
</html>

