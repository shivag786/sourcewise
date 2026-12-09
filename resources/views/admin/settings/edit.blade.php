@extends('admin.layout')
@section('title', 'Settings')
@section('subtitle', 'Brand, fonts, contact details, enquiries and search engine settings for the whole website.')

@section('content')
    <nav class="tabs-nav" aria-label="Settings sections">
        @foreach ($groups as $group => $fields)
            <a href="#{{ \Illuminate\Support\Str::slug($group) }}">{{ $group }}</a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="form" style="max-width:860px">
        @csrf @method('PUT')

        @foreach ($groups as $group => $fields)
            <section class="card form" id="{{ \Illuminate\Support\Str::slug($group) }}" style="scroll-margin-top:20px">
                <h2 class="section-title" style="margin:0">{{ $group }}</h2>

                @if ($group === 'Fonts')
                    <p class="hint" style="margin:-10px 0 0">Preview: <span id="font-preview" style="font-size:22px; color:var(--text); margin-left:8px">Dedicated staff for UK businesses</span></p>
                @endif

                @foreach ($fields as $key => [$label, $type, $default, $help])
                    @php $value = $values[$key] ?? null; @endphp

                    @if ($type === 'image')
                        <div>
                            <x-admin.image :name="$key" :label="$label" :current="$value" />
                            @if ($help)<small class="muted-help">{{ $help }}</small>@endif
                            @if ($value)
                                <label class="remove-img"><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove this image</label>
                            @endif
                        </div>
                    @elseif ($type === 'toggle')
                        <div>
                            <x-admin.checkbox :name="$key" :label="$label" :checked="$value === '1'" />
                            @if ($help)<small class="muted-help" style="margin-left:56px">{{ $help }}</small>@endif
                        </div>
                    @elseif (str_starts_with($type, 'select'))
                        <label class="field">
                            <span>{{ $label }}</span>
                            <select name="{{ $key }}" data-font-select="{{ $key }}">
                                @foreach ($fonts as $font)
                                    <option value="{{ $font }}" @selected(old($key, $value) === $font)>{{ $font }}</option>
                                @endforeach
                            </select>
                            @if ($help)<small>{{ $help }}</small>@endif
                            @error($key)<em class="error">{{ $message }}</em>@enderror
                        </label>
                    @else
                        <x-admin.input :name="$key" :label="$label" :value="$value" :help="$help" :rows="$type === 'textarea' ? 3 : null" />
                    @endif
                @endforeach

                @if ($group === 'Enquiries')
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
                        <button class="btn ghost" type="submit" form="test-mail"><x-admin.icon name="mail" />Send a test email</button>
                        <small class="muted-help">Save your changes first. Mail server details (SMTP) live in the server’s .env file.</small>
                    </div>
                @endif
            </section>
        @endforeach

        <div class="save-bar"><button class="btn"><x-admin.icon name="check" />Save settings</button></div>
    </form>

    <form id="test-mail" method="POST" action="{{ route('admin.settings.test-mail') }}">@csrf</form>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?{{ collect(config('settings.fonts'))->map(fn ($f) => 'family=' . $f[0])->implode('&') }}&display=swap">
<script>
    // Live preview of the chosen fonts
    (function () {
        var preview = document.getElementById('font-preview');
        var heading = document.querySelector('[data-font-select="font_heading"]');
        var body = document.querySelector('[data-font-select="font_body"]');
        if (!preview || !heading) return;
        var small = document.createElement('span');
        small.style.cssText = 'display:block; font-size:15px; margin-top:4px; color:var(--muted)';
        small.textContent = 'You interview and choose. We employ, equip and manage them.';
        preview.after(small);
        function update() {
            preview.style.fontFamily = '"' + heading.value + '"';
            preview.style.fontWeight = 800;
            small.style.fontFamily = '"' + body.value + '"';
        }
        heading.addEventListener('change', update);
        body.addEventListener('change', update);
        update();
    })();
</script>
@endpush
