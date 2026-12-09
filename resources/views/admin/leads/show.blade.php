@extends('admin.layout')
@section('title', $lead->name)
@section('subtitle', $lead->role . ' · team of ' . $lead->team_size . ' · received ' . $lead->created_at->format('j M Y, H:i'))
@section('actions')
    <a class="btn" href="mailto:{{ $lead->email }}?subject={{ rawurlencode('Your ' . setting('site_name') . ' enquiry') }}"><x-admin.icon name="mail" />Email {{ $lead->first_name }}</a>
    @if ($lead->phone)
        <a class="btn ghost" href="tel:{{ preg_replace('/[^\d+]/', '', $lead->phone) }}">Call</a>
        <a class="btn ghost" href="https://wa.me/{{ preg_replace('/\D/', '', $lead->phone) }}" target="_blank" rel="noopener">WhatsApp</a>
    @endif
@endsection

@section('content')
    <a class="back" href="{{ route('admin.leads.index') }}"><x-admin.icon name="back" />All enquiries</a>

    <div class="two-col">
        <div style="display:grid; gap:22px">
            <section class="card">
                <h2 class="section-title">Enquiry</h2>
                <dl class="detail">
                    <dt>Name</dt><dd>{{ $lead->name }}</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></dd>
                    <dt>Phone</dt><dd>{{ $lead->phone ?: '—' }}</dd>
                    @if ($lead->company)<dt>Company</dt><dd>{{ $lead->company }}</dd>@endif
                    <dt>Role</dt><dd>{{ $lead->role }}</dd>
                    <dt>Team size</dt><dd>{{ $lead->team_size }}</dd>
                    @if ($lead->message)<dt>Message</dt><dd style="font-weight:500">{!! nl2br(e($lead->message)) !!}</dd>@endif
                </dl>
            </section>

            <section class="card">
                <h2 class="section-title">Where it came from</h2>
                <dl class="detail" style="font-size:14px">
                    <dt>Form page</dt><dd style="font-weight:500">{{ $lead->page_url ?: '—' }}</dd>
                    <dt>Came from</dt><dd style="font-weight:500">{{ $lead->referrer ?: 'Direct visit / unknown' }}</dd>
                    @if ($lead->utm_source || $lead->utm_campaign)
                        <dt>Campaign</dt><dd style="font-weight:500">{{ collect([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign])->filter()->implode(' / ') }}</dd>
                    @endif
                    <dt>Team emailed</dt><dd style="font-weight:500">{{ $lead->emailed_at ? $lead->emailed_at->format('j M Y, H:i') : 'No. Check the mail settings.' }}</dd>
                    <dt>IP address</dt><dd style="font-weight:500">{{ $lead->ip ?: '—' }}</dd>
                </dl>
            </section>

            @if ($others->isNotEmpty())
                <section class="card">
                    <h2 class="section-title">Earlier enquiries from {{ $lead->email }}</h2>
                    @foreach ($others as $o)
                        <p style="margin:0 0 6px"><a href="{{ route('admin.leads.show', $o) }}">{{ $o->role }}</a> · {{ $o->created_at->format('j M Y') }} · <span class="status status-{{ $o->status }}">{{ $o->status_label }}</span></p>
                    @endforeach
                </section>
            @endif
        </div>

        <div style="display:grid; gap:22px">
            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="card form">
                @csrf @method('PUT')
                <h2 class="section-title" style="margin:0">Follow-up</h2>
                <label class="field">
                    <span>Status</span>
                    <select name="status">
                        @foreach (\App\Models\Lead::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $lead->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <x-admin.input name="notes" label="Notes (only visible here)" :value="$lead->notes" rows="6" />
                <div><button class="btn"><x-admin.icon name="check" />Save</button></div>
            </form>

            <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" data-confirm="Delete this enquiry? This can’t be undone.">
                @csrf @method('DELETE')
                <button class="link danger" style="font-weight:700"><x-admin.icon name="trash" style="width:16px;height:16px;vertical-align:-3px" /> Delete enquiry</button>
            </form>
        </div>
    </div>
@endsection
