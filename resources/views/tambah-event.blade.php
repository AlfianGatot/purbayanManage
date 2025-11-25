<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Event</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('kategori') }}" />
            <h2>Tambah Produk Event</h2>
        </div>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data" class="event-form">
            @csrf

            <x-form.input 
                label="Nama Produk Event" 
                name="title" 
                placeholder="Isi nama produk event disini..." 
                value="{{ old('title') }}"
                required
            />
            
            <x-form.input 
                label="Alamat" 
                name="address" 
                placeholder="Isi alamat disini..." 
                value="{{ old('address') }}"
                required
            />
            
            <x-form.input 
                label="Link Google Maps" 
                name="maps_link" 
                type="url" 
                placeholder="Isi link google maps disini..." 
                value="{{ old('maps_link') }}"
            />
            
            <x-form.input 
                label="Nomor Telepon" 
                name="phone" 
                type="tel" 
                placeholder="Isi nomor telepon disini..." 
                value="{{ old('phone') }}"
                required
            />

            <x-form.input 
                label="Tempat Event" 
                name="venue" 
                placeholder="Isi tempat event disini..." 
                value="{{ old('venue') }}"
                required
            />

            <x-form.input 
                label="Penyelenggara" 
                name="organizer" 
                placeholder="Isi nama penyelenggara disini..." 
                value="{{ old('organizer') }}"
                required
            />

            <x-form.input 
                label="Harga Tiket" 
                name="ticket_price" 
                type="number" 
                placeholder="Isi harga tiket disini..." 
                value="{{ old('ticket_price') }}"
                required
            />

            <x-form.textarea 
                label="Ketentuan" 
                name="terms" 
                placeholder="Isi ketentuan produk disini..." 
                value="{{ old('terms') }}"
            />

            <x-form.textarea 
                label="Fasilitas" 
                name="facilities" 
                placeholder="Isi fasilitas disini..." 
                value="{{ old('facilities') }}"
            />
            
            <h3>Durasi Event</h3>
            
            <div class="event-duration-box">
                <div class="duration-input-group">
                    <label for="start_date">Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="standard-input" 
                           value="{{ old('start_date') }}" required>
                </div>
                
                <div class="duration-input-group">
                    <label for="end_date">Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="standard-input" 
                           value="{{ old('end_date') }}" required>
                </div>
                
                <div class="duration-input-group">
                    <label for="start_time">Waktu Mulai</label>
                    <input type="time" id="start_time" name="start_time" class="standard-input" 
                           value="{{ old('start_time', '08:00') }}" required>
                </div>
            </div>

            <x-form.textarea 
                label="Deskripsi Produk Event" 
                name="description" 
                placeholder="Isi deskripsi produk event disini..." 
                value="{{ old('description') }}"
                required
            />
            
            <x-form.file-upload name="main_image" label="Gambar" />

            <button type="submit" class="btn-submit">Tambahkan Produk</button>
        </form>
    </div>
</body>
</html>