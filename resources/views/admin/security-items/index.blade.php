@extends('admin.layout')
@section('title', 'Security')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('security item', $items->count()))
@section('actions')<a class="btn" href="{{ route('admin.security-items.create') }}"><x-admin.icon name="plus" />Add security item</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'security-items', 'single' => 'security item', 'columns' => ['title' => 'Title', 'text' => 'Text']])
@endsection
