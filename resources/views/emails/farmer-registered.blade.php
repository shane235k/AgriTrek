<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to AgriTrek</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f7f4; margin: 0; padding: 0; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1a5c38, #0a2617); padding: 40px 40px 30px; text-align: center; }
        .header h1 { color: #84cc16; font-size: 28px; margin: 0 0 8px; letter-spacing: -0.5px; }
        .header p { color: #a7f3d0; font-size: 14px; margin: 0; }
        .body { padding: 40px; }
        .greeting { font-size: 22px; font-weight: 700; color: #0a2617; margin-bottom: 12px; }
        .message { font-size: 15px; color: #4b5563; line-height: 1.7; margin-bottom: 24px; }
        .id-card { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 2px solid #86efac; border-radius: 12px; padding: 20px 24px; margin: 24px 0; }
        .id-card h3 { color: #166534; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 10px; }
        .farmer-id { font-size: 28px; font-weight: 900; color: #1a5c38; letter-spacing: 2px; font-family: monospace; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 20px 0; }
        .detail-item { background: #f9fafb; border-radius: 8px; padding: 12px; }
        .detail-label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }
        .detail-value { font-size: 14px; color: #111827; font-weight: 600; margin-top: 2px; }
        .cta-btn { display: block; background: #1a5c38; color: #fff; text-decoration: none; text-align: center; padding: 14px 32px; border-radius: 50px; font-weight: 700; font-size: 15px; margin: 28px 0 0; }
        .footer { background: #0a2617; color: #6b7280; text-align: center; padding: 20px; font-size: 12px; }
        .footer a { color: #84cc16; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>🌱 AgriTrek</h1>
        <p>Precision Farming & Farmer Registry Platform</p>
    </div>
    <div class="body">
        <p class="greeting">Welcome, {{ $farmerName }}! 👋</p>
        <p class="message">
            Your registration on the <strong>AgriTrek Precision Farming Platform</strong> has been successfully completed.
            Your digital farmer identity has been created and you are now part of India's smart agriculture ecosystem.
        </p>

        <div class="id-card">
            <h3>Your Digital Farmer ID</h3>
            <div class="farmer-id">{{ $farmerId }}</div>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-label">Village</div>
                <div class="detail-value">{{ $village }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">District</div>
                <div class="detail-value">{{ $district }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Primary Crop</div>
                <div class="detail-value">{{ $primaryCrop }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value" style="color: #f59e0b;">Pending Verification</div>
            </div>
        </div>

        <p class="message">
            You can now log in to your dashboard to view your profile, apply for government schemes,
            check drone analysis results for your land, and receive important notifications.
        </p>

        <a href="{{ $dashboardUrl }}" class="cta-btn">Go to My Dashboard →</a>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} AgriTrek. All rights reserved. |
        <a href="{{ url('/') }}">Visit Website</a>
    </div>
</div>
</body>
</html>
