<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Kuliner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('kategori') }}" />
            <h2>Tambah Produk Kuliner</h2>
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

        <!-- Form submit ke route yang benar -->
        <form action="{{ route('kuliner.store') }}" method="POST" enctype="multipart/form-data" class="kuliner-form">
            @csrf

            <x-form.input 
                label="Nama Restoran" 
                name="nama_restoran" 
                placeholder="Isi nama restoran disini..." 
                value="{{ old('nama_restoran') }}"
                required
            />
            <x-form.input 
                label="Alamat" 
                name="alamat" 
                placeholder="Isi alamat disini..."
                value="{{ old('alamat') }}"
                required 
            />
            <x-form.input 
                label="Link Google Maps" 
                name="link_maps" 
                type="url" 
                placeholder="Isi link google maps disini..." 
                value="{{ old('link_maps') }}"
            />
            <x-form.input 
                label="Nomor Telepon" 
                name="telepon" 
                type="tel" 
                placeholder="Isi nomor telepon disini..." 
                value="{{ old('telepon') }}"
            />
            <x-form.input 
                label="Range Harga" 
                name="range_harga" 
                placeholder="Isi range harga disini..." 
                value="{{ old('range_harga') }}"
            />

            <x-form.textarea 
                label="Fasilitas" 
                name="fasilitas" 
                placeholder="Isi fasilitas disini..." 
                value="{{ old('fasilitas') }}"
            />
            
            <x-form.textarea 
                label="Deskripsi Restoran" 
                name="deskripsi_restoran" 
                placeholder="Isi deskripsi produk Kuliner disini..."
                value="{{ old('deskripsi_restoran') }}"
                required 
            />
            
            <h3>Bagian Menu</h3>
            <label>Pilih Kategori Menu</label>
            <div class="kategori-menu-group" id="kategori-menu-group">
                <label>
                    <input type="radio" name="kategori_menu" value="Makanan" {{ old('kategori_menu', 'Makanan') == 'Makanan' ? 'checked' : '' }}> 
                    Makanan
                </label>
                <label>
                    <input type="radio" name="kategori_menu" value="Minuman" {{ old('kategori_menu') == 'Minuman' ? 'checked' : '' }}> 
                    Minuman
                </label>
            </div>

            <div id="menu-input-fields">
                <x-form.input 
                    label="Nama Menu" 
                    name="nama_menu" 
                    placeholder="Isi nama menu disini..."
                    value="{{ old('nama_menu') }}"
                    required 
                />
                <x-form.textarea 
                    label="Deskripsi Menu" 
                    name="deskripsi_menu" 
                    placeholder="Isi deskripsi menu disini..."
                    value="{{ old('deskripsi_menu') }}"
                    required 
                />
            </div>
            
            <x-form.file-upload name="gambar_restoran" label="Gambar Restoran" />
            <x-form.file-upload name="gambar_menu" label="Gambar Makanan/Minuman" />

            <button type="submit" class="btn-submit">Tambahkan Produk</button>
        </form>
    </div>
</body>
</html>