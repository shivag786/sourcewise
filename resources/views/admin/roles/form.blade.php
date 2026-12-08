@extends('admin.layout')
@section('title', $role->exists ? 'Edit role' : 'Add role to ' . $department->label)

@section('content')
    <a class="back" href="{{ route('admin.departments.roles.index', $department) }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.departments.roles.store', $department) }}">
        @csrf
        @if ($role->exists) @method('PUT') @endif

        <x-admin.input name="name" label="Role name" :value="$role->name" />

        @if ($role->exists)
            <label class="field">
                <span>Department</span>
                <select name="department_id">
                    @foreach (\App\Models\Department::orderBy('id')->get() as $d)
                        <option value="{{ $d->id }}" @selected(old('department_id', $role->department_id) == $d->id)>{{ $d->label }}</option>
                    @endforeach
                </select>
            </label>
        @endif

        @include('admin.partials.form-actions', ['back' => route('admin.departments.roles.index', $department)])
    </form>
@endsection
