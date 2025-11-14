<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Mail\PasswordResetRequestMail;
use App\Mail\AdminPasswordResetNotification;
use App\Mail\PasswordResetApproved;
use App\Mail\PasswordResetRejected;

class PasswordResetController extends Controller
{
    // Show forgot password form
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Handle password reset request
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Username not found.']);
        }

        // Check if user has an email
        if (!$user->email) {
            return back()->withErrors(['username' => 'This user does not have an email address. Please contact an administrator.']);
        }

        // Generate 6-digit reset code
        $resetCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create reset request
        $resetRequest = PasswordResetRequest::create([
            'user_id' => $user->id,
            'reset_code' => $resetCode,
            'status' => 'pending',
            'expires_at' => now()->addHours(24),
        ]);

        // Send email to user
        Mail::to($user->email)->send(new PasswordResetRequestMail($user, $resetCode));

        // Send notification to all admins with the reset code
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            if ($admin->email) {
                Mail::to($admin->email)->send(new AdminPasswordResetNotification($user, $resetCode, $resetRequest));
            }
        }

        return back()->with('status', 'Password reset code has been sent to your email. Please wait for admin approval.');
    }

    // Show reset password form
    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', [
            'reset_code' => $request->code
        ]);
    }

    // Handle password reset
    public function resetPassword(Request $request)
    {
        $request->validate([
            'reset_code' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $resetRequest = PasswordResetRequest::where('reset_code', $request->reset_code)
            ->where('status', 'approved')
            ->whereNull('used_at')
            ->first();

        if (!$resetRequest || $resetRequest->isExpired()) {
            return back()->withErrors(['reset_code' => 'Invalid or expired reset code.']);
        }

        // Update user password
        $user = $resetRequest->user;
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Mark reset request as used
        $resetRequest->update([
            'status' => 'completed',
            'used_at' => now()
        ]);

        return redirect()->route('login')->with('status', 'Password has been reset successfully!');
    }

    // Admin: View all reset requests
    public function adminIndex()
    {
        $requests = PasswordResetRequest::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.password-resets.index', compact('requests'));
    }

    // Admin: Approve reset request
    public function approve($id)
    {
        $resetRequest = PasswordResetRequest::findOrFail($id);
        
        $resetRequest->update(['status' => 'approved']);

        // Send approval email to user with reset code
        if ($resetRequest->user->email) {
            Mail::to($resetRequest->user->email)->send(
                new PasswordResetApproved($resetRequest->user, $resetRequest->reset_code)
            );
        }

        return back()->with('success', 'Password reset request approved. User has been notified.');
    }

    // Admin: Reject reset request
    public function reject($id)
    {
        $resetRequest = PasswordResetRequest::findOrFail($id);
        
        $resetRequest->update(['status' => 'rejected']);

        // Send rejection email to user
        if ($resetRequest->user->email) {
            Mail::to($resetRequest->user->email)->send(
                new PasswordResetRejected($resetRequest->user)
            );
        }

        return back()->with('success', 'Password reset request rejected.');
    }
}