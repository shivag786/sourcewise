@extends('admin.layout')
@section('title', $department->label)
@section('subtitle', $roles->count() . ' ' . \Illuminate\Support\Str::plural('role', $roles->count()) . ' in this department')
@section('actions')<a class="btn" href="{{ route('admin.departments.roles.create', $department) }}"><x-admin.icon name="plus" />Add role</a>@endsection

@section('content')
    <a class="back" href="{{ route('admin.departments.index') }}"><x-admin.icon name="back" />All departments</a>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Role</th><th class="narrow"><span hidden>Actions</span></th></tr></thead>
            <tbody>
            @forelse ($roles as $role)
                <tr>
                    <td class="main-col">{{ $role->name }}</td>
                    <td class="actions">
                        <a class="act" href="{{ route('admin.roles.edit', $role) }}" title="Edit" aria-label="Edit"><x-admin.icon name="edit" /></a>
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="Delete {{ $role->name }}?">
                            @csrf @method('DELETE')
                            <button class="act del" title="Delete" aria-label="Delete"><x-admin.icon name="trash" /></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2">No roles in this department yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
