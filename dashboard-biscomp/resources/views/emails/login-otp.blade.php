<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Your OTP Code') }}</title>
</head>
<body style="margin:0; padding:24px 16px; background-color:#FFFFFF; font-family:Arial, Helvetica, sans-serif; color:#1E293B; font-size:14px; line-height:1.6;">
    <div style="max-width:560px; margin:0 auto;">
        <div style="border-top:3px solid #0052B4; padding-top:18px;">
            <p style="margin:0 0 14px 0;">
                {{ __('Hello, :name,', ['name' => $user->name]) }}
            </p>

            <p style="margin:0 0 12px 0;">
                {{ __('Here is your OTP code:') }}
            </p>

            <div style="margin:14px 0 16px 0; padding:10px 16px; display:inline-block; background-color:#F0F7FF; border-left:4px solid #0052B4; border-radius:4px;">
                <span style="font-size:28px; font-weight:700; letter-spacing:0.22em; color:#0B2545; font-family:'Courier New', Courier, monospace;">{{ $otpCode }}</span>
            </div>

            <p style="margin:0 0 22px 0; color:#334155;">
                {{ __('This code is valid for :minutes minutes and can only be used once. If you did not make this request, please ignore this email.', ['minutes' => $expiresInMinutes]) }}
            </p>

            <p style="margin:0 0 6px 0; color:#334155;">
                {{ __('Best Regards,') }}
            </p>

            <p style="margin:0 0 24px 0; color:#334155;">
                <strong style="color:#0B2545;">Unit Internal Audit & Risk Management</strong><br>
                PT Garuda Daya Pratama Sejahtera (GDPS)
            </p>

            <div style="border-top:1px solid #E2E8F0; padding-top:14px; font-size:12px; color:#64748B;">
                <div style="font-weight:700; color:#B91C1C; margin-bottom:4px; letter-spacing:0.03em;">
                    {{ __('ATTENTION!') }}
                </div>
                <p style="margin:0;">
                    {{ __('Never share this OTP code with anyone, including anyone claiming to be an administrator or team member of PT Garuda Daya Pratama Sejahtera (GDPS).') }}
                </p>
            </div>
        </div>
    </div>
</body>
</html>