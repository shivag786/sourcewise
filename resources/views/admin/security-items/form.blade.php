@extends('admin.layout')
@section('title', $security_item->exists ? 'Edit security item' : 'Add security item')

@section('content')
    <a class="back" href="{{ route('admin.security-items.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $security_item->exists ? route('admin.security-items.update', $security_item) : route('admin.security-items.store') }}">
        @csrf
        @if ($security_item->exists) @method('PUT') @endif
        <x-admin.input name="title" label="Title" :value="$security_item->title" />
        <x-admin.input name="text" label="Text" :value="$security_item->text" rows="2" />
        <x-admin.input name="icon" label="Icon (SVG code)" :value="$security_item->icon" rows="5" help="The <path> and <rect> tags that go inside a 24×24 SVG." style="font-family: monospace" />
        @if ($security_item->icon)
            <svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true">{!! $security_item->icon !!}</svg>
        @endif

        @include('admin.partials.form-actions', ['back' => route('admin.security-items.index')])
    </form>
@endsection
