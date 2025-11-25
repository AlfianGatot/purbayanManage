<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk Kerajinan Perak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page-edit">
        <div class="form-header">
            <x-btn-kembali url="{{ route('produk.index') }}" />
            <h2>Edit Produk Kerajinan Perak</h2>
        </div>

        <form action="{{ route('kerajinan.update', 1) }}" method="POST" enctype="multipart/form-data" class="tour-form edit-form-flat">
            @csrf
            @method('PUT')

            <div class="detail-gallery gallery-edit-mode">
    
                <x-form.gallery-image-editor 
                    name="image_1" 
                    src="images/gate_a.jpg" 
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
            
            <!-- ======================= SECTION 2: Detail Produk (Editable Flat Input) ======================= -->
            <div class="edit-data-grid">
                <!-- Nama Produk -->
                <x-form.input label="Nama Produk Kerajinan Perak" name="nama_produk" class="flat-input-display" value="Cincin Perak Mataram Series" />
                
                <!-- Alamat -->
                <x-form.input label="Alamat" name="alamat" class="flat-input-display" value="Toko Perak Kotagede No. 12, Purbayan" />
                
                <!-- Link Maps -->
                <x-form.input label="Link Google Maps" name="link_maps" class="flat-input-display" value="https://maps.app.goo.gl/PerakKotagede"/>
                
                <!-- Nomor Telepon -->
                <x-form.input label="Nomor Telepon" name="telepon" class="flat-input-display" value="0813777888" />
            </div>

            <!-- ======================= SECTION 3: Ketentuan & Fasilitas (Editable Flat Input) ======================= -->
            <!-- Kita gunakan textarea full width karena ini bukan grid 2 kolom -->
            <x-form.textarea label="Ketentuan" name="ketentuan" class="standard-input" style="grid-column: 1 / -1; min-height: 100px;">
Minimal pemesanan 5 buah. Waktu pengerjaan 7 hari.
</x-form.textarea>

            <x-form.textarea label="Fasilitas" name="fasilitas" class="standard-input" style="grid-column: 1 / -1; min-height: 100px;">
Garansi seumur hidup untuk pembersihan, Kotak penyimpanan beludru.
</x-form.textarea>
            
            <!-- ======================= SECTION 4: Deskripsi Produk (Editable Flat Input) ======================= -->
            <x-form.textarea label="Deskripsi Produk Kerajinan Perak" name="deskripsi_produk" class="standard-input" style="grid-column: 1 / -1; min-height: 150px;">
Cincin yang dibuat secara handmade oleh pengrajin Mataram dengan ukiran filigri yang halus.
</x-form.textarea>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
    
</body>
</html>