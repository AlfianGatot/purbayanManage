<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kategori Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="kategori-body">
    <x-header-dashboard/>

    <div class="kategori-container">
        <div class="kategori-header">
            <div class="kategori-header-content"> 
                <x-btn-kembali url="{{ route('dashboard') }}" />
                <h2>Pilih Kategori</h2>
            </div>
        </div>

        <div class="kategori-grid">
            <a href="{{ route('tour.create') }}" class="kategori-card">
                <h3 class="card-title">Tour Wisata</h3>
                <div class="card-icon-lg">&#x1F5FA;</div> </a>

            <a href="{{ route('kuliner.create') }}" class="kategori-card">
                <h3 class="card-title">Restoran</h3>
                <div class="card-icon-lg">&#x1F374;</div> </a>

            <a href="{{ route('event.create') }}" class="kategori-card">
                <h3 class="card-title">Event</h3>
                <div class="card-icon-lg">&#x1F4C6;</div> </a>

            <a href="{{ route('kerajinan.create') }}" class="kategori-card">
                <h3 class="card-title">Kerajinan Perak</h3>
                <div class="card-icon-lg">&#x1F48D;</div> </a>
        </div>
    </div>
</body>
</html>