!-- resources/views/emails/admin-password-reset-notification.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f44336; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .code-box { background: white; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #f44336; border: 2px solid #f44336; margin: 20px 0; }
        .user-info { background: white; padding: 15px; border-left: 4px solid #667eea; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 30px; background: #4caf50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .btn-reject { background: #f44336; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Password Reset Request</h1>
        </div>
        <div class="content">
            <p>Hello Admin,</p>
            
            <p>A user has requested to reset their password. Please review and approve/reject this request.</p>
            
            <div class="user-info">
                <strong>User Details:</strong><br>
                Name: {{ $user->name }}<br>
                Username: {{ $user->username }}<br>
                Email: {{ $user->email }}<br>
                Role: {{ ucfirst($user->role ?? 'user') }}<br>
                Requested: {{ $resetRequest->created_at->format('M d, Y h:i A') }}
            </div>
            
            <p>Reset Code:</p>
            <div class="code-box">{{ $resetCode }}</div>
            
            <p style="text-align: center;">
                <a href="{{ route('admin.password-resets.index') }}" class="btn">View Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>