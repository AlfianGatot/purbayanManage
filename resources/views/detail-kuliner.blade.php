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
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Detail Produk Kuliner</h2>
            <a href="{{ route('kuliner.edit', $kuliner->slug) }}" class="btn-edit">Edit Produk</a>
        </div>
        
        <h3>Detail Restoran</h3>
        <div class="detail-gallery">
            @if($kuliner->gambar_restoran)
                <div class="gallery-image-wrapper">
                    <img src="{{ Storage::url($kuliner->gambar_restoran) }}" alt="{{ $kuliner->nama_restoran }}" class="gallery-image">
                </div>
            @else
                <div class="gallery-image-wrapper">
                    <div class="no-image">Tidak ada gambar restoran</div>
                </div>
            @endif
        </div>

        <div class="detail-data-grid">
            <span class="detail-label">Nama Restoran</span>
            <span class="detail-value">{{ $kuliner->nama_restoran }}</span>

            <span class="detail-label">Alamat</span>
            <span class="detail-value">{{ $kuliner->alamat }}</span>

            @if($kuliner->link_maps)
                <span class="detail-label">Link Google Maps</span>
                <span class="detail-value link-value">
                    <a href="{{ $kuliner->link_maps }}" target="_blank">{{ Str::limit($kuliner->link_maps, 50) }}...</a>
                </span>
            @endif

            @if($kuliner->telepon)
                <span class="detail-label">Nomor Telepon</span>
                <span class="detail-value">{{ $kuliner->telepon }}</span>
            @endif

            @if($kuliner->range_harga)
                <span class="detail-label">Range Harga</span>
                <span class="detail-value">{{ $kuliner->range_harga }}</span>
            @endif
            
            @if($kuliner->fasilitas)
                <span class="detail-label">Fasilitas</span>
                <span class="detail-value">{{ $kuliner->fasilitas }}</span>
            @endif
        </div>
        
        <h3 class="detail-rute-header">Deskripsi Restoran</h3>
        <p class="detail-description">{{ $kuliner->deskripsi_restoran }}</p>
        
        
        <h3 class="detail-rute-header">Detail Menu (Makanan & Minuman)</h3>
        
        @forelse($kuliner->menus as $menu)
            <div class="detail-data-grid grid-menu-item">
                <span class="detail-label">{{ $menu->kategori_menu }}</span>
                <span class="detail-value">{{ $menu->nama_menu }}</span>
                
                <span class="detail-label">Deskripsi Menu</span>
                <span class="detail-value">{{ $menu->deskripsi_menu }}</span>
            </div>
            
            @if($menu->gambar_menu)
                <h3 class="detail-rute-header">Gambar {{ $menu->nama_menu }}</h3>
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
        
        <div class="detail-actions">
            <a href="{{ route('kuliner.edit', $kuliner->slug) }}" class="btn-edit-full">Edit Produk Kuliner</a>
            <form action="{{ route('kuliner.destroy', $kuliner->slug) }}" method="POST" class="delete-form-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete-full" onclick="return confirm('Yakin ingin menghapus produk kuliner ini?')">Hapus Produk</button>
            </form>
        </div>
    </div>
</body>
</html>