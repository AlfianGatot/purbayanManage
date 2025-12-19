<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Detail {{ $product->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page">
        <x-detail-header :url="route('produk.index')" title="Detail Produk" />
        
        <h3>Detail Produk</h3>
        <x-detail-gallery 
            :main="$product->main_image ? asset('storage/' . $product->main_image) : null"
            :alt="$product->title"
            :images="$product->images?->map(fn($i)=>['src'=>asset('storage/'.$i->path),'alt'=>$i->alt,'is_primary'=>$i->is_primary])"
        />

        <div class="detail-data-grid">
            <x-detail-row label="Nama Produk Wisata">{{ $product->title }}</x-detail-row>

            <x-detail-row label="Alamat">{{ $product->address ?? '-' }}</x-detail-row>

            @if($product->maps_link)
            <x-detail-row label="Link Google Maps">
                <a href="{{ $product->maps_link }}" target="_blank">{{ $product->maps_link }}</a>
            </x-detail-row>
            @endif

            @if($product->phone)
            <x-detail-row label="Nomor Telepon">{{ $product->phone }}</x-detail-row>
            @endif

            @if($product->price)
            <x-detail-row label="Harga">Rp {{ number_format($product->price, 0, ',', '.') }}</x-detail-row>
            @endif
            
            @if($product->duration || $product->capacity)
            <x-detail-row label="Ketentuan">
                @if($product->capacity)
                    Maksimal {{ $product->capacity }} orang per group<br>
                @endif
                @if($product->duration)
                    Durasi: {{ $product->duration }}
                @endif
            </x-detail-row>
            @endif
            
            @if($product->facilities)
            <x-detail-row label="Fasilitas">{!! nl2br(e($product->facilities)) !!}</x-detail-row>
            @endif
            <x-detail-description label="Deskripsi Produk" :content="$product->description" />
        </div>

        @if($product->routes && $product->routes->count() > 0)
        <h3 class="detail-rute-header">Rute Perjalanan</h3>
        <div id="rute-container" class="detail-rute-view">
            @foreach($product->routes as $index => $route)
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
    </div>
</body>
</html>