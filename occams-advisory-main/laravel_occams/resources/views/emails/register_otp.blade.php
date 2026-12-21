<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One-Time Password (OTP) Email</title>
</head>
<body>
    <h2>One-Time Password (OTP) Verification</h2>
    <p>Hello, {{$name}}!</p>
    <p>Your OTP code for verification is:</p>
    <h3>{{ $otp }}</h3>
    {{-- <p>Please use this code to verify your account. It will expire in {{ $expiration }} minutes.</p> --}}
    <p>If you didn't request this OTP, please ignore this email.</p>
    <p>Best regards,<br>Occams</p>
</body>
</html>
