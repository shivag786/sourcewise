@extends('admin.layout')
@section('title', 'How it works')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('step', $items->count()))
@section('actions')<a class="btn" href="{{ route('admin.steps.create') }}"><x-admin.icon name="plus" />Add step</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'steps', 'single' => 'step', 'columns' => ['title' => 'Title', 'num' => 'No.', 'when' => 'When']])
@endsection
