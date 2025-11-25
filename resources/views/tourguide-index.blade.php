<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tour Guide</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header header-with-button">
            <x-btn-kembali url="{{ route('dashboard') }}" />
            
            <div class="header-actions">
                <a href="{{ route('tourguide.create') }}" class="btn-tambah-guide">
                    Tambah Tour Guide <img src="{{ asset('images/User.png') }}" alt="User" style="width: 16px; height: 16px; object-fit: contain; margin-left: 8px;">
                </a>
            </div>
            
            <h2>Daftar Tour Guide</h2>
        </div>

        <div class="tourguide-list-wrapper">
            @php
                $myGuides = [
                    ['id' => 1, 'name' => 'Nama', 'phone' => '081226253727', 'operator' => 'Operator A', 'status' => 'Tersedia'],
                    ['id' => 2, 'name' => 'Nama', 'phone' => '081111234566', 'operator' => 'Operator A', 'status' => 'Tidak Tersedia'],
                    ['id' => 3, 'name' => 'Nama', 'phone' => '0283783', 'operator' => 'Operator A', 'status' => 'Tersedia'],
                ];
            @endphp
            
            @foreach ($myGuides as $guide)
                <x-tourguide-card :guide="$guide" :showActions="true" />
            @endforeach
        </div>
        
        <div class="footer-action-button">
            <a href="{{ route('tourguide.all') }}" class="btn-lihat-semua">
                Lihat Semua Tour Guide 
            </a>
        </div>
    </div>
</body>
</html>