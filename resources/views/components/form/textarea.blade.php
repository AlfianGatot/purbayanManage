@props(['name', 'label', 'placeholder' => 'Isi deskripsi di sini...', 'value' => ''])

<label for="{{ $name }}">{{ $label }}</label>

<textarea 
    id="{{ $name }}" 
    name="{{ $name }}" 
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => 'standard-input']) }}
>{{ old($name, $value ?? $slot) }}</textarea>

@error($name)
    <p class="error-message">{{ $message }}</p>
@enderror