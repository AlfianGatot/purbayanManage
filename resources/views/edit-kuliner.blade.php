<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk Kuliner - {{ $kuliner->nama_restoran }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page-edit">
        <div class="form-header">
            <x-btn-kembali url="{{ route('kuliner.show', $kuliner->slug) }}" />
            <h2>Edit Produk Kuliner</h2>
        </div>

        <!-- Tampilkan error validasi jika ada -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kuliner.update', $kuliner->slug) }}" method="POST" enctype="multipart/form-data" class="tour-form edit-form-flat">
            @csrf
            @method('PUT')

            <!-- Gambar Restoran -->
            <h3>Gambar Restoran</h3>
            <div class="detail-gallery gallery-edit-mode">
                @if($kuliner->gambar_restoran)
                    <div class="current-image">
                        <img src="{{ Storage::url($kuliner->gambar_restoran) }}" alt="{{ $kuliner->nama_restoran }}" class="gallery-image">
                        <p class="image-info">Gambar saat ini</p>
                    </div>
                @else
                    <div class="no-image">Tidak ada gambar restoran</div>
                @endif
                
                <x-form.file-upload name="gambar_restoran" label="Ganti Gambar Restoran" />
            </div>
            
            <!-- Detail Restoran -->
            <div class="edit-data-grid">
                <x-form.input 
                    label="Nama Restoran" 
                    name="nama_restoran" 
                    class="flat-input-display" 
                    value="{{ old('nama_restoran', $kuliner->nama_restoran) }}"
                    required
                />
                
                <x-form.input 
                    label="Alamat" 
                    name="alamat" 
                    class="flat-input-display" 
                    value="{{ old('alamat', $kuliner->alamat) }}"
                    required
                />
                
                <x-form.input 
                    label="Link Google Maps" 
                    name="link_maps" 
                    type="url"
                    class="flat-input-display" 
                    value="{{ old('link_maps', $kuliner->link_maps) }}"
                />
                
                <x-form.input 
                    label="Nomor Telepon" 
                    name="telepon" 
                    type="tel"
                    class="flat-input-display" 
                    value="{{ old('telepon', $kuliner->telepon) }}"
                />
            </div>

            <!-- Harga & Fasilitas -->
            <div class="edit-data-grid grid-small">
                <x-form.input 
                    label="Range Harga" 
                    name="range_harga" 
                    class="flat-input-display" 
                    value="{{ old('range_harga', $kuliner->range_harga) }}"
                />
            </div>
            
            <x-form.textarea 
                label="Fasilitas" 
                name="fasilitas" 
                class="flat-input-display textarea-full-width"
                value="{{ old('fasilitas', $kuliner->fasilitas) }}"
            />

            <x-form.textarea 
                label="Deskripsi Restoran" 
                name="deskripsi_restoran" 
                class="flat-input-display textarea-full-width"
                value="{{ old('deskripsi_restoran', $kuliner->deskripsi_restoran) }}"
                required
            />

            <!-- Bagian Menu -->
            <h3>Edit Menu Restoran</h3>
            @forelse($kuliner->menus as $index => $menu)
                <div class="menu-edit-section" data-menu-id="{{ $menu->id }}">
                    <h4>Menu {{ $index + 1 }}</h4>
                    
                    <label>Pilih Kategori Menu</label>
                    <div class="kategori-menu-group">
                        <label>
                            <input type="radio" 
                                   name="menus[{{ $index }}][kategori_menu]" 
                                   value="Makanan" 
                                   {{ old("menus.{$index}.kategori_menu", $menu->kategori_menu) == 'Makanan' ? 'checked' : '' }}> 
                            Makanan
                        </label>
                        <label>
                            <input type="radio" 
                                   name="menus[{{ $index }}][kategori_menu]" 
                                   value="Minuman" 
                                   {{ old("menus.{$index}.kategori_menu", $menu->kategori_menu) == 'Minuman' ? 'checked' : '' }}> 
                            Minuman
                        </label>
                    </div>
                    
                    <div class="menu-input-fields">
                        <input type="hidden" name="menus[{{ $index }}][id]" value="{{ $menu->id }}">
                        
                        <x-form.input 
                            label="Nama Menu" 
                            name="menus[{{ $index }}][nama_menu]" 
                            class="flat-input-display"
                            value="{{ old("menus.{$index}.nama_menu", $menu->nama_menu) }}"
                            required
                        />
                        
                        <x-form.textarea 
                            label="Deskripsi Menu" 
                            name="menus[{{ $index }}][deskripsi_menu]" 
                            class="flat-input-display textarea-full-width"
                            value="{{ old("menus.{$index}.deskripsi_menu", $menu->deskripsi_menu) }}"
                            required
                        />
                    </div>
                    
                    <!-- Gambar Menu -->
                    <h4>Gambar Menu</h4>
                    @if($menu->gambar_menu)
                        <div class="current-menu-image">
                            <img src="{{ Storage::url($menu->gambar_menu) }}" alt="{{ $menu->nama_menu }}" class="menu-image-preview">
                            <p class="image-info">Gambar menu saat ini</p>
                        </div>
                    @else
                        <div class="no-image">Tidak ada gambar menu</div>
                    @endif
                    
                    <x-form.file-upload 
                        name="menus[{{ $index }}][gambar_menu]" 
                        label="Ganti Gambar Menu"
                    />
                    
                    @if(!$loop->last)
                        <hr class="menu-separator">
                    @endif
                </div>
            @empty
                <div class="no-menu">
                    <p>Belum ada menu yang ditambahkan.</p>
                </div>
            @endforelse
            
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>