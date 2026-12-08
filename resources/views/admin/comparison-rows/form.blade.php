@extends('admin.layout')
@section('title', $comparison_row->exists ? 'Edit row' : 'Add row')

@section('content')
    <a class="back" href="{{ route('admin.comparison-rows.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" class="card form"
          action="{{ $comparison_row->exists ? route('admin.comparison-rows.update', $comparison_row) : route('admin.comparison-rows.store') }}">
        @csrf
        @if ($comparison_row->exists) @method('PUT') @endif
        <x-admin.input name="label" label="Row label" :value="$comparison_row->label" />
        <div class="grid2">
            <x-admin.input name="us" label="Sourcewise" :value="$comparison_row->us" />
            <x-admin.input name="inhouse" label="In-house hire" :value="$comparison_row->inhouse" />
            <x-admin.input name="freelancer" label="Freelancer" :value="$comparison_row->freelancer" />
        </div>
        <x-admin.checkbox name="is_ok" label="Highlight the Sourcewise cell as a plus" :checked="$comparison_row->is_ok" />

        @include('admin.partials.form-actions', ['back' => route('admin.comparison-rows.index')])
    </form>
@endsection
