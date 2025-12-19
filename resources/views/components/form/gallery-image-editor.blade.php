@props(['name', 'src', 'alt' => 'Gambar Produk', 'id'])

<div class="gallery-image-wrapper image-editor" id="wrapper-{{ $id }}">
    
    <img src="{{ asset($src) }}" alt="{{ $alt }}" class="gallery-image" id="img-{{ $id }}">
    
    <span class="edit-icon-overlay" title="Ganti Foto" id="overlay-{{ $id }}">
        <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width: 100%; height: 100%; object-fit: contain;">
    </span>
    
    <input type="file" name="{{ $name }}" class="hidden-file-input" id="input-{{ $id }}">
</div>

