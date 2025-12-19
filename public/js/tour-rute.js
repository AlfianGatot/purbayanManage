let routeIndex = 2;
const maxRoutes = 12;

document.addEventListener('DOMContentLoaded', function() {
    const btnTambahRute = document.getElementById('btn-tambah-rute');
    const ruteContainer = document.getElementById('rute-container');
    
    if (btnTambahRute && ruteContainer) {
        btnTambahRute.addEventListener('click', addNewRoute);
    }
    
    updateRouteCount();
    updateDeleteButtons();
});

// Hapus validasi form submit yang menyebabkan alert
// function validateFormBeforeSubmit(e) {
//     // Validasi dihapus
// }

function addNewRoute() {
    const ruteContainer = document.getElementById('rute-container');
    const currentRoutes = ruteContainer.querySelectorAll('.rute-item');
    const currentCount = currentRoutes.length;
    
    if (currentCount >= maxRoutes) {
        alert('Maksimal 10 point perjalanan!');
        return;
    }
    
    // Cari dan hapus route "Selesai" sementara
    const selesaiRoute = ruteContainer.querySelector('.rute-item[data-status="Selesai"]');
    
    if (selesaiRoute) {
        selesaiRoute.remove();
    }
    
    // Buat route baru
    routeIndex++;
    const newIndex = currentCount - 1;
    const newRouteHtml = createRouteHtml(newIndex, routeIndex.toString(), true);
    
    ruteContainer.insertAdjacentHTML('beforeend', newRouteHtml);
    
    // Pasang ulang route "Selesai"
    const finalIndex = currentCount;
    const updatedSelesaiHtml = createRouteHtml(finalIndex, 'Selesai', false);
    ruteContainer.insertAdjacentHTML('beforeend', updatedSelesaiHtml);
    
    reorderRoutes();
    updateRouteCount();
    updateDeleteButtons();
}

function deleteRoute(index) {
    const routeItem = document.querySelector(`.rute-item[data-index="${index}"]`);
    if (routeItem && routeItem.dataset.status !== 'Mulai' && routeItem.dataset.status !== 'Selesai') {
        routeItem.remove();
        
        reorderRoutes();
        updateDeleteButtons();
        updateRouteCount();
    }
}

function createRouteHtml(index, status, canDelete = true) {
    const deleteButton = (canDelete && status !== 'Mulai' && status !== 'Selesai') ? 
        `<button type="button" class="btn-delete-rute" onclick="deleteRoute(${index})">
            <span class="delete-icon">×</span>
         </button>` : '';
         
    const statusDisplay = status === 'Mulai' ? 'Mulai' : 
                         status === 'Selesai' ? 'Selesai' : 
                         `Point ${status}`;
    
    return `
        <div class="rute-item" data-index="${index}" data-status="${status}">
            <div class="rute-header">
                <h4 class="rute-status">${statusDisplay}</h4>
                ${deleteButton}
            </div>
            
            <div class="rute-inputs">
                <div class="input-group">
                    <label for="rute_${index}_tempat">Nama Tempat</label>
                    <input 
                        type="text" 
                        id="rute_${index}_tempat" 
                        name="rute[${index}][tempat]" 
                        class="standard-input" 
                        placeholder="Isi nama tempat..."
                    >
                </div>
                
                <div class="input-group">
                    <label for="rute_${index}_deskripsi">Deskripsi Perjalanan</label>
                    <textarea 
                        id="rute_${index}_deskripsi" 
                        name="rute[${index}][deskripsi]" 
                        class="standard-textarea" 
                        placeholder="Isi deskripsi perjalanan..."
                        rows="3"
                    ></textarea>
                </div>
                
                <div class="input-group">
                    <label for="rute_${index}_durasi">Durasi</label>
                    <input 
                        type="text" 
                        id="rute_${index}_durasi" 
                        name="rute[${index}][durasi]" 
                        class="standard-input" 
                        placeholder="Misal: 15 menit, 1 jam"
                    >
                </div>
            </div>
        </div>
    `;
}

function reorderRoutes() {
    const ruteContainer = document.getElementById('rute-container');
    const routes = ruteContainer.querySelectorAll('.rute-item');
    
    routes.forEach((route, index) => {
        route.dataset.index = index;
        
        let status, statusDisplay;
        if (index === 0) {
            status = 'Mulai';
            statusDisplay = 'Mulai';
        } else if (index === routes.length - 1) {
            status = 'Selesai';
            statusDisplay = 'Selesai';
        } else {
            status = index.toString();
            statusDisplay = `Point ${index}`;
        }
        
        route.dataset.status = status;
        route.querySelector('.rute-status').textContent = statusDisplay;
        
        updateInputAttributes(route, index);
        
        const deleteBtn = route.querySelector('.btn-delete-rute');
        if (deleteBtn) {
            deleteBtn.setAttribute('onclick', `deleteRoute(${index})`);
        }
    });
}

function updateInputAttributes(routeElement, newIndex) {
    const inputs = routeElement.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        const name = input.name;
        if (name && name.includes('rute[')) {
            const fieldName = name.split('][')[1].replace(']', '');
            input.name = `rute[${newIndex}][${fieldName}]`;
            input.id = `rute_${newIndex}_${fieldName}`;
        }
    });
    
    const labels = routeElement.querySelectorAll('label');
    labels.forEach(label => {
        const forAttr = label.getAttribute('for');
        if (forAttr && forAttr.includes('rute_')) {
            const fieldName = forAttr.split('_')[2];
            label.setAttribute('for', `rute_${newIndex}_${fieldName}`);
        }
    });
}

function updateRouteCount() {
    const routes = document.querySelectorAll('.rute-item');
    const btnTambah = document.getElementById('btn-tambah-rute');
    
    if (routes.length >= maxRoutes && btnTambah) {
        btnTambah.style.display = 'none';
    } else if (btnTambah) {
        btnTambah.style.display = 'block';
    }
}

function updateDeleteButtons() {
    const routes = document.querySelectorAll('.rute-item');
    
    routes.forEach(route => {
        const status = route.dataset.status;
        const deleteBtn = route.querySelector('.btn-delete-rute');
        
        if (deleteBtn) {
            if (status !== 'Mulai' && status !== 'Selesai' && routes.length > 3) {
                deleteBtn.style.display = 'inline-block';
            } else {
                deleteBtn.style.display = 'none';
            }
        }
    });
}