@props(['field', 'value' => null])
@php
    $name = $field['name'];
    $type = $field['type'] ?? 'text';
    $id = 'f-'.$name;
    $class = 'input'.($errors->has($name) ? ' invalid' : '');
@endphp
<div class="field {{ ($field['full'] ?? false) ? 'full' : '' }}">
    <label for="{{ $id }}">{{ $field['label'] }} @if ($field['required'] ?? false)<span class="req">*</span>@endif</label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="3" class="{{ $class }}" placeholder="{{ $field['placeholder'] ?? '' }}">{{ $value }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="{{ $class }}">
            <option value="">Pilih {{ strtolower($field['label']) }}</option>
            @foreach ($field['options'] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" class="{{ $class }}"
               placeholder="{{ $field['placeholder'] ?? '' }}" @isset($field['min']) min="{{ $field['min'] }}" @endisset>
    @endif

    @if (! empty($field['hint']))<p class="hint">{{ $field['hint'] }}</p>@endif
    @error($name)<p class="error">{{ $message }}</p>@enderror
</div>
