@extends('admin.layout')
@section('title', 'Guarantees')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('guarantee', $items->count()))
@section('actions')<a class="btn" href="{{ route('admin.guarantees.create') }}"><x-admin.icon name="plus" />Add guarantee</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'guarantees', 'single' => 'guarantee', 'columns' => ['title' => 'Title', 'big' => 'Highlight']])
@endsection
