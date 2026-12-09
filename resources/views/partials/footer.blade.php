{{-- ============ FOOTER ============ --}}
<footer style="background:#070D17; color:#A7B0BF; padding:64px 28px 100px">
    <div style="max-width:1240px; margin:0 auto; display:flex; flex-wrap:wrap; gap:40px; justify-content:space-between; font-size:14px; line-height:1.75">
        <div style="max-width:380px">
            <div class="font-display" style="font-size:24px; color:#F6F3EC; margin-bottom:12px; font-weight:500">Sourcewise</div>
            Dedicated offshore staffing for UK businesses.<br>Sourcewise Tech Solutions UK Ltd · Company No. {{ config('sourcewise.company_no') }}, registered in England &amp; Wales. Sourcewise Tech Solutions Pvt. Ltd. · GSTIN 27ABPCS2569B1Z3
        </div>
        <div><div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">United Kingdom</div>5 Parr Road, Stanmore<br>Middlesex HA7 1NP</div>
        <div><div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">India</div>A3/401 Ganga Pavilion, Mundhwa<br>Pune 411036</div>
        <div>
            <div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">Contact</div>
            <a href="mailto:{{ config('sourcewise.email') }}" style="color:#F2711C">{{ config('sourcewise.email') }}</a><br>
            <a href="tel:{{ config('sourcewise.phone_href') }}" style="color:#F2711C">{{ config('sourcewise.phone') }}</a><br>
            <a href="https://www.linkedin.com/company/sourcewise-tech-solutions" style="color:#F2711C">LinkedIn</a> · <a href="#privacy" style="color:#F2711C">Privacy policy</a>
        </div>
    </div>
</footer>
