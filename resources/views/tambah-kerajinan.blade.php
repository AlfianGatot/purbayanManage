<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Kerajinan Perak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('kategori') }}" />
            <h2>Tambah Produk Kerajinan Perak</h2>
        </div>

        <form action="{{ route('kerajinan.store') }}" method="POST" enctype="multipart/form-data" class="kerajinan-form">
            @csrf

            <x-form.input 
                label="Nama Produk Kerajinan Perak" 
                name="nama_produk" 
                placeholder="Isi nama produk kerajinan perak disini..." 
            />
            <x-form.input 
                label="Alamat" 
                name="alamat" 
                placeholder="Isi alamat disini..." 
            />
            <x-form.input 
                label="Link Google Maps" 
                name="link_maps" 
                type="url" 
                placeholder="Isi link google maps disini..." 
            />
            <x-form.input 
                label="Nomor Telepon" 
                name="telepon" 
                type="tel" 
                placeholder="Isi nomor telepon disini..." 
            />
            <x-form.input 
                label="Bahan/Material" 
                name="material" 
                placeholder="Isi bahan/material disini..." 
            />
            <x-form.input 
                label="Harga" 
                name="price" 
                type="number" 
                step="0.01"
                placeholder="Isi harga disini..." 
            />

            <x-form.textarea 
                label="Ketentuan" 
                name="ketentuan" 
                placeholder="Isi ketentuan produk disini..." 
            />
            <x-form.textarea 
                label="Fasilitas" 
                name="fasilitas" 
                placeholder="Isi fasilitas disini..." 
            />
            <x-form.textarea 
                label="Deskripsi Produk Kerajinan Perak" 
                name="deskripsi_produk" 
                placeholder="Isi deskripsi produk kerajinan perak disini..." 
            />
            <x-form.file-upload name="gambar" label="Gambar" />

            <button type="submit" class="btn-submit">Tambahkan Produk</button>
        </form>
    </div>
</body>
</html>