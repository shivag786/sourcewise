@extends('admin.layout')
@section('title', 'Settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card form">
        @csrf @method('PUT')

        @foreach ($settings as $key => $value)
            @php $label = ucfirst(str_replace(['img_', '_'], ['Image: ', ' '], $key)); @endphp
            @if (str_starts_with($key, 'img_'))
                <x-admin.image :name="'images[' . $key . ']'" :label="$label" :current="$value" />
            @else
                <x-admin.input :name="'settings[' . $key . ']'" :label="$label" :value="$value" />
            @endif
        @endforeach

        <div><button class="btn">Save settings</button></div>
    </form>
@endsection
