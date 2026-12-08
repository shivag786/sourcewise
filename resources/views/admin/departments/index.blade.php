@extends('admin.layout')
@section('title', 'Departments & roles')
@section('subtitle', $departments->count() . ' departments, ' . $departments->sum('roles_count') . ' roles')
@section('actions')<a class="btn" href="{{ route('admin.departments.create') }}"><x-admin.icon name="plus" />Add department</a>@endsection

@section('content')
    <div class="table-wrap">
        <table>
            <thead><tr><th>Department</th><th>Slug</th><th>Roles</th><th class="narrow"><span hidden>Actions</span></th></tr></thead>
            <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td class="main-col">{{ $department->label }}</td>
                    <td><span class="chip">{{ $department->slug }}</span></td>
                    <td><a href="{{ route('admin.departments.roles.index', $department) }}">Manage {{ $department->roles_count }} {{ \Illuminate\Support\Str::plural('role', $department->roles_count) }}</a></td>
                    <td class="actions">
                        <a class="act" href="{{ route('admin.departments.edit', $department) }}" title="Edit" aria-label="Edit"><x-admin.icon name="edit" /></a>
                        <form method="POST" action="{{ route('admin.departments.destroy', $department) }}"
                              data-confirm="Delete {{ $department->label }} and all {{ $department->roles_count }} of its roles?">
                            @csrf @method('DELETE')
                            <button class="act del" title="Delete" aria-label="Delete"><x-admin.icon name="trash" /></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No departments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
