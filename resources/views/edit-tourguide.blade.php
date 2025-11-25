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

        <form action="{{ route('tourguide.update', 1) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="edit-status-wrapper">
                <div class="edit-status-image">
                    <input type="file" id="gambar_profil_input" name="gambar_profil" class="hidden-file-input">
                    
                    <div class="profile-image-box" id="profile-box-trigger">
                        <img src="{{ asset('images/default_guide.jpg') }}" alt="Foto Guide" class="profile-img" id="current-profile-img">
                        
                        <span class="edit-icon-overlay" title="Ganti Foto">
                            <img src="{{ asset('images/Edit.png') }}" alt="Edit" style="width: 16px; height: 16px; object-fit: contain;">
                        </span>
                    </div>
                </div>

                <div class="edit-status-fields">
                    <input type="text" name="nama_lengkap" class="standard-input" value="Alfian">
                    <input type="text" name="asal_operator" class="standard-input" value="Operator A">
                    <input type="tel" name="telepon" class="standard-input" value="081233334">
                    <textarea name="keahlian" class="standard-input textarea-keahlian">Bahasa Inggris, Bahasa Spanyol</textarea>
                </div>
            </div>

            <label class="status-label">Pilih Status</label>
            <div class="status-options">
                <button type="button" class="btn-status btn-tersedia">Tersedia</button>
                <button type="button" class="btn-status btn-tidak-tersedia active">Tidak Tersedia</button>
                <input type="hidden" name="status_ketersediaan" id="status_ketersediaan" value="Tidak Tersedia">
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
                    statusInput.value = this.textContent;
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
        // ... (Logika status Tersedia/Tidak Tersedia yang sudah ada) ...
        
        // --- LOGIKA UPLOAD GAMBAR BARU ---
        const profileBox = document.getElementById('profile-box-trigger');
        const fileInput = document.getElementById('gambar_profil_input');
        const currentImg = document.getElementById('current-profile-img');

        // 1. Memicu klik input file saat area gambar diklik
        profileBox.addEventListener('click', function() {
            fileInput.click();
        });

        // 2. Menampilkan preview gambar baru saat file dipilih
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImg.src = e.target.result; // Mengganti sumber gambar
                };
                reader.readAsDataURL(file);
            }
        });
    });
    </script>
</body>
</html>