<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Status Tour Guide</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="form-body">
    <x-header-dashboard/>

    <div class="form-container form-edit-status">
        <div class="form-header-with-back">
            <x-btn-kembali url="{{ route('tourguide.index') }}" />
            <h2>Edit Status</h2>
        </div>

        <form action="{{ route('tourguide.update', $tourguide->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="edit-status-wrapper">
                <div class="edit-status-image">
                    <input type="file" id="gambar_profil_input" name="gambar_profil" class="hidden-file-input">
                    
                    @php
                        $img = $tourguide->gambar_muka ? asset('storage/'.$tourguide->gambar_muka) : asset('images/default_guide.jpg');
                        $aktif = ($tourguide->is_active ?? 1) ? 'Tersedia' : 'Tidak Tersedia';
                    @endphp

                    <div class="profile-image-box" id="profile-box-trigger">
                        <img src="{{ $img }}" alt="Foto Guide" class="profile-img" id="current-profile-img">
                        
                        <span class="edit-icon-overlay" title="Ganti Foto">
                            <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width: 16px; height: 16px; object-fit: contain;">
                        </span>
                    </div>
                </div>

                <div class="edit-status-fields">
                    <input type="text" name="nama_lengkap" class="standard-input" value="{{ old('nama_lengkap', $tourguide->nama_lengkap) }}">
                    <input type="text" name="asal_operator" class="standard-input" value="{{ old('asal_operator', $tourguide->asal_operator) }}">
                    <input type="tel" name="telepon" class="standard-input" value="{{ old('telepon', $tourguide->telepon) }}">
                    <textarea name="keahlian" class="standard-input textarea-keahlian">{{ old('keahlian', $tourguide->keahlian) }}</textarea>
                </div>
            </div>

            <label class="status-label">Pilih Status</label>
            <div class="status-options">
                <button type="button" class="btn-status btn-tersedia {{ $aktif === 'Tersedia' ? 'active' : '' }}">Tersedia</button>
                <button type="button" class="btn-status btn-tidak-tersedia {{ $aktif === 'Tidak Tersedia' ? 'active' : '' }}">Tidak Tersedia</button>
                <input type="hidden" name="status_ketersediaan" id="status_ketersediaan" value="{{ $aktif }}">
            </div>

            <button type="submit" class="btn-submit btn-simpan">Simpan</button>
        </form>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusInput = document.getElementById('status_ketersediaan');
            document.querySelectorAll('.btn-status').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('.btn-status').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    statusInput.value = this.textContent.trim();
                });
            });

            const profileBox = document.getElementById('profile-box-trigger');
            const fileInput = document.getElementById('gambar_profil_input');
            const currentImg = document.getElementById('current-profile-img');

            profileBox.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        currentImg.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>