@extends('admin.layout')
@section('title', $faq->exists ? 'Edit FAQ' : 'Add FAQ')

@section('content')
    <a class="back" href="{{ route('admin.faqs.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
        @csrf
        @if ($faq->exists) @method('PUT') @endif
        <x-admin.input name="question" label="Question" :value="$faq->question" />
        <x-admin.input name="answer" label="Answer" :value="$faq->answer" rows="5" />
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$faq->exists ? $faq->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.faqs.index')])
    </form>
@endsection
