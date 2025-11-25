{{-- filepath: resources/views/components/tour-rute.blade.php --}}

@props([
    'status' => '',
    'index' => 0,
    'canDelete' => true,
    'place' => '',
    'description' => '',
    'duration' => ''
])

<div class="rute-item" data-index="{{ $index }}">
    {{-- Status untuk tampilan visual --}}
    <div class="rute-header">
        <h4 class="rute-status">{{ $status }}</h4>
        @if($canDelete && $status !== 'Mulai' && $status !== 'Selesai')
            <button type="button" class="btn-delete-rute" onclick="deleteRoute({ $index })">
                <span class="delete-icon">×</span>
            </button>
        @endif
    </div>
    
    {{-- Input data rute --}}
    <div class="rute-inputs">
        <div class="input-group">
            <label for="rute_{{ $index }}_tempat">Nama Tempat</label>
            <input 
                type="text" 
                id="rute_{{ $index }}_tempat" 
                name="rute[{{ $index }}][tempat]" 
                class="standard-input" 
                placeholder="Isi nama tempat..."
                value="{{ old('rute.'.$index.'.tempat', $place) }}"
                required
            >
        </div>
        
        <div class="input-group">
            <label for="rute_{{ $index }}_deskripsi">Deskripsi Perjalanan</label>
            <textarea 
                id="rute_{{ $index }}_deskripsi" 
                name="rute[{{ $index }}][deskripsi]" 
                class="standard-textarea" 
                placeholder="Isi deskripsi perjalanan..."
                rows="3"
            >{{ old('rute.'.$index.'.deskripsi', $description) }}</textarea>
        </div>
        
        <div class="input-group">
            <label for="rute_{{ $index }}_durasi">Durasi</label>
            <input 
                type="text" 
                id="rute_{{ $index }}_durasi" 
                name="rute[{{ $index }}][durasi]" 
                class="standard-input" 
                placeholder="Misal: 15 menit, 1 jam"
                value="{{ old('rute.'.$index.'.durasi', $duration) }}"
            >
        </div>
    </div>
</div>

<style>
    .rute-item {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 1rem;
        align-items: start;
        margin-bottom: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .rute-item:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .rute-status {
        padding: 0.5rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        text-align: center;
        white-space: nowrap;
        align-self: start;
    }

    .status-mulai {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: #166534;
        border: 2px solid #22c55e;
    }

    .rute-item:has(.status-mulai) {
        border-left-color: #22c55e;
    }

    .status-selesai {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 2px solid #f59e0b;
    }

    .rute-item:has(.status-selesai) {
        border-left-color: #f59e0b;
    }

    .status-point1,
    .status-point2,
    .status-point3,
    .status-point4,
    .status-point5,
    .status-point6,
    .status-point7,
    .status-point8,
    .status-point9 {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 2px solid #3b82f6;
    }

    .rute-item:has([class*="status-point"]) {
        border-left-color: #3b82f6;
    }

    .rute-inputs {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.5rem;
    }

    .rute-inputs input {
        padding: 0.75rem;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        font-size: 0.9rem;
        transition: border-color 0.2s ease;
    }

    .rute-inputs input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .rute-tempat {
        font-weight: 600;
    }

    .btn-hapus-rute {
        background-color: #ef4444;
        color: white;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        align-self: start;
    }

    .btn-hapus-rute:hover {
        background-color: #dc2626;
        transform: scale(1.1);
    }

    @media (max-width: 768px) {
        .rute-item {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .rute-status {
            justify-self: start;
        }
    }
</style>