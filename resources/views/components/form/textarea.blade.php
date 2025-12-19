@props([
    'name',
    'label',
    'placeholder' => 'Isi deskripsi di sini...',
    'value' => null,
    'rows' => 4,
])

@php
    // Ubah bracket notation menjadi dot notation agar old() berfungsi pada field array
    $oldKey = preg_replace('/\[(\w+)\]/', '.$1', $name);
    $content = old($oldKey, $value ?? ($slot ?? ''));
@endphp

<label for="{{ $name }}">{{ $label }}</label>

<textarea
    id="{{ $name }}"
    name="{{ $name }}"
    placeholder="{{ $placeholder }}"
    rows="{{ $rows }}"
    {{ $attributes->merge(['class' => 'standard-input']) }}
>{{ $content }}</textarea>

@error($oldKey)
    <p class="error-message">{{ $message }}</p>
@enderror
@error($name)
    <p class="error-message">{{ $message }}</p>
@enderror