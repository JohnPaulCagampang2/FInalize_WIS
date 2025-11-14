<!-- resources/views/emails/password-reset-rejected.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f44336; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>❌ Password Reset Request Rejected</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>
            
            <p>We're writing to inform you that your recent password reset request has been rejected by an administrator.</p>
            
            <p><strong>What should you do next?</strong></p>
            <ul>
                <li>Contact an administrator for more information</li>
                <li>If you believe this was a mistake, please reach out to support</li>
                <li>If you didn't make this request, no further action is needed</li>
            </ul>
            
            <p>For security reasons, please contact your administrator directly if you need to reset your password.</p>
        </div>
    </div>
</body>
</html>