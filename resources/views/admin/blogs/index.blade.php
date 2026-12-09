@extends('admin.layout')
@section('title', 'Blog')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('post', $items->count()) . ', ' . $items->filter(fn ($b) => str_starts_with($b->status, 'Published'))->count() . ' live on the website')
@section('actions')
    <a class="btn ghost" href="{{ route('blog.index') }}" target="_blank" rel="noopener"><x-admin.icon name="external" />View blog</a>
    <a class="btn" href="{{ route('admin.blogs.create') }}"><x-admin.icon name="plus" />Add post</a>
@endsection

@section('content')
    @include('admin.partials.table', [
        'route' => 'blogs', 'single' => 'blog post',
        'columns' => ['title' => 'Title', 'category' => 'Category', 'status' => 'Status'],
        'image' => true, 'toggle' => true, 'sortable' => false,
    ])
@endsection
