(function () {
    // ---------- mobile menu ----------
    var toggle = document.querySelector('.menu-toggle');
    var menu = document.getElementById('mobile-menu');
    if (toggle && menu) {
        var setOpen = function (open) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            menu.hidden = !open;
            document.querySelector('.site-header').style.background = open ? '#0B1320' : '';
        };
        toggle.addEventListener('click', function () { setOpen(menu.hidden); });
        menu.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { setOpen(false); toggle.focus(); } });
        window.matchMedia('(min-width: 901px)').addEventListener('change', function (e) { if (e.matches) setOpen(false); });
    }

    // ---------- where visitors came from (kept for the visit, sent with the enquiry) ----------
    var params = new URLSearchParams(location.search);
    var keys = ['utm_source', 'utm_medium', 'utm_campaign'];
    try {
        if (keys.some(function (k) { return params.get(k); })) {
            keys.forEach(function (k) { sessionStorage.setItem(k, params.get(k) || ''); });
        }
        if (!sessionStorage.getItem('referrer') && document.referrer && document.referrer.indexOf(location.host) === -1) {
            sessionStorage.setItem('referrer', document.referrer);
        }
    } catch (e) { /* private mode: skip */ }

    document.querySelectorAll('form[data-lead-form]').forEach(function (form) {
        var set = function (name, value) {
            var input = form.querySelector('input[name="' + name + '"]');
            if (input && value) input.value = value;
        };
        set('page_url', location.href.split('#')[0]);
        try {
            keys.concat('referrer').forEach(function (k) { set(k, sessionStorage.getItem(k)); });
        } catch (e) {}

        // One click, one enquiry
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type=submit]');
            if (btn) { btn.disabled = true; btn.style.opacity = '.7'; btn.firstChild.textContent = 'Sending… '; }
        });
    });

    // ---------- tell Google Analytics about a completed enquiry ----------
    if (document.querySelector('[data-lead-sent]') && typeof window.gtag === 'function') {
        window.gtag('event', 'generate_lead', { form: 'get_matching_profiles' });
    }
})();
