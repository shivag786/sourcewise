@extends('emails.layout')

@section('body')
    @php
        $rows = [
            'Name'      => $lead->name,
            'Email'     => $lead->email,
            'Phone'     => $lead->phone,
            'Company'   => $lead->company,
            'Role'      => $lead->role,
            'Team size' => $lead->team_size,
            'Message'   => $lead->message,
        ];
        $source = array_filter([
            'Campaign' => trim(implode(' / ', array_filter([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign]))),
            'Came from' => $lead->referrer,
            'Form page' => $lead->page_url,
        ]);
    @endphp

    <p style="margin:0 0 6px; font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#C4520A; font-weight:bold">New enquiry</p>
    <h1 style="margin:0 0 18px; font-size:22px; line-height:1.3">{{ $lead->name }}: {{ $lead->role }}<span style="color:#6B7485; font-weight:normal"> · team of {{ $lead->team_size }}</span></h1>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-bottom:22px">
        @foreach ($rows as $label => $value)
            @continue(blank($value))
            <tr>
                <td style="padding:9px 12px 9px 0; border-bottom:1px solid #E7E3DA; color:#6B7485; width:110px; vertical-align:top">{{ $label }}</td>
                <td style="padding:9px 0; border-bottom:1px solid #E7E3DA; font-weight:bold; vertical-align:top">
                    @if ($label === 'Email')<a href="mailto:{{ $value }}" style="color:#C4520A">{{ $value }}</a>
                    @elseif ($label === 'Phone')<a href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}" style="color:#C4520A">{{ $value }}</a>
                    @else{!! nl2br(e($value)) !!}@endif
                </td>
            </tr>
        @endforeach
    </table>

    <p style="margin:0 0 22px">
        <a href="{{ route('admin.leads.show', $lead) }}" style="display:inline-block; background:#0B1320; color:#F6F3EC; text-decoration:none; font-weight:bold; padding:12px 20px; border-radius:999px">Open in admin</a>
        &nbsp; Or just hit reply to answer {{ $lead->first_name }} directly.
    </p>

    @if ($source)
        <p style="margin:0; font-size:12px; color:#6B7485">
            @foreach ($source as $label => $value){{ $label }}: {{ $value }}<br>@endforeach
            Received {{ $lead->created_at->timezone('Europe/London')->format('D j M Y, H:i') }} UK time
        </p>
    @endif
@endsection
