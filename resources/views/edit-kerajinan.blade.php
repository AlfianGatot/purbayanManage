<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk Kerajinan Perak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page-edit">
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Edit Produk Kerajinan Perak</h2>
        </div>

        <form action="{{ route('kerajinan.update', $kerajinan->slug) }}" method="POST" enctype="multipart/form-data" class="tour-form edit-form-flat">
            @csrf
            @method('PUT')

            <h3 class="detail-rute-header">Gambar Produk</h3>
            <div class="image-stack">
                <div class="current-image">
                    @if($kerajinan->main_image)
                        <img src="{{ asset('storage/'.$kerajinan->main_image) }}" alt="{{ $kerajinan->title }}" class="stack-image">
                        <p class="image-info">Gambar saat ini</p>
                    @else
                        <div class="no-image">Tidak ada gambar produk</div>
                    @endif
                </div>

                <div class="file-upload full-width-upload">
                    <x-form.file-upload name="main_image" label="Ganti Gambar Produk" />
                </div>
            </div>

            <div class="edit-data-grid">
                <x-form.input label="Nama Produk Kerajinan Perak" name="nama_produk" class="flat-input-display" value="{{ old('nama_produk', $kerajinan->title) }}" />
                <x-form.input label="Alamat" name="alamat" class="flat-input-display" value="{{ old('alamat', $kerajinan->address) }}" />
                <x-form.input label="Link Google Maps" name="link_maps" class="flat-input-display" value="{{ old('link_maps', $kerajinan->maps_link) }}"/>
                <x-form.input label="Nomor Telepon" name="telepon" class="flat-input-display" value="{{ old('telepon', $kerajinan->phone) }}" />
            </div>

            <x-form.textarea label="Ketentuan" name="ketentuan" class="standard-input" style="grid-column: 1 / -1; min-height: 100px;">{{ old('ketentuan', $kerajinan->terms) }}</x-form.textarea>
            <x-form.textarea label="Fasilitas" name="fasilitas" class="standard-input" style="grid-column: 1 / -1; min-height: 100px;">{{ old('fasilitas', $kerajinan->facilities) }}</x-form.textarea>
            <x-form.textarea label="Deskripsi Produk Kerajinan Perak" name="deskripsi_produk" class="standard-input" style="grid-column: 1 / -1; min-height: 150px;">{{ old('deskripsi_produk', $kerajinan->description) }}</x-form.textarea>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>