@php
  $p = $payload;
@endphp

<div style="font-family: Arial, sans-serif; background:#f6f7fb; padding:24px;">
  <div style="max-width:720px; margin:0 auto; background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 18px 60px rgba(15,23,42,.12);">
    <div style="background:#9333ea; padding:22px 24px; color:#fff;">
      <div style="font-weight:800; letter-spacing:.08em; font-size:12px; opacity:.9;">CRE8HUB • NEW QUOTE REQUEST</div>
      <div style="font-size:26px; font-weight:900; margin-top:6px;">New enquiry received</div>
    </div>

    <div style="padding:22px 24px;">
      <table style="width:100%; border-collapse:collapse;">
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a; width:160px;">Name</td>
          <td style="padding:10px 0; color:#334155;">{{ $p['name'] }}</td>
        </tr>
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a;">Email</td>
          <td style="padding:10px 0;">
            <a href="mailto:{{ $p['email'] }}" style="color:#9333ea; font-weight:800; text-decoration:none;">
              {{ $p['email'] }}
            </a>
          </td>
        </tr>
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a;">Phone</td>
          <td style="padding:10px 0; color:#334155;">{{ $p['phone'] ?? '—' }}</td>
        </tr>
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a;">Budget</td>
          <td style="padding:10px 0; color:#334155;">{{ $p['budget'] ?? '—' }}</td>
        </tr>
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a;">Submitted</td>
          <td style="padding:10px 0; color:#334155;">{{ $p['submitted_at'] ?? '—' }}</td>
        </tr>
        <tr>
          <td style="padding:10px 0; font-weight:800; color:#0f172a;">IP</td>
          <td style="padding:10px 0; color:#334155;">{{ $p['ip'] ?? '—' }}</td>
        </tr>
      </table>

      <div style="margin-top:18px; padding:16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px;">
        <div style="font-weight:900; color:#0f172a; margin-bottom:8px;">Message</div>
        <div style="white-space:pre-line; color:#334155; line-height:1.6;">{{ $p['message'] }}</div>
      </div>

      <div style="margin-top:18px;">
        <a href="mailto:{{ $p['email'] }}"
           style="display:inline-block; background:#9333ea; color:#fff; font-weight:900; padding:12px 16px; border-radius:12px; text-decoration:none;">
          Reply to sender →
        </a>
      </div>

      <div style="margin-top:18px; font-size:12px; color:#64748b;">
        This message was sent from cre8hub.com quote form.
      </div>
    </div>
  </div>
</div>