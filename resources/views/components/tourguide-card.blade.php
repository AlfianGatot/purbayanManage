@props(['guide', 'showActions' => true])
@php
    $statusClass = $guide['status'] === 'Tersedia' ? 'status-tersedia' : 'status-tidak-tersedia';
@endphp

<div class="tourguide-card-listing">
    <div class="guide-image-wrapper">
        <img src="{{ asset($guide['image_path'] ?? 'images/default_guide.jpg') }}" alt="{{ $guide['name'] }}" class="guide-thumb">
    </div>

    <div class="guide-content-area">
        <h4 class="guide-name">{{ $guide['name'] }}</h4>
        <p class="guide-detail">
            Keahlian Tour Guide <br>
            {{ $guide['phone'] }}<br>
            Operator {{ $guide['operator'] }}
        </p>
        
        <span class="guide-status {{ $statusClass }}">
            {{ $guide['status'] }}
        </span>
    </div>

    @if($showActions)
    <div class="card-actions-guide">
        <a href="{{ route('tourguide.edit', $guide['id']) }}" class="action-btn edit-btn" title="Edit Data">
            <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width: 16px; height: 16px; object-fit: contain;">
        </a>

        <form method="POST" action="{{ route('tourguide.delete', $guide['id']) }}" onsubmit="return confirm('Yakin hapus tour guide ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn delete-btn" title="Hapus Guide">
                <img src="{{ asset('images/Delete.png') }}" alt="Delete" style="width: 16px; height: 16px; object-fit: contain;">
            </button>
        </form>
    </div>
    @endif
</div>