@php
    $links = [
        route('home') . '#services' => 'Services',
        route('home') . '#how'      => 'How it works',
        route('home') . '#compare'  => 'Why Sourcewise',
        route('home') . '#security' => 'Security',
        route('home') . '#faq'      => 'FAQ',
        route('blog.index')         => 'Blog',
    ];
    $logo = setting_image('img_logo');
@endphp
<header class="site-header">
    <div class="site-header__in">

        <a href="{{ route('home') }}#top" class="brand" aria-label="{{ setting('site_name') }}, home">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ setting('site_name') }}" class="brand__logo">
            @else
                <svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true">
                    <rect x="0.75" y="0.75" width="32.5" height="32.5" rx="9" fill="#F2711C" stroke="#F2711C" stroke-width="1.5"/>
                    <path d="M11 21.5c1.3 1.6 3.6 2.5 6.2 2.5 3.3 0 5.5-1.6 5.5-4 0-5.3-11.2-2.9-11.2-8.4 0-2.2 2.1-3.8 5.2-3.8 2.2 0 4.1.7 5.3 1.9" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
                <span class="font-display brand__name">{{ setting('site_name') }}</span>
            @endif
        </a>

        <nav class="nl hide-m" aria-label="Main" style="display:flex; gap:30px; font-size:15px; font-weight:500">
            @foreach ($links as $href => $label)
                <a href="{{ $href }}" @if (url()->current() === $href) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div style="display:flex; align-items:center; gap:18px">
            <a class="hide-m" href="{{ site_tel() }}" style="color:#F6F3EC; text-decoration:none; font-weight:500; font-size:15px">{{ setting('phone') }}</a>
            <a class="btn hide-s" href="{{ route('home') }}#get-started" style="background:#F2711C; color:#0B1320; text-decoration:none; padding:13px 22px; border-radius:999px; font-weight:600; font-size:15px; min-height:46px; display:inline-flex; align-items:center">Book a free consultation</a>
            <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu" hidden>
        <nav aria-label="Mobile">
            @foreach ($links as $href => $label)
                <a href="{{ $href }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mobile-menu__foot">
            <a class="btn" href="{{ route('home') }}#get-started" style="background:#F2711C; color:#0B1320">Book a free consultation</a>
            <a class="ghost" href="{{ site_tel() }}">Call {{ setting('phone') }}</a>
            @if (setting('whatsapp'))<a class="ghost" href="{{ site_whatsapp() }}" target="_blank" rel="noopener">WhatsApp us</a>@endif
        </div>
    </div>
</header>
