<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background:#eef3fb;font-family:Segoe UI,Arial,Helvetica,sans-serif;color:#1b2540">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef3fb;padding:28px 12px">
    <tr><td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px">
            <tr><td style="background:#0b57f0;background:linear-gradient(135deg,#0a2a86,#0b57f0);border-radius:14px 14px 0 0;padding:22px 28px">
                <span style="display:inline-block;background:#ffffff;color:#0b57f0;font-weight:700;border-radius:8px;padding:5px 8px;font-size:13px">&lt;/&gt;</span>
                <span style="color:#ffffff;font-weight:700;font-size:17px;vertical-align:middle;margin-left:8px">{{ setting('site_name') }}</span>
            </td></tr>
            <tr><td style="background:#ffffff;padding:30px 28px 26px;border-radius:0 0 14px 14px">
                <h1 style="margin:0 0 14px;font-size:21px;line-height:1.3;color:#0b2a78">{{ $heading }}</h1>
                @foreach ($lines as $i => $line)
                    <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#33405e">{{ $line }}</p>
                    @if ($code && $i === 0)
                        <p style="margin:16px 0 18px;text-align:center"><span style="display:inline-block;background:#f1f5ff;border:1px solid #d6e2fb;border-radius:12px;padding:14px 26px;font:700 32px/1 Consolas,Menlo,monospace;letter-spacing:10px;color:#0b2a78">{{ $code }}</span></p>
                    @endif
                @endforeach
                @if ($rows)
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:8px 0 16px;border:1px solid #dfe6f5;border-radius:10px;border-collapse:separate;overflow:hidden">
                        @foreach ($rows as $label => $value)
                            <tr>
                                <td style="padding:9px 14px;font-size:13px;color:#6a7795;background:#f6f9ff;width:38%;border-bottom:1px solid #e8eef9">{{ $label }}</td>
                                <td style="padding:9px 14px;font-size:14px;color:#1b2540;font-weight:600;border-bottom:1px solid #e8eef9">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
                @if ($actionText && $actionUrl)
                    <p style="margin:20px 0 18px"><a href="{{ $actionUrl }}" style="display:inline-block;background:#0b57f0;color:#ffffff;text-decoration:none;font-weight:600;font-size:15px;padding:12px 22px;border-radius:9px">{{ $actionText }}</a></p>
                    <p style="margin:0 0 6px;font-size:12px;color:#8a95ad;word-break:break-all">If the button does not work, copy this link: {{ $actionUrl }}</p>
                @endif
            </td></tr>
            <tr><td style="padding:18px 10px;text-align:center;font-size:12px;line-height:1.6;color:#7f8ba5">
                {{ setting('legal_name') ?: setting('site_name') }}@if (setting('address')) · {{ setting('address') }}@endif<br>
                @if (setting('support_email'))<a href="mailto:{{ setting('support_email') }}" style="color:#0b57f0;text-decoration:none">{{ setting('support_email') }}</a>@endif
                @if (setting('support_phone')) · {{ setting('support_phone') }}@endif
                <br><a href="{{ url('/') }}" style="color:#7f8ba5">{{ preg_replace('#^https?://#', '', url('/')) }}</a>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
