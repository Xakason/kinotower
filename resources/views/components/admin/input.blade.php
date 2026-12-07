@props(['name', 'label', 'value' => null, 'type' => 'text', 'hint' => null])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @if($hint)<small class="field-hint">{{ $hint }}</small>@endif
    @error($name)<small class="field-error" id="{{ $name }}-error">{{ $message }}</small>@enderror
</div>
