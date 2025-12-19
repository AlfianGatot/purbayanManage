<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tour Guide</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container">
        <div class="form-header">
            <x-btn-kembali url="{{ route('tourguide.index') }}" />
            <h2>Tambah Tour Guide</h2>
        </div>

        <form action="{{ route('tourguide.store') }}" method="POST" enctype="multipart/form-data" class="tourguide-form">
            @csrf

            <x-form.input label="Nama Lengkap" name="nama_lengkap" placeholder="Isi nama lengkap disini..." />
            <x-form.input label="Asal Operator" name="asal_operator" placeholder="Isi asal operator disini..." />
            <x-form.input label="Nomor Telepon" name="telepon" type="tel" placeholder="Isi nomor telepon disini..." />
            
            <x-form.textarea label="Keahlian Tour Guide" name="keahlian" placeholder="Isi keahlian tour guide disini..." />
            
            <x-form.file-upload name="gambar_muka" label="Gambar" />

            <button type="submit" class="btn-submit">Tambahkan Tour Guide</button>
        </form>
    </div>
</body>
</html>