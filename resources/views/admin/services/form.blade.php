@extends('admin.layout')
@section('title', $service->exists ? 'Edit service' : 'Add service')

@section('content')
    <a class="back" href="{{ route('admin.services.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" enctype="multipart/form-data" class="card form"
          action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if ($service->exists) @method('PUT') @endif
        <div class="grid2">
            <x-admin.input name="num" label="Number" :value="$service->num" help="Shown on the card, e.g. 01." />
            <x-admin.input name="title" label="Title" :value="$service->title" />
        </div>
        <x-admin.input name="description" label="Description" :value="$service->description" rows="4" />
        <x-admin.input name="tags" label="Tags" :value="implode(', ', $service->tags ?? [])" help="Separate with commas, e.g. Backend, Frontend, QA." />
        <x-admin.input name="alt" label="Image description" :value="$service->alt" help="Describes the image for screen readers." />
        <x-admin.image :current="$service->image" />
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$service->exists ? $service->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.services.index')])
    </form>
@endsection
