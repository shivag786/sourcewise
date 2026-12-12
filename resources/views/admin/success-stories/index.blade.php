@extends('admin.layout')
@section('title', 'Success stories')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('story', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.success-stories.create') }}"><x-admin.icon name="plus" />Add success story</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'success-stories', 'single' => 'success story', 'columns' => ['name' => 'Name', 'role' => 'Role', 'company' => 'Company'], 'image' => true, 'toggle' => true])
@endsection
