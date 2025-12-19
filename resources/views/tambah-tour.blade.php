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
            <x-form.textarea label="Deskripsi Produk Wisata" name="deskripsi_produk" placeholder="Isi deskripsi produk wisata disini..." required />
            
            <h3>Rute Perjalanan</h3>
            <x-tour-rute />
            
            <x-form.file-upload name="gambar" label="Gambar" />

            <button type="submit" class="btn-submit">Tambahkan Produk</button>
        </form>
    </div>
    
    <!-- Load JavaScript untuk tour routes -->
    <script src="{{ asset('js/tour-rute.js') }}"></script>
</body>
</html>