<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Status Update — AgriTrek</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f7f4; margin: 0; padding: 0; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1a5c38, #0a2617); padding: 40px; text-align: center; }
        .header h1 { color: #84cc16; font-size: 26px; margin: 0 0 8px; }
        .header p { color: #a7f3d0; font-size: 13px; margin: 0; }
        .body { padding: 40px; }
        .greeting { font-size: 20px; font-weight: 700; color: #0a2617; margin-bottom: 12px; }
        .message { font-size: 15px; color: #4b5563; line-height: 1.7; }
        .status-badge { display: inline-block; padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 16px; margin: 20px 0; }
        .status-approved  { background: #dcfce7; color: #166534; }
        .status-rejected  { background: #fee2e2; color: #991b1b; }
        .status-disbursed { background: #fef3c7; color: #92400e; }
        .status-pending   { background: #e0e7ff; color: #3730a3; }
        .scheme-card { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px 22px; margin: 16px 0; }
        .scheme-name { font-size: 17px; font-weight: 700; color: #111827; }
        .remarks { background: #fffbeb; border-left: 4px solid #f59e0b; padding: 12px 16px; border-radius: 0 8px 8px 0; margin: 16px 0; font-size: 14px; color: #78350f; }
        .cta-btn { display: block; background: #1a5c38; color: #fff; text-decoration: none; text-align: center; padding: 14px 32px; border-radius: 50px; font-weight: 700; margin: 28px 0 0; }
        .footer { background: #0a2617; color: #6b7280; text-align: center; padding: 20px; font-size: 12px; }
        .footer a { color: #84cc16; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>🌱 AgriTrek</h1>
        <p>Application Status Update</p>
    </div>
    <div class="body">
        <p class="greeting">Dear {{ $farmerName }},</p>
        <p class="message">Your application status for a government scheme on the AgriTrek platform has been updated:</p>

        <div class="scheme-card">
            <div class="scheme-name">📜 {{ $schemeName }}</div>
        </div>

        <div>
            Status:
            <span class="status-badge status-{{ $status }}">
                @if($status === 'approved') ✅ Approved
                @elseif($status === 'rejected') ❌ Rejected
                @elseif($status === 'disbursed') 💰 Disbursed
                @else 🕐 Pending
                @endif
            </span>
        </div>

        @if($remarks)
        <div class="remarks">
            <strong>Remarks:</strong> {{ $remarks }}
        </div>
        @endif

        <p class="message">
            @if($status === 'approved')
                Congratulations! Your application has been approved. You will receive the benefits shortly.
                Please log in to your dashboard to view more details.
            @elseif($status === 'rejected')
                Unfortunately, your application was not approved at this time. Please review the remarks above
                and contact the AgriTrek office for further assistance.
            @elseif($status === 'disbursed')
                Great news! The scheme benefits have been disbursed to your registered bank account.
            @else
                Your application is currently under review. We will notify you once a decision is made.
            @endif
        </p>

        <a href="{{ $dashboardUrl }}" class="cta-btn">View My Dashboard →</a>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} AgriTrek. All rights reserved. |
        <a href="{{ url('/') }}">Visit Website</a>
    </div>
</div>
</body>
</html>
