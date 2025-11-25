@props(['name', 'label' => 'Gambar'])

<label for="{{ $name }}">{{ $label }}</label>

<div class="file-upload-box" id="box-{{ $name }}">
    <input type="file" id="input-{{ $name }}" name="{{ $name }}" class="hidden-file-input">
    <div class="file-upload-content">
        <span class="upload-icon">⬆️ Pilih File</span>
        <p>Masukkan Gambar</p>
    </div>
</div>

@error($name)
    <p class="error-message">{{ $message }}</p>
@enderror

<script>
    document.getElementById('box-{{ $name }}').addEventListener('click', function() {
        document.getElementById('input-{{ $name }}').click();
    });
    
    // Opsional: Menampilkan nama file yang dipilih
    document.getElementById('input-{{ $name }}').addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : 'Masukkan Gambar';
        this.closest('.file-upload-box').querySelector('p').textContent = fileName;
    });
</script>