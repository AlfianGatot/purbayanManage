<div class="detail-gallery">
    @if($main)
        <div class="gallery-image-wrapper">
            <img src="{{ $main }}" alt="{{ $alt ?? 'Image' }}" class="gallery-image">
        </div>
    @endif
    @if(!empty($images))
        @foreach($images as $img)
            @php
                $src = is_array($img) ? ($img['src'] ?? null) : $img;
                $isPrimary = is_array($img) ? ($img['is_primary'] ?? false) : false;
                $altImg = is_array($img) ? ($img['alt'] ?? '') : '';
            @endphp
            @if($src && !$isPrimary)
            <div class="gallery-image-wrapper">
                <img src="{{ $src }}" alt="{{ $altImg }}" class="gallery-image">
            </div>
            @endif
        @endforeach
    @endif
</div>
