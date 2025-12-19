<div class="form-header">
    <x-btn-kembali :url="$url" />
    <h2>{{ $title }}</h2>
    {{ $slot ?? '' }}
</div>
