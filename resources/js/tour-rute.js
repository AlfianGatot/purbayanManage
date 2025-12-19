document.addEventListener('DOMContentLoaded', function() {
    let ruteCounter = 3; // Mulai dari 3 karena sudah ada Mulai(0), 1(1), Selesai(2)
    let pointCounter = 2; // Counter untuk Point (Point 1 sudah ada)

    // Fungsi tambah rute
    const btnTambahRute = document.getElementById('btn-tambah-rute');
    if (btnTambahRute) {
        btnTambahRute.addEventListener('click', function() {
            tambahRute();
        });
    }

    function tambahRute() {
        const container = document.getElementById('rute-container');
        const ruteSelesai = container.querySelector('.rute-row:last-child'); // Ambil rute "Selesai"
        
        if (!ruteSelesai) {
            console.error('Rute selesai tidak ditemukan');
            return;
        }
        
        // Buat elemen rute baru
        const newRuteHtml = createNewRouteHTML(ruteCounter, pointCounter);
        
        // Insert sebelum rute "Selesai"
        ruteSelesai.insertAdjacentHTML('beforebegin', newRuteHtml);
        
        ruteCounter++;
        pointCounter++;
        
        // Update rute selesai index
        updateSelesaiIndex();
        
        console.log(`Rute baru ditambahkan: Point ${pointCounter - 1}, Index: ${ruteCounter - 1}`);
    }

    function createNewRouteHTML(index, pointNum) {
        return `
            <div class="rute-row" data-index="${index}">
                <div class="rute-status status-${pointNum}">
                    ${pointNum}
                </div>
                <div class="rute-inputs">
                    <input type="text" 
                           name="rute[${index}][tempat]" 
                           placeholder="Isi nama tempat disini..." 
                           class="rute-tempat"
                           required>
                    <input type="text" 
                           name="rute[${index}][deskripsi]" 
                           placeholder="Deskripsi Perjalanan"
                           class="rute-deskripsi">
                    <input type="text" 
                           name="rute[${index}][durasi]" 
                           placeholder="Isi durasi waktu perjalanan disini..."
                           class="rute-durasi">
                </div>
                <button type="button" class="btn-hapus-rute" onclick="hapusRute(${index})">
                    <svg width="16" height="16" fill="white" viewBox="0 0 24 24">
                        <path d="M3 6h18v2H3V6zm2 3h14l-1 13H6L5 9zm7-6a2 2 0 0 1 2 2v1H10V5a2 2 0 0 1 2-2z"/>
                    </svg>
                </button>
            </div>
        `;
    }

    // Fungsi hapus rute (global function)
    window.hapusRute = function(index) {
        const ruteRow = document.querySelector(`[data-index="${index}"]`);
        if (ruteRow) {
            // Cek apakah ini bukan rute Mulai atau Selesai
            const statusElement = ruteRow.querySelector('.rute-status');
            const statusText = statusElement.textContent.trim();
            
            if (statusText === 'Mulai' || statusText === 'Selesai') {
                alert('Rute Mulai dan Selesai tidak dapat dihapus!');
                return;
            }
            
            ruteRow.remove();
            updatePointNumbers();
            updateSelesaiIndex();
            
            console.log(`Rute index ${index} dihapus`);
        }
    }

    // Update nomor point setelah hapus
    function updatePointNumbers() {
        const ruteRows = document.querySelectorAll('#rute-container .rute-row');
        let pointNum = 1;
        
        ruteRows.forEach((row, index) => {
            const statusDiv = row.querySelector('.rute-status');
            const statusText = statusDiv.textContent.trim();
            const inputs = row.querySelectorAll('input');
            
            // Update name attributes untuk semua input
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    input.setAttribute('name', newName);
                }
            });
            
            // Update data-index
            row.setAttribute('data-index', index);
            
            // Update status text dan class (skip Mulai dan Selesai)
            if (statusText !== 'Mulai' && statusText !== 'Selesai') {
                statusDiv.textContent = pointNum.toString();
                statusDiv.className = `rute-status status-${pointNum}`;
                
                // Update onclick untuk button hapus
                const btnHapus = row.querySelector('.btn-hapus-rute');
                if (btnHapus) {
                    btnHapus.setAttribute('onclick', `hapusRute(${index})`);
                }
                
                pointNum++;
            }
        });
        
        // Update pointCounter untuk rute baru selanjutnya
        pointCounter = pointNum;
        ruteCounter = ruteRows.length;
    }

    // Update index untuk rute selesai
    function updateSelesaiIndex() {
        const ruteRows = document.querySelectorAll('#rute-container .rute-row');
        const selesaiRow = ruteRows[ruteRows.length - 1];
        
        if (!selesaiRow) return;
        
        const newIndex = ruteRows.length - 1;
        
        // Update name attributes untuk rute selesai
        const inputs = selesaiRow.querySelectorAll('input');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                const newName = name.replace(/\[\d+\]/, `[${newIndex}]`);
                input.setAttribute('name', newName);
            }
        });
        
        selesaiRow.setAttribute('data-index', newIndex);
    }

    // Validasi form sebelum submit

    // Auto-update button state
    function updateButtonState() {
        const ruteRows = document.querySelectorAll('#rute-container .rute-row');
        const btnTambah = document.getElementById('btn-tambah-rute');
        
        if (btnTambah) {
            // Maksimal 10 rute
            if (ruteRows.length >= 10) {
                btnTambah.disabled = true;
                btnTambah.textContent = 'Maksimal 10 Rute';
            } else {
                btnTambah.disabled = false;
                btnTambah.innerHTML = 'Tambahkan Rute <span class="plus-icon">+</span>';
            }
        }
    }

    // Observer untuk mendeteksi perubahan DOM
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                updateButtonState();
            }
        });
    });

    const container = document.getElementById('rute-container');
    if (container) {
        observer.observe(container, { childList: true });
        updateButtonState(); // Initial call
    }

    console.log('Tour Rute JavaScript initialized');
});
