<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk Kuliner - {{ $kuliner->nama_restoran }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>
    <div class="form-container detail-page">
        <x-detail-header :url="route('produk.index')" title="Detail Produk Kuliner">
        </x-detail-header>
        
        <h3>Detail Restoran</h3>
        <x-detail-gallery 
            :main="$kuliner->gambar_restoran ? Storage::url($kuliner->gambar_restoran) : null"
            :alt="$kuliner->nama_restoran"
        />

        <div class="detail-data-grid">
            <x-detail-row label="Nama Restoran">{{ $kuliner->nama_restoran }}</x-detail-row>

            <x-detail-row label="Alamat">{{ $kuliner->alamat }}</x-detail-row>

            @if($kuliner->link_maps)
                <x-detail-row label="Link Google Maps">
                    <a href="{{ $kuliner->link_maps }}" target="_blank">{{ Str::limit($kuliner->link_maps, 50) }}...</a>
                </x-detail-row>
            @endif

            @if($kuliner->telepon)
                <x-detail-row label="Nomor Telepon">{{ $kuliner->telepon }}</x-detail-row>
            @endif

            @if($kuliner->range_harga)
                <x-detail-row label="Range Harga">{{ $kuliner->range_harga }}</x-detail-row>
            @endif
            
            @if($kuliner->fasilitas)
                <x-detail-row label="Fasilitas">{{ $kuliner->fasilitas }}</x-detail-row>
            @endif
        </div>
        
        <h3 class="detail-rute-header">Deskripsi Restoran</h3>
        <x-detail-description :content="$kuliner->deskripsi_restoran" />
        
        
        <h3 class="detail-rute-header">Detail Menu (Makanan & Minuman)</h3>
        
        @forelse($kuliner->menus as $menu)
            <div class="detail-data-grid grid-menu-item">
                <span class="detail-label">{{ $menu->kategori_menu }}</span>
                <span class="detail-value">{{ $menu->nama_menu }}</span>
                
                <span class="detail-label">Deskripsi Menu</span>
                <span class="detail-value">{!! nl2br(e($menu->deskripsi_menu)) !!}</span>
            </div>
            
            @if($menu->gambar_menu)
                <h3 class="detail-rute-header">Gambar Menu {{ $menu->nama_menu }}</h3>
                <div class="detail-gallery gallery-menu-item">
                    <div class="gallery-image-wrapper single-menu-image">
                        <img src="{{ Storage::url($menu->gambar_menu) }}" alt="{{ $menu->nama_menu }}" class="gallery-image">
                    </div>
                </div>
            @endif
            
            @if(!$loop->last)
                <hr class="menu-separator">
            @endif
        @empty
            <div class="empty-menu">
                <p>Belum ada menu yang ditambahkan untuk restoran ini.</p>
            </div>
        @endforelse
        
    </div>
</body>
</html>