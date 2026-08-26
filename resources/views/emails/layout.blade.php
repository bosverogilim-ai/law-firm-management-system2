<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:'Segoe UI',Arial,sans-serif;color:#33384a">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6fa;padding:30px 0">
        <tr><td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:10px;overflow:hidden;max-width:600px">
                <tr><td style="background:#111111;padding:26px 30px;text-align:center">
                    <span style="font-size:24px;font-weight:700;color:#fff">Valour<span style="color:#019ba5">Chambers</span></span>
                </td></tr>
                <tr><td style="padding:32px 34px">
                    @yield('body')
                </td></tr>
                <tr><td style="background:#f7f8fa;border-top:1px solid #eee;padding:18px 30px;text-align:center;font-size:12px;color:#8a91a5">
                    Valour Chambers &middot; {{ \App\Models\SiteSetting::get('contact_address', '45 New Avenue, Boston Town') }}<br>
                    {{ \App\Models\SiteSetting::get('contact_phone', '+1 800 555 0100') }} &middot; {{ \App\Models\SiteSetting::get('contact_email', 'info@valourchambers.com') }}
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
