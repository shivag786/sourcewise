@extends('admin.layout')
@section('title', $department->exists ? 'Edit department' : 'Add department')

@section('content')
    <a class="back" href="{{ route('admin.departments.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}">
        @csrf
        @if ($department->exists) @method('PUT') @endif

        <div class="grid2">
            @if ($department->exists)
                <x-admin.input name="id" label="ID" :value="$department->id" disabled help="The ID can’t be changed." />
            @else
                <x-admin.input name="id" label="ID" type="number" min="1" help="A number not used by another department." />
            @endif
            <x-admin.input name="slug" label="Slug" :value="$department->slug" help="Short code used on the site, e.g. fin." />
        </div>
        <x-admin.input name="label" label="Name" :value="$department->label" />

        @include('admin.partials.form-actions', ['back' => route('admin.departments.index')])
    </form>
@endsection
