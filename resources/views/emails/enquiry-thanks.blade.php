@extends('emails.layout')

@section('body')
    <p style="margin:0 0 16px">Hi {{ $lead->first_name }},</p>

    <p style="margin:0 0 16px">Thanks for getting in touch{{ str_starts_with($lead->role, 'Not sure') ? '' : ' about the ' . $lead->role . ' role' }}. Your request is with our team now, and someone will reply personally, usually within 15 minutes during UK office hours (9am–6pm).</p>

    <p style="margin:0 0 10px">So you know what to expect:</p>
    <ol style="margin:0 0 18px; padding-left:20px">
        <li style="margin-bottom:6px">We’ll check a few details with you: the skills you need, the hours and the tools your team uses.</li>
        <li style="margin-bottom:6px">Within 5 working days you’ll get 3 profiles that match, along with a fixed monthly price.</li>
        <li style="margin-bottom:6px">You interview the people you like. Nothing is signed until you’re happy.</li>
    </ol>

    <p style="margin:0 0 22px">If it’s easier to talk, pick a time that suits you, or just reply to this email.</p>

    <p style="margin:0 0 26px">
        @if (setting('calendly_url'))
            <a href="{{ setting('calendly_url') }}" style="display:inline-block; background:#F2711C; color:#0B1320; text-decoration:none; font-weight:bold; padding:12px 20px; border-radius:999px; margin:0 6px 8px 0">Book a 20-minute call</a>
        @endif
        @if (setting('whatsapp'))
            <a href="{{ site_whatsapp() }}" style="display:inline-block; border:1px solid #D9D4CA; color:#0B1320; text-decoration:none; font-weight:bold; padding:11px 20px; border-radius:999px; margin:0 0 8px">Message us on WhatsApp</a>
        @endif
    </p>

    <p style="margin:0">Speak soon,<br><strong>The {{ setting('site_name') }} team</strong><br><a href="{{ site_tel() }}" style="color:#C4520A">{{ setting('phone') }}</a></p>
@endsection
