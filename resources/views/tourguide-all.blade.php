<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Semua Tour Guide</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('tourguide.index') }}" />
            <h2>Daftar Semua Tour Guide</h2>
        </div>

        <div class="tourguide-list-wrapper">
            @php
                $allGuides = [
                    ['id' => 10, 'name' => 'Nama Guide 1', 'phone' => '0812237832', 'operator' => 'Operator A', 'status' => 'Tersedia'],
                    ['id' => 11, 'name' => 'Nama Guide 2', 'phone' => '0812237832', 'operator' => 'Operator B', 'status' => 'Tidak Tersedia'],
                    ['id' => 12, 'name' => 'Nama Guide 3', 'phone' => '08123344', 'operator' => 'Operator C', 'status' => 'Tersedia'],
                    ['id' => 13, 'name' => 'Nama Guide 4', 'phone' => '08123783', 'operator' => 'Operator D', 'status' => 'Tersedia'],
                    ['id' => 14, 'name' => 'Nama Guide 5', 'phone' => '081235688', 'operator' => 'Operator D', 'status' => 'Tidak Tersedia'],
                    ['id' => 15, 'name' => 'Nama Guide 6', 'phone' => '08123456', 'operator' => 'Operator D', 'status' => 'Tersedia'],
                ];
            @endphp
            
            @foreach ($allGuides as $guide)
                <x-tourguide-card :guide="$guide" :showActions="false" />
            @endforeach
        </div>
    </div>
</body>
</html>