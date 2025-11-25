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

    <div class="form-container detail-page">
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Detail Produk Kerajinan Perak</h2>
        </div>
        
        <h3>Detail Produk</h3>
        <div class="detail-gallery">
            <div class="gallery-image-wrapper">
                <img src="{{ asset('images/craft_a.jpg') }}" alt="Kerajinan 1" class="gallery-image">
            </div>
            <div class="gallery-image-wrapper">
                <img src="{{ asset('images/craft_b.jpg') }}" alt="Kerajinan 2" class="gallery-image">
            </div>
            <div class="gallery-image-wrapper">
                <img src="{{ asset('images/craft_c.jpg') }}" alt="Kerajinan 3" class="gallery-image">
            </div>
        </div>

        <div class="detail-data-grid">
            <span class="detail-label">Nama Produk Kerajinan Perak</span>
            <span class="detail-value">Cincin Perak Mataram Series</span>

            <span class="detail-label">Alamat</span>
            <span class="detail-value">Toko Perak Kotagede No. 12, Purbayan</span>

            <span class="detail-label">Link Google Maps</span>
            <span class="detail-value link-value">https://maps.app.goo.gl/PerakKotagede...</span>

            <span class="detail-label">Nomor Telepon</span>
            <span class="detail-value">0813777888</span>
        </div>
        
        <h3 class="detail-rute-header">Ketentuan dan Fasilitas</h3>
        
        <div class="detail-data-grid">
            <span class="detail-label">Ketentuan</span>
            <span class="detail-value">Minimal pemesanan 5 buah. Waktu pengerjaan 7 hari.</span>
            
            <span class="detail-label">Fasilitas</span>
            <span class="detail-value">Garansi seumur hidup untuk pembersihan, Kotak penyimpanan beludru.</span>
        </div>
        
        <span class="detail-label">Deskripsi Produk Kerajinan Perak</span>
        <p class="detail-description">Cincin yang dibuat secara handmade oleh pengrajin Mataram dengan ukiran filigri yang halus. Setiap cincin memiliki sertifikat keaslian dan kotak eksklusif.</p>
    </div>
</body>
</html>