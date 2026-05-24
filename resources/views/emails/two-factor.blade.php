<!DOCTYPE html>
<html>
<head>
    <title>Your 2FA Code</title>
</head>
<body style="font-family: sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 10px; shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #1a5c38; text-align: center;">AgriTrek Verification</h2>
        <p style="font-size: 16px; color: #333;">Hello,</p>
        <p style="font-size: 16px; color: #333;">Please use the following 6-digit code to complete your login process. This code is valid for 5 minutes.</p>
        <div style="text-align: center; margin: 30px 0;">
            <span style="font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #1a5c38; background-color: #f0fdf4; padding: 10px 20px; border-radius: 5px; border: 1px dashed #1a5c38;">
                {{ $code }}
            </span>
        </div>
        <p style="font-size: 14px; color: #666; text-align: center;">If you did not request this code, please ignore this email.</p>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="font-size: 12px; color: #999; text-align: center;">&copy; {{ date('Y') }} AgriTrek. All rights reserved.</p>
    </div>
</body>
</html>
