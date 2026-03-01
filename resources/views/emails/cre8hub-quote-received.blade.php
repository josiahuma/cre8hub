@php
  $p = $payload;
@endphp

<div style="font-family: Arial, sans-serif; background:#f6f7fb; padding:24px;">
  <div style="max-width:720px; margin:0 auto; background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 18px 60px rgba(15,23,42,.12);">
    <div style="background:#0f172a; padding:22px 24px; color:#fff;">
      <div style="font-weight:800; letter-spacing:.08em; font-size:12px; opacity:.9;">CRE8HUB</div>
      <div style="font-size:26px; font-weight:900; margin-top:6px;">We received your request</div>
    </div>

    <div style="padding:22px 24px; color:#334155; line-height:1.7;">
      <p style="margin:0 0 12px 0;"><strong>Hi {{ $p['name'] }},</strong></p>
      <p style="margin:0 0 12px 0;">
        Thanks for reaching out — we’ve received your enquiry and will respond as soon as possible.
      </p>

      <div style="margin-top:14px; padding:16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px;">
        <div style="font-weight:900; color:#0f172a; margin-bottom:8px;">Your message</div>
        <div style="white-space:pre-line;">{{ $p['message'] }}</div>
      </div>

      <p style="margin:16px 0 0 0; font-size:12px; color:#64748b;">
        If you didn’t send this request, you can ignore this email.
      </p>
    </div>
  </div>
</div>