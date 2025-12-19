@props(['product', 'kategori'])

@php
    use Illuminate\Support\Str;

    $imgUrl = match ($kategori) {
        'kuliner'   => $product->gambar_restoran ? asset('storage/'.$product->gambar_restoran) : asset('images/default.jpg'),
        'event'     => $product->main_image ? asset('storage/'.$product->main_image) : asset('images/default.jpg'),
        default     => $product->main_image ? asset('storage/'.$product->main_image) : asset('images/default.jpg'),
    };

    $titleText = match ($kategori) {
        'kuliner' => $product->nama_restoran ?? $product->title ?? 'Tanpa Judul',
        default   => $product->title ?? $product->name ?? 'Tanpa Judul',
    };

    $slug = $product->slug ?: null;

    $descText = match ($kategori) {
        'kuliner'   => ($product->deskripsi_restoran ?? $product->description ?? 'Deskripsi default...'),
        default     => ($product->description ?? 'Deskripsi default...'),
    };

    $detailUrl = match ($kategori) {
        'kerajinan' => $slug ? route('kerajinan.show', ['slug' => $slug]) : '#',
        'event'     => $slug ? route('event.show', ['event' => $slug]) : '#',
        'kuliner'   => $slug ? route('kuliner.show', ['kuliner' => $slug]) : '#',
        'tour'      => $slug ? route('tour.show', ['tour' => $slug]) : '#',
        default     => '#',
    };

    $editUrl = match ($kategori) {
        'kerajinan' => $slug ? route('kerajinan.edit', ['slug' => $slug]) : '#',
        default     => ($slug ? route($kategori.'.edit', [$kategori => $slug]) : '#'),
    };

    $deleteAction = match ($kategori) {
        'kerajinan' => $slug ? route('kerajinan.destroy', ['slug' => $slug]) : '#',
        default     => ($slug ? route($kategori.'.destroy', [$kategori => $slug]) : '#'),
    };
@endphp

<div class="product-card-listing">
    <div class="card-image-wrapper">
        <img src="{{ $imgUrl }}" alt="{{ $titleText }}" class="product-thumb">
    </div>

    <div class="card-content-area">
        <div class="card-text-content">
            <h4 class="product-title">{{ $titleText }}</h4>
            <p class="product-description">{{ Str::limit($descText, 150) }}</p>
            <div class="card-footer-action">
                <a href="{{ $detailUrl }}" class="btn-lihat-detail" title="Detail Produk">
                    Lihat Detail
                </a>
            </div>
        </div>

        <div class="card-actions-right">
            <a href="{{ $editUrl }}" class="action-btn edit-btn" title="Edit Produk">
                <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width:16px;height:16px;object-fit:contain;">
            </a>
            <form method="POST" action="{{ $deleteAction }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn delete-btn" title="Hapus Produk">
                    <img src="{{ asset('images/Delete.png') }}" alt="Delete" style="width:16px;height:16px;object-fit:contain;">
                </button>
            </form>
        </div>
    </div>
</div>