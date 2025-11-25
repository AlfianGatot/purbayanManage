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

        <form action="{{ route('tour.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="tour-form edit-form-flat">
            @csrf
            @method('PUT')

           <div class="detail-gallery gallery-edit-mode">
    
                <x-form.gallery-image-editor 
                    name="image_1" 
                    :src="$product->main_image ?? 'images/gate_a.jpg'" 
                    id="tour_img_1" 
                />
                
                <x-form.gallery-image-editor 
                    name="image_2" 
                    src="images/gate_b.jpg" 
                    id="tour_img_2" 
                />
                
                <x-form.gallery-image-editor 
                    name="image_3" 
                    src="images/gate_c.jpg" 
                    id="tour_img_3" 
                />
            </div>
            
            <div class="edit-data-grid">
                <x-form.input label="Nama Produk Wisata" name="title" class="flat-input-display" :value="$product->title" />
                
                <x-form.input label="Alamat" name="address" class="flat-input-display" :value="$product->address" />
                
                <x-form.input label="Link Google Maps" name="maps_link" class="flat-input-display" :value="$product->maps_link ?? ''"/>
                
                <x-form.input label="Nomor Telepon" name="phone" class="flat-input-display" :value="$product->phone ?? ''" />
            </div>

            <div class="ketentuan-inline-group">
    
                <div class="input-group-icon">
                    <x-form.input 
                        label="Kapasitas Orang" 
                        name="capacity" 
                        type="number" 
                        placeholder="Isi kapasitas orang disini..." 
                        class="standard-input" 
                        :value="$product->capacity ?? ''" 
                    />
                </div>

                <div class="input-group-icon">
                    <x-form.input 
                        label="Durasi Waktu" 
                        name="duration" 
                        placeholder="Isi Durasi Waktu Tour disini..." 
                        class="standard-input" 
                        :value="$product->duration ?? ''" 
                    />
                </div>
            </div>
            
           <x-form.textarea 
                label="Fasilitas" 
                name="facilities" 
                class="flat-input-display textarea-full-width" 
                :value="$product->facilities ?? ''"
            />
            
            <h3>Rute Perjalanan</h3>
            <div id="rute-container">
                @if($product->routes && $product->routes->count() > 0)
                    @foreach($product->routes as $index => $route)
                        <x-tour-rute 
                            :status="$route->status" 
                            :place="$route->place ?? ''"
                            :duration="$route->duration ?? ''"
                            :description="$route->description ?? ''"
                            :orderIndex="$index"
                        />
                    @endforeach
                @else
                    <x-tour-rute status="Mulai" :orderIndex="0" />
                    <x-tour-rute status="Selesai" :orderIndex="1" />
                @endif
            </div>

            <button type="button" class="btn-tambah-rute" id="btn-tambah-rute">
                Tambahkan Rute <span class="plus-icon">+</span>
            </button>
            
            <x-form.textarea 
                label="Deskripsi Produk" 
                name="description" 
                class="flat-input-display textarea-full-width" 
                :value="$product->description ?? ''"
            />
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
    <template id="rute-template"></template>
    <script src="{{ asset('js/tour-rute.js') }}"></script>
</body>
</html>