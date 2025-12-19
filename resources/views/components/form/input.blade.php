@props(['name', 'label', 'type' => 'text', 'placeholder' => 'Isi data di sini...', 'required' => false])

<label for="{{ $name }}">{{ $label }}</label>

<input 
    type="{{ $type }}" 
    id="{{ $name }}" 
    name="{{ $name }}" 
    placeholder="{{ $placeholder }}"
    {{ $required ? 'required' : '' }}
    {{ $attributes->merge(['class' => 'standard-input']) }}
>

@error($name)
    <p class="error-message">{{ $message }}</p>
@enderror