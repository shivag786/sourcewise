@extends('admin.layout')
@section('title', 'Enquiries')
@section('subtitle', $counts->sum() . ' ' . \Illuminate\Support\Str::plural('enquiry', $counts->sum()) . ' from the website form' . (($counts['new'] ?? 0) ? ', ' . $counts['new'] . ' still new' : ''))
@section('actions')
    <a class="btn ghost" href="{{ route('admin.leads.export', request()->only('status', 'q')) }}"><x-admin.icon name="download" />Download CSV</a>
@endsection

@section('content')
    <form class="filters" method="GET">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, phone, role…" aria-label="Search enquiries">
        <select name="status" aria-label="Status" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach (\App\Models\Lead::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }} ({{ $counts[$key] ?? 0 }})</option>
            @endforeach
        </select>
        <button class="btn ghost">Search</button>
        @if (request()->hasAny(['q', 'status']))<a href="{{ route('admin.leads.index') }}">Clear</a>@endif
    </form>

    @if ($leads->isEmpty())
        <div class="empty">
            <x-admin.icon name="inbox" />
            <h3>{{ request()->hasAny(['q', 'status']) ? 'Nothing matches that search' : 'No enquiries yet' }}</h3>
            <p>When someone fills in the “Get matching profiles” form, it lands here and you get an email.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Name</th><th>Role</th><th class="narrow">Team</th><th>Contact</th><th class="narrow">Received</th><th class="narrow">Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($leads as $lead)
                    <tr class="clickable" onclick="location.href='{{ route('admin.leads.show', $lead) }}'">
                        <td class="main-col">
                            <a href="{{ route('admin.leads.show', $lead) }}" style="color:inherit; text-decoration:none">{{ $lead->name }}</a>
                            @if ($lead->company)<div style="font-weight:500; color:var(--muted); font-size:13px">{{ $lead->company }}</div>@endif
                        </td>
                        <td>{{ $lead->role }}</td>
                        <td class="narrow">{{ $lead->team_size }}</td>
                        <td style="font-size:14px">{{ $lead->email }}@if ($lead->phone)<br><span style="color:var(--muted)">{{ $lead->phone }}</span>@endif</td>
                        <td class="narrow" style="font-size:14px" title="{{ $lead->created_at->format('j M Y, H:i') }}">{{ $lead->created_at->diffForHumans() }}</td>
                        <td class="narrow"><span class="status status-{{ $lead->status }}">{{ $lead->status_label }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if ($leads->hasPages())
            <nav class="pager-admin" aria-label="Pages">
                @foreach ($leads->getUrlRange(1, $leads->lastPage()) as $page => $url)
                    @if ($page === $leads->currentPage())<span class="on">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
                @endforeach
            </nav>
        @endif
    @endif
@endsection
