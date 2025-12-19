<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tour Guide Saya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header header-with-button">
            <x-btn-kembali url="{{ route('dashboard') }}" />
            <div class="header-actions">
                <a href="{{ route('tourguide.create') }}" class="btn-tambah-guide">Tambah Tour Guide</a>
            </div>
            <h2>Tour Guide Saya</h2>
        </div>

        <div class="tourguide-list-wrapper">
            @forelse ($tourGuides as $g)
                <x-tourguide-card :guide="$g" :showActions="true" />
            @empty
                <p>Belum ada tour guide yang Anda tambahkan.</p>
            @endforelse
        </div>

        <div class="footer-action-button">
            <a href="{{ route('tourguide.all') }}" class="btn-lihat-semua">Lihat Semua Tour Guide</a>
        </div>
    </div>
</body>
</html>