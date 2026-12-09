<header style="position:absolute; top:0; left:0; right:0; z-index:50; border-bottom:1px solid rgba(246,243,236,0.12)">
    <div style="max-width:1240px; margin:0 auto; padding:20px 28px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap">

        <a href="{{ route('home') }}#top" style="display:flex; align-items:center; gap:12px; text-decoration:none; color:#F6F3EC">
            <svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true">
                <rect x="0.75" y="0.75" width="32.5" height="32.5" rx="9" fill="#F2711C" stroke="#F2711C" stroke-width="1.5"/>
                <path d="M11 21.5c1.3 1.6 3.6 2.5 6.2 2.5 3.3 0 5.5-1.6 5.5-4 0-5.3-11.2-2.9-11.2-8.4 0-2.2 2.1-3.8 5.2-3.8 2.2 0 4.1.7 5.3 1.9" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <span class="font-display" style="font-weight:600; font-size:24px; letter-spacing:-0.02em">Sourcewise</span>
        </a>

        <nav class="nl hide-m" aria-label="Main" style="display:flex; gap:34px; font-size:14.5px; font-weight:500">
            <a href="{{ route('home') }}#services">Services</a>
            <a href="{{ route('home') }}#how">How it works</a>
            <a href="{{ route('home') }}#compare">Why Sourcewise</a>
            <a href="{{ route('home') }}#security">Security</a>
            <a href="{{ route('home') }}#faq">FAQ</a>
            <a href="{{ route('blog.index') }}">Blog</a>
        </nav>

        <div style="display:flex; align-items:center; gap:18px">
            <a class="hide-m" href="tel:{{ config('sourcewise.phone_href') }}" style="color:#F6F3EC; text-decoration:none; font-weight:500; font-size:14.5px">{{ config('sourcewise.phone') }}</a>
            <a class="btn" href="{{ route('home') }}#get-started" style="background:#F2711C; color:#0B1320; text-decoration:none; padding:13px 22px; border-radius:999px; font-weight:600; font-size:14.5px; min-height:46px; display:inline-flex; align-items:center">Book a free consultation</a>
        </div>
    </div>
</header>