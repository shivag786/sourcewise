@extends('admin.layout')
@section('title', 'Testimonials')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('testimonial', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.testimonials.create') }}"><x-admin.icon name="plus" />Add testimonial</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'testimonials', 'single' => 'testimonial', 'columns' => ['name' => 'Name', 'title' => 'Title', 'quote' => 'Quote'], 'toggle' => true])
@endsection
