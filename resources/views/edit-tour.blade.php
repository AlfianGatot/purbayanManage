<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $product->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page-edit">
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Edit Produk Tour Wisata</h2>
        </div>

        <form action="{{ route('tour.update', $product->slug) }}" method="POST" enctype="multipart/form-data" class="tour-form edit-form-flat">
            @csrf
            @method('PUT')

            <h3 class="detail-rute-header">Gambar Utama</h3>
            <div class="image-stack">
                <div class="current-image">
                    @if($product->main_image)
                        <img src="{{ asset('storage/'.$product->main_image) }}" alt="{{ $product->title }}" class="stack-image">
                        <p class="image-info">Gambar saat ini</p>
                    @else
                        <div class="no-image">Tidak ada gambar utama</div>
                    @endif
                </div>

                <div class="file-upload full-width-upload">
                    <x-form.file-upload name="gambar" label="Ganti Gambar Utama" />
                </div>
            </div>
            
            <div class="edit-data-grid">
                <x-form.input label="Nama Produk Wisata" name="nama_produk" class="flat-input-display" :value="$product->title" />
                
                <x-form.input label="Alamat" name="alamat" class="flat-input-display" :value="$product->address" />
                
                <x-form.input label="Link Google Maps" name="link_maps" class="flat-input-display" :value="$product->maps_link ?? ''"/>
                
                <x-form.input label="Nomor Telepon" name="telepon" class="flat-input-display" :value="$product->phone ?? ''" />
            </div>
            
            <div class="input-group-icon">
                <x-form.input 
                    label="Harga" 
                    name="harga" 
                    type="number" 
                    placeholder="Isi harga disini..." 
                    class="standard-input" 
                    :value="$product->price ?? ''" 
                />
            </div>

            <div class="ketentuan-inline-group">
    
                <div class="input-group-icon">
                    <x-form.input 
                        label="Kapasitas Orang" 
                        name="kapasitas" 
                        type="number" 
                        placeholder="Isi kapasitas orang disini..." 
                        class="standard-input" 
                        :value="$product->capacity ?? ''" 
                    />
                </div>

                <div class="input-group-icon">
                    <x-form.input 
                        label="Durasi Waktu" 
                        name="durasi_waktu" 
                        placeholder="Isi Durasi Waktu Tour disini..." 
                        class="standard-input" 
                        :value="$product->duration ?? ''" 
                    />
                </div>
            </div>
            
           <x-form.textarea 
                label="Fasilitas" 
                name="fasilitas" 
                class="flat-input-display textarea-full-width" 
                :value="$product->facilities ?? ''"
            />
            <x-form.textarea 
                label="Deskripsi Produk" 
                name="deskripsi_produk" 
                class="flat-input-display textarea-full-width" 
                :value="$product->description ?? ''"
            />
            
            <h3>Rute Perjalanan</h3>
            <x-tour-rute :routes="$product->routes" /> 
            
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
    <template id="rute-template"></template>
    <script src="{{ asset('js/tour-rute.js') }}"></script>
 
</html>