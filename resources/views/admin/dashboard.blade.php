@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
    @php $hour = now()->hour; @endphp
    <section class="hero">
        <div>
            <span class="hello">{{ $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ strtok(auth()->user()->name, ' ') }}</span>
            <h2>Keep the Sourcewise website up to date.</h2>
            <p>Edit services, case studies, FAQs and settings, and choose the order they appear in.</p>
        </div>
        <div class="hero-actions">
            <a class="btn" href="{{ route('admin.services.create') }}"><x-admin.icon name="plus" />Add service</a>
            <a class="btn light" href="{{ url('/') }}" target="_blank" rel="noopener"><x-admin.icon name="external" />View website</a>
        </div>
    </section>

    <h2 class="section-title">Website content</h2>
    <div class="tiles">
        @foreach ($sections as [$label, $count, $route, $icon])
            <a class="tile" href="{{ route('admin.' . $route) }}">
                <span class="tile-icon"><x-admin.icon :name="$icon" /></span>
                <span><strong>{{ $count }}</strong><small>{{ $label }}</small></span>
            </a>
        @endforeach
    </div>
@endsection
