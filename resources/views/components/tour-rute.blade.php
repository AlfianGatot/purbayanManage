@props([
    // baseName digunakan agar bisa dipakai di create/edit:
    // misal: name="rute" -> rute[0][tempat], rute[1][deskripsi], dst.
    'name' => 'rute',
    'routes' => collect(), // Illuminate\Support\Collection dari DB untuk prefilling
])

@php
    // helper untuk old() di array: rute[0][tempat] -> rute.0.tempat
    $old = function($index, $field, $default = null) use ($name) {
        $dot = preg_replace('/\[(\w+)\]/', '.$1', "{$name}[{$index}][{$field}]");
        return old($dot, $default);
    };

    $count = $routes->count();
@endphp

<div class="tour-route" id="rute-container">
    <h2>Rute Perjalanan</h2>
    
    @if($count > 0)
        @foreach($routes as $idx => $route)
            @if($route->id)
                <input type="hidden" name="{{ $name }}[{{ $idx }}][id]" value="{{ $route->id }}">
            @endif
            <div class="rute-item" data-index="{{ $idx }}" data-status="{{ $route->status ?? ($idx === 0 ? 'Mulai' : ($idx === ($count-1) ? 'Selesai' : 'Point')) }}">
                <div class="rute-header">
                    <h4 class="rute-status">{{ $route->status ?? ($idx === 0 ? 'Mulai' : ($idx === ($count-1) ? 'Selesai' : 'Point '.($idx))) }}</h4>
                    @if($idx > 0 && $idx < ($count-1))
                        <button type="button" class="btn-delete-rute" onclick="deleteRoute({{ $idx }})">
                            <span class="delete-icon">×</span>
                        </button>
                    @endif
                </div>
                <div class="rute-inputs">
                    <div class="input-group">
                        <label for="{{ $name }}_{{ $idx }}_tempat">Nama Tempat</label>
                        <input type="text" id="{{ $name }}_{{ $idx }}_tempat" name="{{ $name }}[{{ $idx }}][tempat]" class="standard-input"
                               placeholder="Isi nama tempat disini..." value="{{ $old($idx,'tempat', $route->place ?? '') }}" required>
                    </div>
                    <div class="input-group">
                        <label for="{{ $name }}_{{ $idx }}_deskripsi">Deskripsi Perjalanan</label>
                        <textarea id="{{ $name }}_{{ $idx }}_deskripsi" name="{{ $name }}[{{ $idx }}][deskripsi]" class="standard-textarea"
                                  placeholder="Deskripsi Perjalanan" rows="2">{{ $old($idx,'deskripsi', $route->description ?? '') }}</textarea>
                    </div>
                    <div class="input-group">
                        <label for="{{ $name }}_{{ $idx }}_durasi">Durasi</label>
                        <input type="text" id="{{ $name }}_{{ $idx }}_durasi" name="{{ $name }}[{{ $idx }}][durasi]" class="standard-input"
                               placeholder="Isi durasi waktu perjalanan disini..." value="{{ $old($idx,'durasi', $route->duration ?? '') }}">
                    </div>
                </div>
            </div>
        @endforeach
    @else
    <div class="rute-item" data-index="0" data-status="Mulai">
        <div class="rute-header">
            <h4 class="rute-status">Mulai</h4>
        </div>
        <div class="rute-inputs">
            <div class="input-group">
                <label for="{{ $name }}_0_tempat">Nama Tempat</label>
                  <input type="text" id="{{ $name }}_0_tempat" name="{{ $name }}[0][tempat]" class="standard-input"
                      placeholder="Isi nama tempat disini..." value="{{ $old(0,'tempat','') }}" required>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_0_deskripsi">Deskripsi Perjalanan</label>
                <textarea id="{{ $name }}_0_deskripsi" name="{{ $name }}[0][deskripsi]" class="standard-textarea"
                          placeholder="Deskripsi Perjalanan" rows="2">{{ $old(0,'deskripsi','') }}</textarea>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_0_durasi">Durasi</label>
                  <input type="text" id="{{ $name }}_0_durasi" name="{{ $name }}[0][durasi]" class="standard-input"
                      placeholder="Isi durasi waktu perjalanan disini..." value="{{ $old(0,'durasi','') }}">
            </div>
        </div>
    </div>

    <div class="rute-item" data-index="1" data-status="1">
        <div class="rute-header">
            <h4 class="rute-status">Point 1</h4>
            {{-- Tombol Hapus menggunakan karakter '×' --}}
            <button type="button" class="btn-delete-rute" onclick="deleteRoute(1)">
                <span class="delete-icon">×</span>
            </button>
        </div>
        <div class="rute-inputs">
            <div class="input-group">
                <label for="{{ $name }}_1_tempat">Nama Tempat</label>
                  <input type="text" id="{{ $name }}_1_tempat" name="{{ $name }}[1][tempat]" class="standard-input"
                      placeholder="Isi nama tempat disini..." value="{{ $old(1,'tempat','') }}" required>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_1_deskripsi">Deskripsi Perjalanan</label>
                <textarea id="{{ $name }}_1_deskripsi" name="{{ $name }}[1][deskripsi]" class="standard-textarea"
                          placeholder="Deskripsi Perjalanan" rows="2">{{ $old(1,'deskripsi','') }}</textarea>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_1_durasi">Durasi</label>
                  <input type="text" id="{{ $name }}_1_durasi" name="{{ $name }}[1][durasi]" class="standard-input"
                      placeholder="Isi durasi waktu perjalanan disini..." value="{{ $old(1,'durasi','') }}">
            </div>
        </div>
    </div>

    <div class="rute-item" data-index="2" data-status="Selesai">
        <div class="rute-header">
            <h4 class="rute-status">Selesai</h4>
        </div>
        <div class="rute-inputs">
            <div class="input-group">
                <label for="{{ $name }}_2_tempat">Nama Tempat</label>
                  <input type="text" id="{{ $name }}_2_tempat" name="{{ $name }}[2][tempat]" class="standard-input"
                      placeholder="Isi nama tempat disini..." value="{{ $old(2,'tempat','') }}" required>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_2_deskripsi">Deskripsi Perjalanan</label>
                <textarea id="{{ $name }}_2_deskripsi" name="{{ $name }}[2][deskripsi]" class="standard-textarea"
                          placeholder="Deskripsi Perjalanan" rows="2">{{ $old(2,'deskripsi','') }}</textarea>
            </div>
            <div class="input-group">
                <label for="{{ $name }}_2_durasi">Durasi</label>
                  <input type="text" id="{{ $name }}_2_durasi" name="{{ $name }}[2][durasi]" class="standard-input"
                      placeholder="Isi durasi waktu perjalanan disini..." value="{{ $old(2,'durasi','') }}">
            </div>
        </div>
    </div>
    @endif

    <button type="button" class="btn-tambah-rute" id="btn-tambah-rute">
        Tambahkan Rute <span class="plus-icon">+</span>
    </button>
</div>



@push('scripts')
<script src="{{ asset('js/tour-rute.js') }}"></script>
@endpush
