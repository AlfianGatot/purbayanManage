<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk Kerajinan Perak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    @php
        $img = $kerajinan->main_image ? asset('storage/'.$kerajinan->main_image) : asset('images/default.jpg');
        $price = $kerajinan->price !== null ? number_format($kerajinan->price, 2, ',', '.') : '-';
    @endphp

    <div class="form-container detail-page">
        <x-detail-header :url="route('produk.index', ['kategori' => 'kerajinan'])" title="Detail Produk Kerajinan Perak" />
        
        <h3>{{ $kerajinan->title }}</h3>

        <x-detail-gallery :main="$img" :alt="$kerajinan->title" />

        <div class="detail-data-grid">
            <x-detail-row label="Nama Produk">{{ $kerajinan->title }}</x-detail-row>

            <x-detail-row label="Alamat">{{ $kerajinan->address }}</x-detail-row>
                @if($kerajinan->maps_link)
                    <x-detail-row label="Link Google Maps">
                        <a href="{{ $kerajinan->maps_link }}" target="_blank" rel="noopener">{{ $kerajinan->maps_link }}</a>
                    </x-detail-row>
                @else
                @endif
   

            <x-detail-row label="Nomor Telepon">{{ $kerajinan->phone ?? '-' }}</x-detail-row>

            <x-detail-row label="Material">{{ $kerajinan->material ?? '-' }}</x-detail-row>

            <x-detail-row label="Harga">Rp {{ $price }}</x-detail-row>
        </div>
        
        <h3 class="detail-rute-header">Ketentuan dan Fasilitas</h3>
        
        <div class="detail-data-grid">
            <x-detail-row label="Ketentuan">{{ $kerajinan->terms ?? '-' }}</x-detail-row>
            <x-detail-row label="Fasilitas">{{ $kerajinan->facilities ?? '-' }}</x-detail-row>
        </div>
        
        <x-detail-description label="Deskripsi Produk" :content="$kerajinan->description" />
    </div>
</body>
</html>