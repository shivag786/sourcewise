@extends('admin.layout')
@section('title', 'Case studies')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('case study', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.case-studies.create') }}"><x-admin.icon name="plus" />Add case study</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'case-studies', 'single' => 'case study', 'columns' => ['client' => 'Client', 'industry' => 'Industry', 'lead' => 'Result'], 'image' => true, 'toggle' => true])
@endsection
