@extends('admin.layout')
@section('title', $story->exists ? 'Edit success story' : 'Add success story')

@section('content')
    <a class="back" href="{{ route('admin.success-stories.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" enctype="multipart/form-data" class="card form"
          action="{{ $story->exists ? route('admin.success-stories.update', $story) : route('admin.success-stories.store') }}">
        @csrf
        @if ($story->exists) @method('PUT') @endif
        <div class="grid2">
            <x-admin.input name="name" label="Name" :value="$story->name" />
            <x-admin.input name="role" label="Role / job title" :value="$story->role" />
            <x-admin.input name="company" label="Company (optional)" :value="$story->company" />
        </div>
        <x-admin.input name="story" label="Their story (in their own words)" :value="$story->story" rows="6" />
        <x-admin.image label="Photo" :current="$story->image" />
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$story->exists ? $story->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.success-stories.index')])
    </form>
@endsection
