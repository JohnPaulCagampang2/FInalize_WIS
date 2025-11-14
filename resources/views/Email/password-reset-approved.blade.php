<!-- resources/views/emails/password-reset-approved.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4caf50; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .code-box { background: white; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #4caf50; border: 2px solid #4caf50; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Password Reset Approved</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>
            
            <p>Good news! Your password reset request has been approved by an administrator.</p>
            
            <p>Use this code to reset your password:</p>
            <div class="code-box">{{ $resetCode }}</div>
            
            <p style="text-align: center;">
                <a href="{{ route('password.reset', ['code' => $resetCode]) }}" class="btn">Reset Password Now</a>
            </p>
            
            <p><strong>Remember:</strong></p>
            <ul>
                <li>This code is valid for 24 hours from your original request</li>
                <li>Enter this code on the password reset page</li>
                <li>Choose a strong password (minimum 8 characters)</li>
            </ul>
        </div>
    </div>
</body>
</html>