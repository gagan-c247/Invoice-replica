<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 0;
        }
        .email-header {
            background-color: #007bff;
            padding: 30px 20px;
            text-align: center;
        }
        .email-header img {
            max-height: 50px;
            max-width: 200px;
        }
        .email-body {
            padding: 40px 30px;
        }
        .email-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }
        .email-content {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .reset-button {
            display: inline-block;
            padding: 14px 30px;
            background-color: #007bff;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
        }
        .reset-button:hover {
            background-color: #0056b3;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
            border-top: 1px solid #e9ecef;
        }
        .email-footer p {
            margin: 5px 0;
        }
        .link-text {
            word-break: break-all;
            color: #007bff;
            font-size: 12px;
            margin-top: 20px;
        }
        .security-note {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            font-size: 14px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <img src="{{ asset('admin/images/logo/Chapter247LOGO.png') }}" alt="Chapter247 Logo" />
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="email-title">Reset Your Password</div>
            
            <div class="email-content">
                <p>Hello {{ $user->name ?? 'User' }},</p>
                
                <p>We received a request to reset your password for your account. Click the button below to reset your password:</p>
            </div>

            <div class="button-container">
                <a href="{{ $resetUrl }}" class="reset-button">Reset Password</a>
            </div>

            <div class="email-content">
                <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
            </div>

            <div class="security-note">
                <strong>Security Note:</strong> This password reset link will expire in 60 minutes. If you're having trouble clicking the button, copy and paste the URL below into your web browser:
            </div>

            <div class="link-text">
                {{ $resetUrl }}
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p><strong>{{ config('app.name') }}</strong></p>
            <p>Chapter247 Infotech</p>
            <p>Apollo Gold Plaza, Indore, India</p>
            <p>Email: info@chapter247.com</p>
            <p style="margin-top: 15px; font-size: 12px; color: #999;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
