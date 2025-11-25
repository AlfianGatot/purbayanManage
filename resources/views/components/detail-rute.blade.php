@props(['status', 'durasi'])

<div class="detail-rute-row">
    <div class="detail-rute-status">
        <span class="status-name">{{ $status }}</span>
        <span class="status-durasi">{{ $durasi }}</span>
    </div>
    <div class="detail-rute-description">
        {{ $slot }}
    </div>
</div>