@extends('admin.layout')
@section('title', 'FAQs')
@section('subtitle', $items->count() . ' ' . \Illuminate\Support\Str::plural('FAQ', $items->count()) . ', ' . $items->where('is_active', true)->count() . ' shown on the website')
@section('actions')<a class="btn" href="{{ route('admin.faqs.create') }}"><x-admin.icon name="plus" />Add FAQ</a>@endsection

@section('content')
    @include('admin.partials.table', ['route' => 'faqs', 'single' => 'FAQ', 'columns' => ['question' => 'Question', 'answer' => 'Answer'], 'toggle' => true])
@endsection
