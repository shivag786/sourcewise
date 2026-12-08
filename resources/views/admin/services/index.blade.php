@extends('admin.layout')
@section('title', 'Services')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('service', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.services.create') }}"><x-admin.icon name="plus" />Add service</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'services', 'single' => 'service', 'columns' => ['title' => 'Title', 'num' => 'No.', 'tags' => 'Tags'], 'image' => true, 'toggle' => true])
@endsection
