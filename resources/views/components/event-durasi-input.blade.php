
@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'required' => false
])

<div class="duration-input-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input 
        type="{{ $type }}" 
        id="{{ $name }}" 
        name="{{ $name }}" 
        class="standard-input flat-input-display" 
        value="{{ $value }}"
        @if($required) required @endif
    >
    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>