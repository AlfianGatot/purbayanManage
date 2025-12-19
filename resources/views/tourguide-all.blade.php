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
            @forelse ($tourGuides as $g)
                @php
                    $guide = [
                        'id'         => $g->id,
                        'name'       => $g->nama_lengkap,
                        'skills'     => $g->keahlian,
                        'phone'      => $g->telepon,
                        'operator'   => $g->asal_operator,
                        'is_active'  => $g->is_active,
                        'image_path' => $g->gambar_muka ? 'storage/'.$g->gambar_muka : 'images/default_guide.jpg',
                    ];
                @endphp
                <x-tourguide-card :guide="$guide" :showActions="false" />
            @empty
                <p>Tidak ada tour guide.</p>
            @endforelse
        </div>
    </div>
</body>
</html>