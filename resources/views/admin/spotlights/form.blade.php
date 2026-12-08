@extends('admin.layout')
@section('title', $spotlight->exists ? 'Edit spotlight' : 'Add spotlight')

@section('content')
    <a class="back" href="{{ route('admin.spotlights.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" enctype="multipart/form-data" class="card form"
          action="{{ $spotlight->exists ? route('admin.spotlights.update', $spotlight) : route('admin.spotlights.store') }}">
        @csrf
        @if ($spotlight->exists) @method('PUT') @endif
        <x-admin.input name="label" label="Department" :value="$spotlight->label" />
        <div class="grid2">
            <x-admin.input name="h1" label="Heading, first line" :value="$spotlight->h1" />
            <x-admin.input name="h2" label="Heading, second line" :value="$spotlight->h2" />
        </div>
        <x-admin.input name="body" label="Text" :value="$spotlight->body" rows="4" />
        <x-admin.input name="checks" label="Tick points" :value="implode(PHP_EOL, $spotlight->checks ?? [])" rows="5" help="One per line." />
        <div class="grid2">
            <x-admin.input name="cta" label="Button text" :value="$spotlight->cta" />
            <x-admin.input name="tags" label="Tag line" :value="$spotlight->tags" />
        </div>
        <x-admin.input name="alt" label="Image description" :value="$spotlight->alt" />
        <x-admin.image :current="$spotlight->image" />
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$spotlight->exists ? $spotlight->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.spotlights.index')])
    </form>
@endsection
