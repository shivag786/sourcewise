@extends('admin.layout')
@section('title', 'Spotlights')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('spotlight', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.spotlights.create') }}"><x-admin.icon name="plus" />Add spotlight</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'spotlights', 'single' => 'spotlight', 'columns' => ['label' => 'Department', 'h1' => 'Heading', 'cta' => 'Button'], 'image' => true, 'toggle' => true])
@endsection
