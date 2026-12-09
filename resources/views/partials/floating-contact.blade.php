{{-- Floating call + WhatsApp buttons, switched on/off in Admin → Settings → Floating buttons --}}
@if (setting_on('show_whatsapp') || setting_on('show_call'))
    <div class="float-contact">
        @if (setting_on('show_call') && setting('phone'))
            <a class="float-btn float-btn--call" href="{{ site_tel() }}" aria-label="Call us on {{ setting('phone') }}" title="Call {{ setting('phone') }}">
                <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3.5l2.6-.4 1.6 4-1.9 1.4a11 11 0 005.6 5.6l1.4-1.9 4 1.6-.4 2.6a2 2 0 01-2 1.7A15.6 15.6 0 014.9 5.5a2 2 0 011.7-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            </a>
        @endif
        @if (setting_on('show_whatsapp') && setting('whatsapp'))
            <a class="float-btn float-btn--wa" href="{{ site_whatsapp() }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
                <span class="pulse" style="width:10px; height:10px; border-radius:50%; background:#4ADE80; flex:0 0 10px"></span>
                <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z" fill="none" stroke="#F2711C" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 .9c-1-.5-2-1.5-2.4-2.4l.9-1-1-2z" fill="#F2711C"/></svg>
                <span class="hide-s">Chat with us</span>
            </a>
        @endif
    </div>
@endif
