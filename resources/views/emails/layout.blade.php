<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ setting('site_name') }}</title>
</head>
<body style="margin:0; padding:0; background:#F6F3EC; font-family:Arial, Helvetica, sans-serif; color:#0B1320">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F6F3EC">
        <tr>
            <td align="center" style="padding:28px 14px">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px">
                    <tr>
                        <td style="background:#0B1320; border-radius:14px 14px 0 0; padding:22px 28px">
                            @if (setting_image('img_logo'))
                                <img src="{{ setting_image('img_logo') }}" alt="{{ setting('site_name') }}" height="34" style="display:block; height:34px; width:auto">
                            @else
                                <span style="display:inline-block; width:30px; height:30px; line-height:30px; text-align:center; border-radius:8px; background:#F2711C; color:#fff; font-weight:bold; font-size:17px; vertical-align:middle">S</span>
                                <span style="color:#F6F3EC; font-size:20px; font-weight:bold; vertical-align:middle; margin-left:8px">{{ setting('site_name') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#FFFFFF; padding:30px 28px; font-size:15px; line-height:1.6; border-radius:0 0 14px 14px">
                            @yield('body')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 8px; font-size:12px; line-height:1.6; color:#6B7485; text-align:center">
                            {{ setting('site_name') }} · {{ setting('phone') }} · <a href="mailto:{{ setting('email') }}" style="color:#C4520A">{{ setting('email') }}</a><br>
                            {{ str_replace("\n", ', ', (string) setting('address_uk')) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
