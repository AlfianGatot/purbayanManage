{{-- filepath: resources/views/components/detail-rute.blade.php --}}

@props([
    'orderIndex' => null,  // Index urutan (1, 2, 3...)
    'status' => null,      // Status (Mulai/Selesai/Null)
    'place' => 'Nama Tempat',
    'description' => 'null',
    'duration' => 'null'
])

<div class="detail-rute-row">
    {{-- Kolom 1: Status atau Index Urutan --}}
    <div class="detail-rute-status status-display status-{{ strtolower($status ?? ($orderIndex ? 'step' : 'unknown')) }}">
        @if ($status)
            {{ $status }}
        @elseif ($orderIndex)
            {{ $orderIndex }}
        @else
            #
        @endif
    </div>

    {{-- Kolom 2: Tempat dan Durasi --}}
    <div class="detail-rute-info">
        <span class="detail-rute-place">
            {{ $place }}
        </span>
        <span class="detail-rute-duration">
            — {{ $duration }}
        </span>
    </div>
    
    {{-- Kolom 3: Deskripsi (Disimpan dalam slot atau div terpisah) --}}
    <div class="detail-rute-description">
        {{ $description }}
    </div>
</div>