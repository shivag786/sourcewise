@props(['name', 'label', 'checked' => false])

<label class="switch">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    <span class="track"></span>
    <span>{{ $label }}</span>
</label>
