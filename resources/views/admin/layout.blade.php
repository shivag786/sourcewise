<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Sourcewise admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #17233a; --navy-2: #24334f; --navy-text: #aab6cc;
            --accent: #c4520a; --accent-dark: #a44405; --accent-soft: #fcefe6;
            --text: #1d2939; --muted: #667085; --line: #e4e7ec; --bg: #f3f5f8; --white: #fff;
            --ok: #12805c; --ok-soft: #e4f4ec; --danger: #c0362c; --danger-soft: #fdeceb;
            --radius: 12px;
            --shadow: 0 1px 2px rgba(16, 24, 40, .05), 0 1px 3px rgba(16, 24, 40, .07);
        }
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px/1.55 Manrope, system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--text); background: var(--bg); -webkit-font-smoothing: antialiased; }
        a { color: var(--accent); }
        .icon { width: 20px; height: 20px; flex-shrink: 0; }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        /* ---------- sidebar ---------- */
        .side { position: fixed; inset: 0 auto 0 0; width: 256px; background: var(--navy); color: var(--navy-text); display: flex; flex-direction: column; padding: 22px 14px 16px; overflow-y: auto; z-index: 30; transition: transform .25s ease; }
        .brand { display: flex; align-items: center; gap: 12px; color: #fff; text-decoration: none; font-weight: 800; font-size: 17px; padding: 0 8px 12px; }
        .brand small { display: block; font-weight: 500; font-size: 12px; color: var(--navy-text); }
        .mark { width: 38px; height: 38px; border-radius: 11px; background: var(--accent); display: grid; place-items: center; color: #fff; font-weight: 800; font-size: 19px; }
        .side nav { flex: 1; }
        .nav-group { margin: 22px 12px 6px; font-size: 12px; font-weight: 600; color: #7c89a2; }
        .side nav a { display: flex; align-items: center; gap: 12px; padding: 9px 12px; margin-bottom: 2px; border-radius: 9px; color: var(--navy-text); text-decoration: none; font-weight: 600; font-size: 14px; position: relative; }
        .side nav a:hover { background: var(--navy-2); color: #fff; }
        .side nav a.active { background: var(--navy-2); color: #fff; }
        .side nav a.active::before { content: ""; position: absolute; left: -14px; top: 8px; bottom: 8px; width: 4px; border-radius: 0 4px 4px 0; background: var(--accent); }
        .side nav a.active .icon { color: #f08a45; }
        .me { display: flex; align-items: center; gap: 10px; padding: 16px 6px 0; margin-top: 20px; border-top: 1px solid var(--navy-2); }
        .me > div { flex: 1; min-width: 0; }
        .me strong { display: block; color: #fff; font-size: 14px; }
        .me small { display: block; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--accent); color: #fff; display: grid; place-items: center; font-weight: 800; flex-shrink: 0; }
        .icon-btn { background: none; border: 0; color: inherit; padding: 8px; border-radius: 8px; cursor: pointer; display: inline-grid; place-items: center; }
        .side .icon-btn:hover { background: var(--navy-2); color: #fff; }

        /* ---------- page ---------- */
        .main { margin-left: 256px; padding: 32px clamp(16px, 3vw, 44px) 64px; min-height: 100vh; }
        body.guest .main { margin: 0; padding: 0; }
        .top { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }
        .top h1 { font-size: 27px; font-weight: 800; letter-spacing: -.02em; margin: 0; line-height: 1.2; }
        .sub { margin: 4px 0 0; color: var(--muted); }
        .top-actions { margin-left: auto; display: flex; gap: 10px; }
        .menu-btn { display: none; }
        .back { display: inline-flex; align-items: center; gap: 4px; color: var(--muted); text-decoration: none; font-weight: 600; font-size: 14px; margin-bottom: 14px; }
        .back:hover { color: var(--accent); }

        /* ---------- buttons ---------- */
        .btn { display: inline-flex; align-items: center; gap: 8px; background: var(--accent); color: #fff; border: 0; border-radius: 10px; padding: 10px 18px; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; white-space: nowrap; box-shadow: 0 1px 2px rgba(196, 82, 10, .35); transition: background .15s; }
        .btn:hover { background: var(--accent-dark); }
        .btn .icon { width: 18px; height: 18px; }
        .btn.ghost { background: var(--white); color: var(--text); border: 1px solid #d0d5dd; box-shadow: var(--shadow); }
        .btn.ghost:hover { background: var(--bg); }
        .btn.light { background: rgba(255, 255, 255, .1); color: #fff; box-shadow: none; }
        .btn.light:hover { background: rgba(255, 255, 255, .18); }
        .btn.block { width: 100%; justify-content: center; padding: 12px; }
        .link { background: none; border: 0; padding: 0; font: inherit; color: var(--accent); cursor: pointer; }
        .danger { color: var(--danger); }

        /* ---------- cards & notices ---------- */
        .card { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); padding: 28px; }
        .notice { display: flex; gap: 10px; align-items: center; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
        .notice.bad { background: var(--danger-soft); color: var(--danger); }
        .toast { position: fixed; right: 24px; bottom: 24px; z-index: 50; background: var(--navy); color: #fff; padding: 13px 18px; border-radius: 12px; box-shadow: 0 12px 32px rgba(16, 24, 40, .25); display: flex; align-items: center; gap: 10px; font-weight: 600; transition: opacity .3s, transform .3s; }
        .toast .icon { color: #5fd3a5; }
        .toast.out { opacity: 0; transform: translateY(12px); pointer-events: none; }

        /* ---------- tables ---------- */
        .table-wrap { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 14px 16px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th { font-size: 13px; font-weight: 600; color: var(--muted); background: #f9fafb; }
        tbody tr { transition: background .12s; }
        tbody tr:hover { background: #fbfbfc; }
        tr:last-child td { border-bottom: 0; }
        tr.is-hidden td:not(.actions):not(.narrow) { opacity: .5; }
        td.main-col { font-weight: 700; }
        .narrow { width: 1%; white-space: nowrap; }
        .handle { cursor: grab; color: #98a2b3; }
        .handle:hover { color: var(--text); }
        .sortable-ghost { background: var(--accent-soft) !important; }
        .actions { white-space: nowrap; text-align: right; }
        .actions form { display: inline; }
        .act { display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 9px; border: 1px solid var(--line); background: var(--white); color: var(--muted); cursor: pointer; margin-left: 6px; text-decoration: none; transition: color .15s, border-color .15s, background .15s; }
        .act:hover { color: var(--accent); border-color: var(--accent); }
        .act.del:hover { color: var(--danger); border-color: var(--danger); background: var(--danger-soft); }
        .act .icon { width: 17px; height: 17px; }
        .thumb { width: 68px; height: 46px; object-fit: cover; border-radius: 8px; display: block; background: var(--bg); }
        .chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .chip { background: var(--bg); border: 1px solid var(--line); border-radius: 99px; padding: 2px 10px; font-size: 13px; font-weight: 600; white-space: nowrap; }
        .chip.accent { background: var(--accent-soft); border-color: transparent; color: var(--accent); }
        .pill { display: inline-flex; align-items: center; gap: 7px; border: 0; border-radius: 99px; padding: 5px 12px; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .pill.on { background: var(--ok-soft); color: var(--ok); }
        .pill.off { background: var(--bg); color: var(--muted); border: 1px solid var(--line); }
        .hint { display: flex; align-items: center; gap: 8px; color: var(--muted); font-size: 14px; margin: 0 0 12px; }
        .hint .icon { width: 16px; height: 16px; }
        .empty { background: var(--white); border: 2px dashed #d0d5dd; border-radius: var(--radius); padding: 56px 24px; text-align: center; color: var(--muted); }
        .empty .icon { width: 44px; height: 44px; color: var(--accent); background: var(--accent-soft); border-radius: 12px; padding: 10px; margin-bottom: 12px; }
        .empty h3 { color: var(--text); margin: 0 0 4px; font-size: 18px; }
        .empty p { margin: 0 0 20px; }

        /* ---------- forms ---------- */
        .form { max-width: 820px; display: grid; gap: 22px; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        .field { display: grid; gap: 7px; }
        .field > span { font-weight: 700; font-size: 14px; }
        .field small { color: var(--muted); font-size: 13px; }
        input[type=text], input[type=number], input[type=email], input[type=password], input[type=datetime-local], input[type=search], input[type=tel], textarea, select {
            width: 100%; font: inherit; padding: 10px 14px; border: 1px solid #d0d5dd; border-radius: 10px; background: var(--white); color: var(--text);
            box-shadow: 0 1px 2px rgba(16, 24, 40, .04); transition: border-color .15s, box-shadow .15s;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
        input:disabled { background: var(--bg); color: var(--muted); }
        textarea { resize: vertical; line-height: 1.55; }
        .error { color: var(--danger); font-style: normal; font-size: 13px; font-weight: 700; }
        .field:has(.error) input, .field:has(.error) textarea, .field:has(.error) .drop { border-color: var(--danger); }
        .form-actions { display: flex; gap: 10px; padding-top: 22px; border-top: 1px solid var(--line); }

        .switch { display: inline-flex; align-items: center; gap: 12px; cursor: pointer; font-weight: 700; font-size: 14px; position: relative; }
        .switch input[type=checkbox] { position: absolute; opacity: 0; width: 1px; height: 1px; }
        .track { width: 44px; height: 24px; border-radius: 99px; background: #d0d5dd; position: relative; transition: background .2s; flex-shrink: 0; }
        .track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .2); transition: transform .2s; }
        .switch input:checked + .track { background: var(--accent); }
        .switch input:checked + .track::after { transform: translateX(20px); }
        .switch input:focus-visible + .track { outline: 2px solid var(--accent); outline-offset: 2px; }

        .drop { display: flex; align-items: center; gap: 18px; padding: 16px; border: 2px dashed #d0d5dd; border-radius: var(--radius); cursor: pointer; position: relative; transition: border-color .15s, background .15s; }
        .drop:hover { border-color: var(--accent); background: #fffaf6; }
        .drop img { width: 132px; height: 92px; object-fit: cover; border-radius: 9px; box-shadow: var(--shadow); }
        .drop-text { display: grid; gap: 2px; }
        .drop-text .icon { color: var(--accent); margin-bottom: 4px; }
        .drop input { position: absolute; opacity: 0; width: 1px; height: 1px; }
        .drop:focus-within { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }

        /* ---------- dashboard ---------- */
        .hero { background: var(--navy); color: #fff; border-radius: 18px; padding: 34px; display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 28px; position: relative; overflow: hidden; }
        .hero::after, .auth-brand::after { content: ""; position: absolute; border-radius: 50%; border: 44px solid rgba(196, 82, 10, .28); pointer-events: none; }
        .hero::after { right: -70px; top: -90px; width: 260px; height: 260px; }
        .hero > * { position: relative; z-index: 1; }
        .hero h2 { font-size: 26px; margin: 6px 0 6px; letter-spacing: -.02em; line-height: 1.2; }
        .hero p { margin: 0; color: var(--navy-text); max-width: 52ch; }
        .hero .hello { color: #f3a46b; font-weight: 700; }
        .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .section-title { font-size: 17px; font-weight: 800; margin: 0 0 14px; }
        .tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(215px, 1fr)); gap: 16px; }
        .tile { display: flex; align-items: center; gap: 14px; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); padding: 18px; color: var(--text); text-decoration: none; transition: border-color .15s, transform .15s, box-shadow .15s; }
        .tile:hover { border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16, 24, 40, .08); }
        .tile-icon { width: 46px; height: 46px; border-radius: 12px; background: var(--accent-soft); color: var(--accent); display: grid; place-items: center; flex-shrink: 0; }
        .tile strong { display: block; font-size: 25px; font-weight: 800; line-height: 1.1; }
        .tile small { color: var(--muted); font-size: 14px; font-weight: 600; }

        /* ---------- sign in ---------- */
        .auth { display: grid; grid-template-columns: 1.1fr 1fr; min-height: 100vh; }
        .auth-brand { background: var(--navy); color: #fff; padding: 48px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden; }
        .auth-brand::after { left: -120px; bottom: -140px; width: 420px; height: 420px; border-width: 64px; }
        .auth-brand > * { position: relative; z-index: 1; }
        .auth-brand h2 { font-size: clamp(30px, 3.4vw, 44px); line-height: 1.12; letter-spacing: -.025em; margin: 0 0 14px; max-width: 13ch; }
        .auth-brand p { color: var(--navy-text); max-width: 40ch; margin: 0; font-size: 16px; }
        .auth-brand > small { color: #7c89a2; }
        .auth-form { display: grid; place-items: center; padding: 40px 24px; background: var(--white); }
        .auth-form .form { width: 100%; max-width: 380px; }
        .auth-form h1 { font-size: 30px; margin: 0; font-weight: 800; letter-spacing: -.02em; }

        /* ---------- settings ---------- */
        .tabs-nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; position: sticky; top: 0; z-index: 5; background: var(--bg); padding: 10px 0; }
        .tabs-nav a { padding: 7px 14px; border-radius: 99px; background: var(--white); border: 1px solid var(--line); color: var(--text); text-decoration: none; font-weight: 600; font-size: 13.5px; }
        .tabs-nav a:hover { border-color: var(--accent); color: var(--accent); }
        .muted-help { display: block; color: var(--muted); font-size: 13px; margin-top: 6px; }
        .remove-img { display: inline-flex; gap: 6px; align-items: center; font-size: 13px; color: var(--danger); margin-top: 8px; cursor: pointer; }
        .save-bar { position: sticky; bottom: 0; padding: 14px 0; background: linear-gradient(transparent, var(--bg) 35%); }
        .nav-badge { margin-left: auto; background: var(--accent); color: #fff; border-radius: 99px; font-size: 12px; font-weight: 800; padding: 1px 8px; }

        /* ---------- enquiries ---------- */
        .filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 16px; }
        .filters input[type=search] { max-width: 280px; }
        .filters select { width: auto; }
        .status { display: inline-block; border-radius: 99px; padding: 3px 11px; font-size: 12.5px; font-weight: 700; white-space: nowrap; }
        .status-new { background: var(--accent-soft); color: var(--accent); }
        .status-contacted { background: #eaf1fd; color: #2459b3; }
        .status-qualified { background: #f2ebfd; color: #6b3fb8; }
        .status-won { background: var(--ok-soft); color: var(--ok); }
        .status-lost { background: var(--bg); color: var(--muted); border: 1px solid var(--line); }
        tr.clickable { cursor: pointer; }
        .detail { display: grid; grid-template-columns: 170px 1fr; gap: 12px 20px; margin: 0; }
        .detail dt { color: var(--muted); font-weight: 600; font-size: 14px; }
        .detail dd { margin: 0; font-weight: 600; word-break: break-word; }
        .two-col { display: grid; grid-template-columns: 1.4fr 1fr; gap: 22px; align-items: start; }
        .pager-admin { display: flex; gap: 6px; margin-top: 16px; flex-wrap: wrap; }
        .pager-admin a, .pager-admin span { padding: 6px 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--white); text-decoration: none; color: var(--text); font-weight: 600; font-size: 14px; }
        .pager-admin span.on { background: var(--navy); color: #fff; border-color: var(--navy); }
        @media (max-width: 900px) { .two-col { grid-template-columns: 1fr; } .detail { grid-template-columns: 1fr; gap: 2px; } .detail dd { margin-bottom: 10px; } }

        .scrim { display: none; }
        @media (max-width: 900px) {
            .side { transform: translateX(-100%); }
            body.menu-open .side { transform: none; }
            body.menu-open .scrim { display: block; position: fixed; inset: 0; background: rgba(16, 24, 40, .45); z-index: 20; }
            .main { margin-left: 0; }
            .menu-btn { display: inline-grid; margin-left: -8px; }
            .top { flex-wrap: wrap; }
            .top-actions { width: 100%; margin-left: 0; }
            .grid2 { grid-template-columns: 1fr; }
            .auth { grid-template-columns: 1fr; }
            .auth-brand { display: none; }
            .card { padding: 20px; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body @class(['guest' => auth()->guest()])>
@auth
    <aside class="side">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="mark">S</span>
            <span>Sourcewise<small>Website admin</small></span>
        </a>
        <nav>
            @foreach (config('admin.nav') as $group => $links)
                <p class="nav-group">{{ $group }}</p>
                @foreach ($links as $route => [$label, $icon])
                    <a href="{{ route('admin.' . $route) }}"
                       @class(['active' => request()->routeIs('admin.' . explode('.', $route)[0] . '*') || ($route === 'departments.index' && request()->routeIs('admin.roles.*'))])>
                        <x-admin.icon :name="$icon" />{{ $label }}
                        @if ($route === 'leads.index' && ($newLeads = \App\Models\Lead::where('status', 'new')->count()))<span class="nav-badge">{{ $newLeads }}</span>@endif
                    </a>
                @endforeach
            @endforeach
        </nav>
        <div class="me">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->email }}</small>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="icon-btn" title="Log out" aria-label="Log out"><x-admin.icon name="logout" /></button>
            </form>
        </div>
    </aside>
    <div class="scrim" data-menu></div>
@endauth

<main class="main">
    @auth
        <header class="top">
            <button class="icon-btn menu-btn" data-menu aria-label="Open menu"><x-admin.icon name="menu" /></button>
            <div>
                <h1>@yield('title')</h1>
                @hasSection('subtitle')<p class="sub">@yield('subtitle')</p>@endif
            </div>
            <div class="top-actions">@yield('actions')</div>
        </header>

        @if ($errors->any())
            <div class="notice bad" role="alert"><x-admin.icon name="alert" />Some fields need fixing. Check the messages below.</div>
        @endif
    @endauth

    @yield('content')
</main>

@if (session('success'))
    <div class="toast" role="status"><x-admin.icon name="check" /><span>{{ session('success') }}</span></div>
@endif
<template id="tpl-check"><x-admin.icon name="check" /></template>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
    // Toast messages
    function toast(message) {
        let el = document.querySelector('.toast');
        if (!el) {
            el = document.createElement('div');
            el.className = 'toast';
            el.setAttribute('role', 'status');
            el.append(document.getElementById('tpl-check').content.cloneNode(true), document.createElement('span'));
            document.body.append(el);
        }
        el.querySelector('span').textContent = message;
        el.classList.remove('out');
        clearTimeout(el.timer);
        el.timer = setTimeout(() => el.classList.add('out'), 3500);
    }
    const first = document.querySelector('.toast');
    if (first) first.timer = setTimeout(() => first.classList.add('out'), 3500);

    // Mobile menu
    document.querySelectorAll('[data-menu]').forEach(el =>
        el.addEventListener('click', () => document.body.classList.toggle('menu-open')));

    // Ask before deleting
    document.querySelectorAll('form[data-confirm]').forEach(form =>
        form.addEventListener('submit', e => { if (!confirm(form.dataset.confirm)) e.preventDefault(); }));

    // Preview a chosen image before saving
    document.querySelectorAll('[data-preview-input]').forEach(input =>
        input.addEventListener('change', () => {
            const img = input.closest('.drop').querySelector('[data-preview]');
            if (input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; }
        }));

    // Drag-and-drop ordering: <tbody data-reorder="url"> with <tr data-id="..">
    const token = document.querySelector('meta[name=csrf-token]').content;
    document.querySelectorAll('[data-reorder]').forEach(tbody => {
        new Sortable(tbody, {
            handle: '.handle',
            animation: 160,
            onEnd() {
                const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);
                fetch(tbody.dataset.reorder, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ ids }),
                }).then(r => {
                    if (!r.ok) throw new Error();
                    toast('Order saved.');
                }).catch(() => alert('The new order wasn’t saved. Reload the page and try again.'));
            },
        });
    });
</script>
@stack('scripts')
</body>
</html>
