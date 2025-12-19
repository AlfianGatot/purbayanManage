@props(['url' => '#', 'teks' => 'Kembali'])

<a href="{{ $url }}" class="btn-kembali">
    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="margin-right: 8px;">
        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.42-1.41L7.83 13H20v-2z"/>
    </svg>
    {{ $teks }}
</a>