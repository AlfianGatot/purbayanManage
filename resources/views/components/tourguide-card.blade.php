@props(['guide', 'showActions' => true])

@php
    // Dukung objek Eloquent atau array
    $nama      = is_array($guide) ? ($guide['name'] ?? '') : ($guide->nama_lengkap ?? '');
    $telepon   = is_array($guide) ? ($guide['phone'] ?? '') : ($guide->telepon ?? '');
    $operator  = is_array($guide) ? ($guide['operator'] ?? '') : ($guide->asal_operator ?? '');
    $keahlian  = is_array($guide) ? ($guide['skills'] ?? '') : ($guide->keahlian ?? '');
    $id        = is_array($guide) ? ($guide['id'] ?? null) : ($guide->id ?? null);

    $isActive  = is_array($guide)
        ? (($guide['is_active'] ?? 1) ? 1 : 0)
        : (($guide->is_active ?? 1) ? 1 : 0);

    $status       = $isActive ? 'Tersedia' : 'Tidak Tersedia';
    $statusClass  = $status === 'Tersedia' ? 'status-tersedia' : 'status-tidak-tersedia';

    $imagePath = is_array($guide)
        ? asset($guide['image_path'] ?? 'images/default_guide.jpg')
        : ($guide->gambar_muka ? asset('storage/'.$guide->gambar_muka) : asset('images/default_guide.jpg'));
@endphp

<div class="tourguide-card-listing">
    <div class="guide-image-wrapper">
        <img src="{{ $imagePath }}" alt="{{ $nama }}" class="guide-thumb">
    </div>

    <div class="guide-content-area">
        <h4 class="guide-name">{{ $nama }}</h4>
        <p class="guide-detail">
            Keahlian     : {{ $keahlian }}<br>
            Nomor Telepon: {{ $telepon }}<br>
            Operator     : {{ $operator }}
        </p>
        <span class="guide-status {{ $statusClass }}">{{ $status }}</span>
    </div>

    @if($showActions && $id)
    <div class="card-actions-guide">
        <a href="{{ route('tourguide.edit', $id) }}" class="action-btn edit-btn" title="Edit Data">
            <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width:16px;height:16px;object-fit:contain;">
        </a>
        <form method="POST" action="{{ route('tourguide.destroy', $id) }}" onsubmit="return confirm('Yakin ingin menghapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn delete-btn" title="Hapus Guide">
                <img src="{{ asset('images/Delete.png') }}" alt="Delete" style="width:16px;height:16px;object-fit:contain;">
            </button>
        </form>
    </div>
    @endif
</div>