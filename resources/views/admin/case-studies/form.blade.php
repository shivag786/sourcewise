@extends('admin.layout')
@section('title', $case_study->exists ? 'Edit case study' : 'Add case study')

@section('content')
    <a class="back" href="{{ route('admin.case-studies.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" enctype="multipart/form-data" class="card form"
          action="{{ $case_study->exists ? route('admin.case-studies.update', $case_study) : route('admin.case-studies.store') }}">
        @csrf
        @if ($case_study->exists) @method('PUT') @endif
        <div class="grid2">
            <x-admin.input name="client" label="Client" :value="$case_study->client" />
            <x-admin.input name="label" label="Label" :value="$case_study->label" />
            <x-admin.input name="industry" label="Industry" :value="$case_study->industry" />
            <x-admin.input name="dept" label="Department" :value="$case_study->dept" />
        </div>
        <x-admin.input name="lead" label="Result (bold part)" :value="$case_study->lead" />
        <x-admin.input name="rest" label="Result (rest of sentence)" :value="$case_study->rest" rows="2" />
        <x-admin.input name="alt" label="Image description" :value="$case_study->alt" />
        <x-admin.image :current="$case_study->image" />
        <x-admin.checkbox name="is_active" label="Show on website" :checked="$case_study->exists ? $case_study->is_active : true" />

        @include('admin.partials.form-actions', ['back' => route('admin.case-studies.index')])
    </form>
@endsection
