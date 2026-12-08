@extends('admin.layout')
@section('title', $guarantee->exists ? 'Edit guarantee' : 'Add guarantee')

@section('content')
    <a class="back" href="{{ route('admin.guarantees.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $guarantee->exists ? route('admin.guarantees.update', $guarantee) : route('admin.guarantees.store') }}">
        @csrf
        @if ($guarantee->exists) @method('PUT') @endif
        <div class="grid2">
            <x-admin.input name="big" label="Highlight" :value="$guarantee->big" help="The large text, e.g. 30 days." />
            <x-admin.input name="title" label="Title" :value="$guarantee->title" />
        </div>
        <x-admin.input name="text" label="Text" :value="$guarantee->text" rows="3" />

        @include('admin.partials.form-actions', ['back' => route('admin.guarantees.index')])
    </form>
@endsection
