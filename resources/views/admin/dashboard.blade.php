@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
    @php $hour = now()->hour; @endphp
    <section class="hero">
        <div>
            <span class="hello">{{ $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ strtok(auth()->user()->name, ' ') }}</span>
            <h2>Keep the Sourcewise website up to date.</h2>
            <p>Answer new enquiries, edit services, case studies, blog posts and FAQs, and change contact details, logo and fonts in Settings.</p>
        </div>
        <div class="hero-actions">
            <a class="btn" href="{{ route('admin.services.create') }}"><x-admin.icon name="plus" />Add service</a>
            <a class="btn light" href="{{ url('/') }}" target="_blank" rel="noopener"><x-admin.icon name="external" />View website</a>
        </div>
    </section>

    @if ($recentLeads->isNotEmpty())
        <h2 class="section-title">Latest enquiries <a href="{{ route('admin.leads.index') }}" style="font-size:14px; font-weight:600; margin-left:8px">See all</a></h2>
        <div class="table-wrap" style="margin-bottom:28px">
            <table>
                <tbody>
                @foreach ($recentLeads as $lead)
                    <tr class="clickable" onclick="location.href='{{ route('admin.leads.show', $lead) }}'">
                        <td class="main-col"><a href="{{ route('admin.leads.show', $lead) }}" style="color:inherit; text-decoration:none">{{ $lead->name }}</a></td>
                        <td>{{ $lead->role }} · {{ $lead->team_size }}</td>
                        <td class="narrow" style="font-size:14px">{{ $lead->created_at->diffForHumans() }}</td>
                        <td class="narrow"><span class="status status-{{ $lead->status }}">{{ $lead->status_label }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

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
