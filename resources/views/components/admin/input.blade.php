@props(['name', 'label', 'value' => null, 'type' => 'text', 'rows' => null, 'help' => null])
@php $key = str_replace(['[', ']'], ['.', ''], $name); @endphp

<label class="field">
    <span>{{ $label }}</span>
    @if ($rows)
        <textarea name="{{ $name }}" rows="{{ $rows }}" {{ $attributes }}>{{ old($key, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($key, $value) }}" {{ $attributes }}>
    @endif
    @if ($help)<small>{{ $help }}</small>@endif
    @error($key)<em class="error">{{ $message }}</em>@enderror
</label>
