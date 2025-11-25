{{-- filepath: resources/views/components/product-card.blade.php --}}

@props(['product', 'kategori'])

<div class="product-card-listing">
    <div class="card-image-wrapper">
        @if(isset($product->main_image) && $product->main_image)
            <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->title }}" class="product-thumb">
        @elseif($product->mainImage)
            <img src="{{ asset('storage/' . $product->mainImage->path) }}" alt="{{ $product->mainImage->alt }}" class="product-thumb">
        @else
            <img src="{{ asset('images/default.jpg') }}" alt="{{ $product->title }}" class="product-thumb">
        @endif
    </div>

    <div class="card-content-area">
        <div class="card-text-content">
            <h4 class="product-title">{{ $product->title }}</h4>
            <p class="product-description">{{ Str::limit($product->description ?? 'Deskripsi default...', 150) }}</p>
            <div class="card-footer-action">
                {{-- ✅ FIX: Kirim $kategori dan $product->slug --}}
                <a href="{{ route('produk.show', ['kategori' => $kategori, 'slug' => $product->slug]) }}" 
                   class="btn-lihat-detail" 
                   title="Detail Produk">
                    Lihat Detail
                </a>
            </div>
        </div>
        
        <div class="card-actions-right">
            {{-- ✅ FIX: Edit menggunakan slug, bukan id --}}
            <a href="{{ route($kategori . '.edit', $product->slug) }}" 
               class="action-btn edit-btn" 
               title="Edit Produk">
                <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width: 16px; height: 16px; object-fit: contain;">
            </a>

            {{-- ✅ FIX: Delete menggunakan id --}}
            <form method="POST" 
                  action="{{ route($kategori . '.destroy', $product->id) }}" 
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn delete-btn" title="Hapus Produk">
                    <img src="{{ asset('images/Delete.png') }}" alt="Delete" style="width: 16px; height: 16px; object-fit: contain;">
                </button>
            </form>
        </div>
    </div>
</div>