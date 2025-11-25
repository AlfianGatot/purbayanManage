<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Tour Wisata</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('kategori') }}" />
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

        <form action="{{ route('tour.store') }}" method="POST" enctype="multipart/form-data" class="tour-form">
            @csrf

            <x-form.input label="Nama Produk Wisata" name="nama_produk" placeholder="Isi nama produk wisata..." required />
            <x-form.input label="Alamat" name="alamat" placeholder="Isi alamat disini..." required />
            <x-form.input label="Link Google Maps" name="link_maps" type="url" placeholder="Isi link google maps disini..." />
            <x-form.input label="Nomor Telepon" name="telepon" type="tel" placeholder="Isi nomor telepon disini..." required />
            <x-form.input label="Harga" name="harga" type="number" placeholder="Isi harga disini..." required />
            <x-form.input label="Kapasitas" name="kapasitas" type="number" placeholder="Isi kapasitas..." required />
            <x-form.input label="Durasi Waktu" name="durasi_waktu" placeholder="Misal: 1 hari, 2 hari 1 malam..." required />

            <x-form.textarea label="Fasilitas" name="fasilitas" placeholder="Isi fasilitas disini..." />
            
            <h3>Rute Perjalanan</h3>
            <div id="rute-container">
                <!-- Rute Mulai (tidak bisa dihapus) -->
                <div class="rute-item" data-index="0" data-status="Mulai">
                    <div class="rute-header">
                        <h4 class="rute-status">Mulai</h4>
                    </div>
                    <div class="rute-inputs">
                        <div class="input-group">
                            <label for="rute_0_tempat">Nama Tempat</label>
                            <input type="text" id="rute_0_tempat" name="rute[0][tempat]" class="standard-input" 
                                   placeholder="Isi nama tempat..." value="{{ old('rute.0.tempat') }}" required>
                        </div>
                        <div class="input-group">
                            <label for="rute_0_deskripsi">Deskripsi Perjalanan</label>
                            <textarea id="rute_0_deskripsi" name="rute[0][deskripsi]" class="standard-textarea" 
                                      placeholder="Isi deskripsi perjalanan..." rows="3">{{ old('rute.0.deskripsi') }}</textarea>
                        </div>
                        <div class="input-group">
                            <label for="rute_0_durasi">Durasi</label>
                            <input type="text" id="rute_0_durasi" name="rute[0][durasi]" class="standard-input" 
                                   placeholder="Misal: 15 menit" value="{{ old('rute.0.durasi') }}">
                        </div>
                    </div>
                </div>

                <!-- Rute Point 1 (bisa dihapus jika ada lebih dari 3 rute) -->
                <div class="rute-item" data-index="1" data-status="1">
                    <div class="rute-header">
                        <h4 class="rute-status">Point 1</h4>
                        <button type="button" class="btn-delete-rute" onclick="deleteRoute(1)" style="display: none;">
                            <span class="delete-icon">×</span>
                        </button>
                    </div>
                    <div class="rute-inputs">
                        <div class="input-group">
                            <label for="rute_1_tempat">Nama Tempat</label>
                            <input type="text" id="rute_1_tempat" name="rute[1][tempat]" class="standard-input" 
                                   placeholder="Isi nama tempat..." value="{{ old('rute.1.tempat') }}" required>
                        </div>
                        <div class="input-group">
                            <label for="rute_1_deskripsi">Deskripsi Perjalanan</label>
                            <textarea id="rute_1_deskripsi" name="rute[1][deskripsi]" class="standard-textarea" 
                                      placeholder="Isi deskripsi perjalanan..." rows="3">{{ old('rute.1.deskripsi') }}</textarea>
                        </div>
                        <div class="input-group">
                            <label for="rute_1_durasi">Durasi</label>
                            <input type="text" id="rute_1_durasi" name="rute[1][durasi]" class="standard-input" 
                                   placeholder="Misal: 1 jam" value="{{ old('rute.1.durasi') }}">
                        </div>
                    </div>
                </div>

                <!-- Rute Selesai (tidak bisa dihapus) -->
                <div class="rute-item" data-index="2" data-status="Selesai">
                    <div class="rute-header">
                        <h4 class="rute-status">Selesai</h4>
                    </div>
                    <div class="rute-inputs">
                        <div class="input-group">
                            <label for="rute_2_tempat">Nama Tempat</label>
                            <input type="text" id="rute_2_tempat" name="rute[2][tempat]" class="standard-input" 
                                   placeholder="Isi nama tempat..." value="{{ old('rute.2.tempat') }}" required>
                        </div>
                        <div class="input-group">
                            <label for="rute_2_deskripsi">Deskripsi Perjalanan</label>
                            <textarea id="rute_2_deskripsi" name="rute[2][deskripsi]" class="standard-textarea" 
                                      placeholder="Isi deskripsi perjalanan..." rows="3">{{ old('rute.2.deskripsi') }}</textarea>
                        </div>
                        <div class="input-group">
                            <label for="rute_2_durasi">Durasi</label>
                            <input type="text" id="rute_2_durasi" name="rute[2][durasi]" class="standard-input" 
                                   placeholder="Misal: 5 menit" value="{{ old('rute.2.durasi') }}">
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn-tambah-rute" id="btn-tambah-rute">
                Tambahkan Rute <span class="plus-icon">+</span>
            </button>
            
            <x-form.textarea label="Deskripsi Produk Wisata" name="deskripsi_produk" placeholder="Isi deskripsi produk wisata disini..." required />
            
            <x-form.file-upload name="gambar" label="Gambar" />

            <button type="submit" class="btn-submit">Tambahkan Produk</button>
        </form>
    </div>
    
    <!-- Load JavaScript untuk tour routes -->
    <script src="{{ asset('js/tour-rute.js') }}"></script>
</body>
</html>