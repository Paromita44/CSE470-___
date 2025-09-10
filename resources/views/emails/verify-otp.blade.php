<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Verification Code</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f7f7f7; margin:0; padding:0;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f7f7f7; padding:20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="background:#ffffff; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); padding:30px;">
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <h2 style="margin:0; color:#333;">Email Verification</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:16px; color:#333; line-height:1.6; padding-bottom:20px;">
                            <p>Hi <strong>{{ $name }}</strong>,</p>
                            <p>We received a request to verify your account with the email: <strong>{{ $email }}</strong>.</p>
                            <p>Your verification code is:</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:20px 0;">
                            <div style="font-size:28px; font-weight:bold; letter-spacing:6px; color:#4a90e2;">
                                {{ $otp }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:14px; color:#555; line-height:1.5;">
                            <p>This code will expire in <strong>10 minutes</strong>. If you did not request this, you can safely ignore this email.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding-top:30px; font-size:12px; color:#999;">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>