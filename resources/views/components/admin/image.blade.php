@props(['name' => 'image', 'label' => 'Image', 'current' => null])
@php $key = str_replace(['[', ']'], ['.', ''], $name); @endphp

<div class="field">
    <span>{{ $label }}</span>
    <label class="drop">
        <img data-preview alt="" @if ($current) src="{{ asset(config('admin.image_folder') . '/' . $current) }}" @else hidden @endif>
        <span class="drop-text">
            <x-admin.icon name="upload" />
            <strong>{{ $current ? 'Replace image' : 'Choose an image' }}</strong>
            <small>JPG, PNG or WebP, up to 4 MB.{{ $current ? ' Leave empty to keep the current one.' : '' }}</small>
        </span>
        <input type="file" name="{{ $name }}" accept="image/*" data-preview-input>
    </label>
    @error($key)<em class="error">{{ $message }}</em>@enderror
</div>
