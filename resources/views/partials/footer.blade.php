<footer style="background:#070D17; color:#A7B0BF; padding:64px 28px 110px">
    <div style="max-width:1240px; margin:0 auto; display:flex; flex-wrap:wrap; gap:40px; justify-content:space-between; font-size:15px; line-height:1.75">
        <div style="max-width:380px">
            @if (setting_image('img_logo'))
                <img src="{{ setting_image('img_logo') }}" alt="{{ setting('site_name') }}" style="display:block; height:38px; width:auto; max-width:200px; margin-bottom:14px">
            @else
                <div class="font-display" style="font-size:24px; color:#F6F3EC; margin-bottom:12px; font-weight:600">{{ setting('site_name') }}</div>
            @endif
            Dedicated offshore staffing for UK businesses.<br>Sourcewise Tech Solutions UK Ltd · Company No. {{ setting('company_no') }}, registered in England &amp; Wales. Sourcewise Tech Solutions Pvt. Ltd. · GSTIN {{ setting('gstin') }}
        </div>
        @if (setting('address_uk'))
            <div><div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">United Kingdom</div>{!! nl2br(e(setting('address_uk'))) !!}</div>
        @endif
        @if (setting('address_in'))
            <div><div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">India</div>{!! nl2br(e(setting('address_in'))) !!}</div>
        @endif
        <div>
            <div style="color:#F6F3EC; font-weight:600; margin-bottom:8px">Contact</div>
            <a href="mailto:{{ setting('email') }}" style="color:#F2711C">{{ setting('email') }}</a><br>
            <a href="{{ site_tel() }}" style="color:#F2711C">{{ setting('phone') }}</a><br>
            @if (setting('whatsapp'))<a href="{{ site_whatsapp() }}" target="_blank" rel="noopener" style="color:#F2711C">WhatsApp</a> · @endif
            @if (setting('linkedin_url'))<a href="{{ setting('linkedin_url') }}" target="_blank" rel="noopener" style="color:#F2711C">LinkedIn</a> · @endif
            <a href="{{ route('blog.index') }}" style="color:#F2711C">Blog</a>
        </div>
    </div>
    <div style="max-width:1240px; margin:40px auto 0; padding-top:22px; border-top:1px solid rgba(246,243,236,0.1); font-size:13px">
        © {{ date('Y') }} {{ setting('site_name') }}. All rights reserved.
    </div>
</footer>
