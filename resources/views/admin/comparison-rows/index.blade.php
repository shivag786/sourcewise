@extends('admin.layout')
@section('title', 'Comparison table')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('row', $items->count()))
@section('actions')<a class="btn" href="{{ route('admin.comparison-rows.create') }}"><x-admin.icon name="plus" />Add row</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'comparison-rows', 'single' => 'row', 'columns' => ['label' => 'Row', 'us' => 'Sourcewise', 'inhouse' => 'In-house', 'freelancer' => 'Freelancer', 'is_ok' => 'Plus']])
@endsection
