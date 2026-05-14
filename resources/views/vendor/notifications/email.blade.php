<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reset Password - Celine Beauty Salon</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600&display=swap" rel="stylesheet">
</head>

<body style="margin:0; padding:0; background:linear-gradient(135deg, #a4508b 0%, #5f0a87 100%); font-family:'Poppins', Arial, sans-serif;">
    <div style="max-width:480px; margin:40px auto; background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,0.08); overflow:hidden;">
        <div style="text-align:center; padding:32px 24px 16px 24px;">
            <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Salon" style="width:80px; margin-bottom:16px;">
            <h2 style="margin:0; color:#5f0a87; font-weight:600;">Reset Your Password</h2>
        </div>
        <div style="padding:0 24px 32px 24px;">
            <p style="color:#333; font-size:16px; margin-bottom:16px;">
                Hello,<br>
                We received a request to reset the password for your <b>Celine Beauty Salon</b> account.<br>
                Click the button below to set a new password.
            </p>
            <div style="text-align:center; margin:32px 0;">
                <a href="{{ $actionUrl }}" style="background:linear-gradient(90deg, #a4508b 0%, #5f0a87 100%); color:#fff; text-decoration:none; padding:14px 36px; border-radius:8px; font-weight:600; font-size:16px; display:inline-block;">
                    Reset Password
                </a>
            </div>
            <p style="color:#555; font-size:14px; margin-bottom:8px;">
                This password reset link will expire in 60 minutes.
            </p>
            <p style="color:#555; font-size:14px;">
                If you did not request a password reset, please ignore this email. No further action is required.
            </p>
            <hr style="border:none; border-top:1px solid #eee; margin:32px 0;">
            <p style="color:#999; font-size:12px;">
                If the button above does not work, copy and paste the following URL into your web browser:<br>
                <a href="{{ $actionUrl }}" style="color:#a4508b;">{{ $actionUrl }}</a>
            </p>
            <p style="color:#bbb; font-size:12px; text-align:center; margin-top:32px;">
                &copy; {{ date('Y') }} Celine Beauty Salon. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>