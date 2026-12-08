@extends('admin.layout')
@section('title', $testimonial->exists ? 'Edit testimonial' : 'Add testimonial')

@section('content')
    <a class="back" href="{{ route('admin.testimonials.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif
        <x-admin.input name="quote" label="Quote" :value="$testimonial->quote" rows="4" />
        <div class="grid2">
            <x-admin.input name="name" label="Name" :value="$testimonial->name" />
            <x-admin.input name="title" label="Job title and company" :value="$testimonial->title" />
        </div>
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$testimonial->exists ? $testimonial->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.testimonials.index')])
    </form>
@endsection
