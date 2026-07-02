<!DOCTYPE html>
<html>

<head>
    <title>Password Reset OTP</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c3e50;">Password Reset Request</h2>
        <p>You recently requested to reset your password for your account.</p>
        <p>Here is your 6-digit OTP code. It will expire in 15 minutes:</p>

        <div style="text-align: center; margin: 30px 0;">
            <h1 style="background-color: #f4f4f4; padding: 15px 30px; display: inline-block; letter-spacing: 5px; border-radius: 5px; border: 1px solid #ddd; margin: 0;">
                {{ $otp }}
            </h1>
        </div>

        <p>If you did not request a password reset, please ignore this email or contact support if you have questions.</p>

        <p style="margin-top: 40px; font-size: 0.9em; color: #7f8c8d;">
            Thanks,<br>
            The Aoun Team
        </p>
    </div>
</body>

</html>