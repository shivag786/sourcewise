@extends('admin.layout')
@section('title', $step->exists ? 'Edit step' : 'Add step')

@section('content')
    <a class="back" href="{{ route('admin.steps.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $step->exists ? route('admin.steps.update', $step) : route('admin.steps.store') }}">
        @csrf
        @if ($step->exists) @method('PUT') @endif
        <div class="grid2">
            <x-admin.input name="num" label="Number" :value="$step->num" />
            <x-admin.input name="when" label="When" :value="$step->when" help="e.g. Day 1–2" />
        </div>
        <x-admin.input name="title" label="Title" :value="$step->title" />
        <x-admin.input name="text" label="Text" :value="$step->text" rows="3" />

        @include('admin.partials.form-actions', ['back' => route('admin.steps.index')])
    </form>
@endsection
