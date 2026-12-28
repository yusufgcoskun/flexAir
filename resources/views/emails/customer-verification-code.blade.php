<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">
    <div style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:12px;padding:32px;">
        <h2 style="margin:0 0 12px;font-size:20px;">
            @if($purpose === 'reset')
                Reset your password
            @elseif($purpose === 'password_change')
                Confirm password change
            @else
                Verify your email
            @endif
        </h2>
        <p style="margin:0 0 20px;font-size:15px;line-height:1.5;">
            @if($purpose === 'reset')
                Use this code to choose a new password:
            @elseif($purpose === 'password_change')
                Use this code to confirm changing your account password:
            @else
                Use this code to finish creating your account:
            @endif
        </p>

        <div style="text-align:center;margin:0 0 20px;">
            <span style="display:inline-block;padding:14px 24px;background:#eff6ff;border-radius:8px;font-size:32px;font-weight:bold;letter-spacing:8px;color:#1d4ed8;">
                {{ $code }}
            </span>
        </div>

        <p style="margin:0 0 8px;font-size:14px;line-height:1.5;color:#4b5563;">
            This code expires in {{ $minutes }} minutes.
        </p>
        <p style="margin:0;font-size:13px;line-height:1.5;color:#6b7280;">
            If you did not request this, you can safely ignore this email.
        </p>
    </div>
</body>
</html>