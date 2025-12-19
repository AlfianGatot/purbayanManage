{{-- filepath: resources/views/components/detail-rute.blade.php --}}

@props([
    'orderIndex' => null,  // Index urutan (1, 2, 3...)
    'status' => null,      // Status (Mulai/Selesai/Null)
    'place' => 'Nama Tempat Tidak Tersedia',
    'description' => 'Deskripsi tidak tersedia.',
    'duration' => 'Durasi tidak tersedia'
])

<div class="tour-route-display-card status-{{ strtolower($status ?? ($orderIndex ? 'step' : 'unknown')) }}">
    
    {{-- Baris 1: Status (Kiri) dan Tempat + Durasi (Kanan) --}}
    <div class="card-header">
        
        {{-- Kolom Kiri: Status / Urutan --}}
        <div class="route-status">
            @if ($status)
                {{ $status }}
            @elseif ($orderIndex)
                {{ $orderIndex }}
            @else
                #
            @endif
        </div>

        {{-- Kolom Kanan: Tempat dan Durasi --}}
        <div class="route-info">
            <h4 class="route-place">{{ $place }}</h4>
            <span class="route-duration">
                <i class="bi bi-clock duration-icon"></i> {{ $duration }} 
            </span>
        </div>
    </div>
    
    {{-- Baris 2: Deskripsi (Baris Penuh) --}}
    <div class="card-body">
        <p class="route-description">{{ $description }}</p>
    </div>

</div>

{{-- Styling CSS Khusus untuk Komponen Ini --}}
<style>
.tour-route-display-card {
    background-color: #f7f7f7;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 12px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.card-header {
    display: flex;
    align-items: center;
    border-bottom: 1px dashed #eee;
    padding-bottom: 10px;
    margin-bottom: 10px;
}

.route-status {
    /* Gaya untuk Status (Mulai, Selesai, 1, 2) */
    font-size: 1.4em;
    font-weight: bold;
    color: #333;
    padding: 5px 12px;
    border-radius: 4px;
    margin-right: 15px;
    min-width: 60px; /* Lebar minimum agar rata */
    text-align: center;
    line-height: 1.2;
    background-color: #e0e0e0;
}

.route-duration .duration-icon {
    margin-right: 5px;
    font-size: 1em; /* Menggunakan ukuran font default Bootstrap Icon */
    line-height: 1;
}
/* Pewarnaan Status Khusus */
.status-mulai .route-status { 
    background-color: #AA0000; /* Hijau */
    color: white; 
}
.status-selesai .route-status { 
    background-color: #AA0000; /* Oranye */
    color: white; 
}
.status-step .route-status { 
    background-color: #2196F3; /* Biru */
    color: white; 
}

.route-info {
    flex-grow: 1;
}

.route-place {
    /* Nama Tempat */
    margin: 0;
    font-size: 1.1em;
    font-weight: 600;
    color: #000;
}

.route-duration {
    /* Durasi */
    font-size: 0.9em;
    color: #666;
    display: block;
    margin-top: 2px;
}

.card-body {
    padding-top: 5px;
}

.route-description {
    /* Deskripsi */
    margin: 0;
    font-size: 0.9em;
    color: #444;
    line-height: 1.5;
}
</style>