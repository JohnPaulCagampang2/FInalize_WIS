<!-- resources/views/emails/password-reset-request.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .code-box { background: white; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #667eea; border: 2px dashed #667eea; margin: 20px 0; }
        .footer { text-align: center; margin-top: 20px; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Password Reset Request</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>
            
            <p>We received a request to reset your password for your Dog Vaccination System account.</p>
            
            <p>Your reset code is:</p>
            <div class="code-box">{{ $resetCode }}</div>
            
            <p><strong>Important:</strong></p>
            <ul>
                <li>This request requires admin approval before you can reset your password</li>
                <li>You will receive another email once your request is approved</li>
                <li>This code expires in 24 hours</li>
                <li>If you didn't request this, please contact an administrator immediately</li>
            </ul>
        </div>
        <div class="footer">
            <p>Dog Vaccination System<br>This is an automated email, please do not reply.</p>
        </div>
    </div>
</body>
</html>