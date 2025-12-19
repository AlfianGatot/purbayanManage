<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk Event</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container detail-page-edit">
        <x-detail-header :url="route('produk.show', ['kategori' => 'event', 'slug' => $event->slug])" title="Edit Produk Event" />

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('event.update', $event->slug) }}" method="POST" enctype="multipart/form-data" class="event-form edit-form-flat" id="eventEditForm">
            @csrf
            @method('PUT')

            <h3 class="detail-rute-header">Gambar Utama</h3>
            <div class="image-stack">
                <div class="current-image">
                    @if($event->main_image)
                        <img src="{{ asset('storage/' . $event->main_image) }}" alt="{{ $event->title }}" class="stack-image">
                        <p class="image-info">Gambar saat ini</p>
                    @else
                        <div class="no-image">Tidak ada gambar event</div>
                    @endif
                </div>

                <div class="file-upload full-width-upload">
                    <x-form.file-upload name="main_image" label="Ganti Gambar Utama" />
                </div>
            </div>

            {{-- Form fields --}}
            <x-form.input label="Nama Event" name="title" placeholder="Isi nama event..." value="{{ old('title', $event->title) }}" required />
            
            <x-form.input label="Alamat" name="address" placeholder="Isi alamat event..." value="{{ old('address', $event->address) }}" required />
            
            <x-form.input label="Link Google Maps" name="maps_link" type="url" placeholder="Isi link google maps..." value="{{ old('maps_link', $event->maps_link) }}" />
            
            <x-form.input label="Nomor Telepon" name="phone" type="tel" placeholder="Isi nomor telepon..." value="{{ old('phone', $event->phone) }}" required />
            
            <x-form.input label="Tempat Event" name="venue" placeholder="Isi tempat event..." value="{{ old('venue', $event->venue) }}" required />
            
            <x-form.input label="Penyelenggara" name="organizer" placeholder="Isi nama penyelenggara..." value="{{ old('organizer', $event->organizer) }}" required />
            
            <x-form.input label="Harga Tiket" name="ticket_price" type="number" placeholder="Isi harga tiket..." value="{{ old('ticket_price', $event->ticket_price) }}" required />
            
            <x-form.textarea label="Syarat & Ketentuan" name="terms" placeholder="Isi syarat dan ketentuan..." value="{{ old('terms', $event->terms) }}" />
            
            <x-form.textarea label="Fasilitas" name="facilities" placeholder="Isi fasilitas yang tersedia..." value="{{ old('facilities', $event->facilities) }}" />
            
            <h3>Durasi Event</h3>
            <div class="event-duration-group">
                <x-form.input label="Tanggal Mulai" name="start_date" type="date" value="{{ old('start_date', $event->start_date?->format('Y-m-d')) }}" required />
                
                <x-form.input label="Tanggal Selesai" name="end_date" type="date" value="{{ old('end_date', $event->end_date?->format('Y-m-d')) }}" required />
                
                <x-form.input label="Waktu Mulai" name="start_time" type="time" value="{{ old('start_time', $event->start_time?->format('H:i')) }}" required />
            </div>
            
            <x-form.textarea label="Deskripsi Event" name="description" placeholder="Isi deskripsi event..." value="{{ old('description', $event->description) }}" required />

            <button type="submit" class="btn-submit" id="eventSubmitBtn">Simpan Perubahan</button>
        </form>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Edit event form loaded');
        });
    </script>
</body>
</html>